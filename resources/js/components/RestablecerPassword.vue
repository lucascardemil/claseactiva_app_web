<template>
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-12 col-md-6 offset-md-3">
                <form class="form-signin" @submit.prevent="enviar">
                    <img class="mb-4" src="/images/logo.png" alt="Logo">
                    <h1 class="h3 mb-3 fw-bold">Restablecer Contraseña</h1>

                    <div class="form-floating">
                        <input type="password" v-model="password" class="form-control" id="floatingPassword"
                            placeholder="Nueva contraseña" required />
                        <label for="floatingPassword">Nueva contraseña</label>
                    </div>

                    <div class="form-floating">
                        <input type="password" v-model="password_confirmation" class="form-control"
                            id="floatingConfirmPassword" placeholder="Confirmar contraseña" required />
                        <label for="floatingConfirmPassword">Confirmar contraseña</label>
                    </div>

                    <div class="col-12" v-if="mensaje || Object.keys(validationErrors).length > 0">
                        <div class="alert" :class="mensaje ? 'alert-success' : 'alert-danger'">
                            <div v-if="mensaje">{{ mensaje }}</div>
                            <ul class="mb-0" v-else>
                                <li v-for="(value, key) in validationErrors" :key="key">{{ value[0] }}</li>
                            </ul>
                        </div>
                    </div>

                    <button class="w-100 btn fw-bold btn-lg btn-primary" type="submit" :disabled="processing">
                        {{ processing ? "Cargando..." : "Cambiar contraseña" }}
                    </button>

                    <div class="col-12 text-center py-3">
                        <label>¿Ya tienes cuenta?
                            <router-link :to="{ name: 'login' }">Inicia sesión</router-link>
                        </label>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    name: "RestablecerContrasena",
    props: ["token", "email"],
    data() {
        return {
            password: "",
            password_confirmation: "",
            mensaje: "",
            validationErrors: {},
            processing: false
        };
    },
    methods: {
        async enviar() {
            this.processing = true;
            this.mensaje = "";
            this.validationErrors = {};

            try {
                await axios.post("/api/reset-password", {
                    token: this.token,
                    email: this.email,
                    password: this.password,
                    password_confirmation: this.password_confirmation
                });

                this.mensaje = "Contraseña restablecida correctamente.";
                setTimeout(() => {
                    this.$router.push({ name: 'login' }); // Redirige al login después de restablecer
                }, 2000); // Espera 2 segundos antes de redirigir

            } catch (error) {
                if (error.response?.status === 422) {
                    this.validationErrors = error.response.data.errors;
                } else {
                    this.mensaje = error.response?.data?.message || "Error inesperado.";
                }
            } finally {
                this.processing = false;
            }
        },
        async verificarToken() {
            try {
                await axios.get(`/api/verificar-token/${this.token}/${this.email}`);
                // Si pasa, todo bien
            } catch (error) {
                this.$router.push({ name: 'login' }); // Redirige si token inválido o expirado
            }
        },
    },
    mounted() {
        this.verificarToken();
    },
};
</script>

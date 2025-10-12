<template>
    <div class="container h-100">
        <div class="row h-100 align-items-center">
            <div class="col-12 col-md-6 offset-md-3">
                <form class="form-signin">
                    <img class="mb-4" src="/images/logo.png" alt="">
                    <h1 class="h3 mb-3 fw-bold">Recuperar Contraseña</h1>

                    <div class="form-floating mb-4">
                        <input type="email" v-model="email" class="form-control" id="floatingInput"
                            placeholder="name@example.com">
                        <label for="floatingInput">Email</label>
                    </div>

                    <div class="col-12" v-if="Object.keys(validationErrors).length > 0">
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <li v-for="(value, key) in validationErrors" :key="key">{{ value[0] }}</li>
                            </ul>
                        </div>
                    </div>

                    <button class="w-100 btn fw-bold btn-lg btn-primary" type="submit" :disabled="processing"
                        @click="recuperarPassword">{{
                            processing ? "Cargando" : "Enviar" }}</button>

                </form>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    name: "olvidar-password",
    data() {
        return {
            email: "",
            validationErrors: {},
            processing: false
        }
    },
    methods: {
        async recuperarPassword(e) {
            e.preventDefault();
            this.processing = true;
            this.validationErrors = {};
            try {
                await axios.post('/api/resetear-password', { email: this.email });
                this.$noty({ text: 'Correo de recuperación enviado.', type: 'success' });
                this.email = ""; // Clear the email field after successful submission

            } catch (error) {
                if (error.response && error.response.data && error.response.data.errors) {
                    this.validationErrors = error.response.data.errors;
                } else {
                    this.$noty({ text: 'Ocurrió un error. Intente nuevamente.', type: 'error' });
                }
            } finally {
                this.processing = false;
            }
        },
    }
}
</script>
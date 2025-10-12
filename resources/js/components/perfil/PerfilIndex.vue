<template>
    <loading-overlay :active="loading_usuario" :is-full-page="false" />

    <div class="row justify-content-between mb-3 align-items-center">
        <div class="col-6">
            <h2 class="fw-bold">Perfil</h2>
        </div>
    </div>

    <div class="accordion" id="perfilAccordion">
        <!-- Editar Usuario -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingUsuario">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapseUsuario" aria-expanded="false" aria-controls="collapseUsuario">
                    <h5 class="fw-bold mb-0">Editar Usuario</h5>
                </button>
            </h2>
            <div id="collapseUsuario" class="accordion-collapse collapse" aria-labelledby="headingUsuario"
                data-bs-parent="#perfilAccordion">
                <div class="accordion-body">
                    <form @submit.prevent="editarUsuario" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="nombreUsuarioEditar" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control"
                                :class="error_usuario && error_usuario.name ? 'is-invalid' : ''"
                                id="nombreUsuarioEditar" v-model="usuarioEditado.name" required>
                            <div :class="error_usuario && error_usuario.name ? 'invalid-feedback' : 'valid-feedback'"
                                v-if="error_usuario && error_usuario.name">
                                {{ error_usuario.name[0] }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="emailUsuarioEditar" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control"
                                :class="error_usuario && error_usuario.email ? 'is-invalid' : ''"
                                id="emailUsuarioEditar" v-model="usuarioEditado.email" required>
                            <div :class="error_usuario && error_usuario.email ? 'invalid-feedback' : 'valid-feedback'"
                                v-if="error_usuario && error_usuario.email">
                                {{ error_usuario.email[0] }}
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_usuario">Guardar
                            Cambios</button>
                    </form>
                </div>
            </div>
        </div>
        <!-- Cambiar Contraseña -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingPassword">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapsePassword" aria-expanded="false" aria-controls="collapsePassword">
                    <h5 class="fw-bold mb-0">Cambiar Contraseña</h5>
                </button>
            </h2>
            <div id="collapsePassword" class="accordion-collapse collapse" aria-labelledby="headingPassword"
                data-bs-parent="#perfilAccordion">
                <div class="accordion-body">
                    <form @submit.prevent="cambiarPassword" class="needs-validation" novalidate>
                        <div class="form-group mb-3 position-relative">
                            <input id="password" :type="mostrarPassword ? 'text' : 'password'"
                                v-model="usuario.password" placeholder="Contraseña" class="form-control" required />
                            <i class="bi" :class="mostrarPassword ? 'bi-eye-slash' : 'bi-eye'"
                                @click="mostrarPassword = !mostrarPassword"></i>
                        </div>
                        <div class="form-group mb-3 position-relative">
                            <input id="confirmar_password" :type="mostrarConfirmación ? 'text' : 'password'"
                                v-model="usuario.confirmar_password" placeholder="Confirmar Contraseña"
                                class="form-control" required />
                            <i class="bi" :class="mostrarConfirmación ? 'bi-eye-slash' : 'bi-eye'"
                                @click="mostrarConfirmación = !mostrarConfirmación"></i>
                        </div>
                        <button type="submit" class="btn fw-bold btn-primary"
                            :disabled="loading_usuario">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'
import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading
    },
    props: {
        editar_password_usuario: Object
    },
    data() {
        return {
            mostrarPassword: false,
            mostrarConfirmación: false,
            usuario: {
                id: this.$store.state.auth.user.id || null,
                password: '',
                confirmar_password: ''
            },
            usuarioEditado: {
                id: this.$store.state.auth.user.id || null,
                name: this.$store.state.auth.user.name || '',
                email: this.$store.state.auth.user.email || '',
            },
            error_usuario: null
        }
    },
    computed: {
        result_usuario() {
            return store.getters['result_usuario']
        },
        loading_usuario() {
            return store.getters['loading_usuario']
        }
    },
    methods: {
        async cambiarPassword() {
            if (!this.usuario.password || !this.usuario.confirmar_password) {
                new Noty({
                    type: 'error',
                    text: 'Debes completar ambos campos de contraseña',
                    timeout: 3000
                }).show();
                return;
            }

            if (this.usuario.password !== this.usuario.confirmar_password) {
                new Noty({
                    type: 'error',
                    text: 'Las contraseñas no coinciden',
                    timeout: 3000
                }).show();
                return;
            }

            await store.dispatch('cambiarPassword', this.usuario);

            if (store.getters['result_usuario'] && store.getters['result_usuario'].status === true) {
                this.usuario.password = '';
                this.usuario.confirmar_password = '';

                new Noty({
                    type: 'success',
                    text: 'Contraseña actualizada correctamente',
                    timeout: 3000
                }).show();

                await store.dispatch('resetEstados')
            }
        },
        async editarUsuario() {
            await store.dispatch('actualizarPerfil', this.usuarioEditado)

            if (store.getters['result_usuario'] && store.getters['result_usuario'].status === true) {
                this.$noty({ text: 'Usuario editado correctamente', type: 'success' });

                await store.dispatch('resetEstados')
            }
        },
    }
}
</script>
<style scoped>
.bi {
    position: absolute;
    top: 8px;
    right: 15px;
    cursor: pointer;
}
</style>

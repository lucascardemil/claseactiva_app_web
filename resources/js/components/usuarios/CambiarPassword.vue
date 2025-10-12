<template>
    <loading-overlay :active="loading_usuario" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarPasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Cambiar Contraseña</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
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
import { Modal } from 'bootstrap'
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
                id: null,
                password: '',
                confirmar_password: ''
            }
        }
    },
    watch: {
        editar_password_usuario: {
            immediate: true,
            handler(editar_password_usuario) {
                if (editar_password_usuario) {
                    this.usuario.id = editar_password_usuario.id;
                }
            }
        }
    },
    computed: {
        loading_usuario() {
            return store.getters['loading_usuario']
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarPasswordModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarPasswordModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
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

                this.close();
                await store.dispatch('resetEstados')

            }

        }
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

<template>
    <loading-overlay :active="loading_usuario" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="crearUsuarioModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Crear Usuario</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="crearUsuario" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="nombreUsuario" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control"
                                :class="error_usuario && error_usuario.name ? 'is-invalid' : ''" id="nombreUsuario"
                                v-model="nuevoUsuario.name" required>
                            <div :class="error_usuario && error_usuario.name ? 'invalid-feedback' : 'valid-feedback'"
                                v-if="error_usuario && error_usuario.name">
                                {{ error_usuario.name[0] }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="rutUsuario" class="form-label fw-bold">RUT</label>
                            <input type="text" class="form-control"
                                :class="error_usuario && error_usuario.rut ? 'is-invalid' : ''" id="rutUsuario"
                                v-model="nuevoUsuario.rut" pattern="[0-9]*" inputmode="numeric"
                                @input="nuevoUsuario.rut = nuevoUsuario.rut.replace(/\D/g, '')" required>
                            <div :class="error_usuario && error_usuario.rut ? 'invalid-feedback' : 'valid-feedback'"
                                v-if="error_usuario && error_usuario.rut">
                                {{ error_usuario.rut[0] }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="emailUsuario" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control"
                                :class="error_usuario && error_usuario.email ? 'is-invalid' : ''" id="emailUsuario"
                                v-model="nuevoUsuario.email" required>
                            <div :class="error_usuario && error_usuario.email ? 'invalid-feedback' : 'valid-feedback'"
                                v-if="error_usuario && error_usuario.email">
                                {{ error_usuario.email[0] }}
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold"
                            :disabled="loading_usuario">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Modal } from 'bootstrap';
import Loading from 'vue-loading-overlay'
import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading
    },
    emits: ['usuario-creado'],
    data() {
        return {
            nuevoUsuario: {
                name: '',
                rut: '',
                email: '',
            },
        }
    },
    computed: {
        loading_usuario() {
            return store.getters['loading_usuario']
        },
        result_usuario() {
            return store.getters['result_usuario']
        },
        error_usuario() {
            return store.getters['error_usuario']
        }
    },
    methods: {
        open() {
            this.limpiarCampos();
            const modalElement = document.getElementById('crearUsuarioModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('crearUsuarioModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async crearUsuario() {
            await store.dispatch('crearUsuario', this.nuevoUsuario)

            if (store.getters['result_usuario'] && store.getters['result_usuario'].status === true) {
                this.close();
                this.$noty({ text: 'Usuario creado correctamente', type: 'success' });
                this.limpiarCampos();

                await store.dispatch('resetEstados')
            }
        },
        limpiarCampos() {
            this.nuevoUsuario = {
                name: '',
                rut: '',
                email: '',
            };
        }   
    }
}
</script>

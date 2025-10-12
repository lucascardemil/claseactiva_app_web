<template>
    <loading-overlay :active="loading_usuario" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarUsuarioModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Usuario</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editarUsuario" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="nombreUsuarioEditar" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control"
                                :class="error_usuario && error_usuario.name ? 'is-invalid' : ''" id="nombreUsuarioEditar"
                                v-model="usuarioEditado.name" required>
                            <div :class="error_usuario && error_usuario.name ? 'invalid-feedback' : 'valid-feedback'"
                                v-if="error_usuario && error_usuario.name">
                                {{ error_usuario.name[0] }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="rutUsuarioEditar" class="form-label fw-bold">RUT</label>
                            <input type="text" class="form-control"
                                :class="error_usuario && error_usuario.rut ? 'is-invalid' : ''" id="rutUsuarioEditar"
                                v-model="usuarioEditado.rut" pattern="[0-9]*" inputmode="numeric"
                                @input="usuarioEditado.rut = usuarioEditado.rut.replace(/\D/g, '')" required>
                            <div :class="error_usuario && error_usuario.rut ? 'invalid-feedback' : 'valid-feedback'"
                                v-if="error_usuario && error_usuario.rut">
                                {{ error_usuario.rut[0] }}
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="emailUsuarioEditar" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control"
                                :class="error_usuario && error_usuario.email ? 'is-invalid' : ''" id="emailUsuarioEditar"
                                v-model="usuarioEditado.email" required>
                            <div :class="error_usuario && error_usuario.email ? 'invalid-feedback' : 'valid-feedback'"
                                v-if="error_usuario && error_usuario.email">
                                {{ error_usuario.email[0] }}
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold"
                            :disabled="loading_usuario">Guardar Cambios</button>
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
    props: {
        editar_usuario: Object
    },
    emits: ['usuario-editado'],
    data() {
        return {
            usuarioEditado: {
                id: null,
                name: '',
                rut: '',
                email: '',
            },
        }
    },
    watch: {
        editar_usuario: {
            immediate: true,
            handler(editar_usuario) {
                if (editar_usuario) {
                    this.usuarioEditado.id = editar_usuario.id;
                    this.usuarioEditado.name = editar_usuario.name;
                    this.usuarioEditado.rut = editar_usuario.rut;
                    this.usuarioEditado.email = editar_usuario.email;
                }
            }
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
            const modalElement = document.getElementById('editarUsuarioModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarUsuarioModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async editarUsuario() {
            await store.dispatch('editarUsuario', this.usuarioEditado)

            if (store.getters['result_usuario'] && store.getters['result_usuario'].status === true) {
                this.close();
                this.$noty({ text: 'Usuario editado correctamente', type: 'success' });
                this.limpiarCampos();

                await store.dispatch('resetEstados')
                this.$emit('usuario-editado');
            }
        },
        limpiarCampos() {
            this.usuarioEditado = {
                id: null,
                name: '',
                rut: '',
                email: '',
            };
        }   
    }
}
</script>
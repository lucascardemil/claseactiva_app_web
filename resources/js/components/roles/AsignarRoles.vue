<template>
    <loading-overlay :active="loading_roles" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="asignarRolesModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Asignar Rol</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <label for="rolesDisponibles" class="form-label fw-bold">Roles disponibles</label>
                    <div class="form-check" v-for="rol in roles" :key="rol.id">
                        <input class="form-check-input" type="checkbox" :id="'rol-' + rol.id" :value="rol.name"
                            v-model="rolesAsignados" />
                        <label class="form-check-label" :for="'rol-' + rol.id">{{ rol.name }}</label>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary fw-bold" :disabled="!rolesAsignados.length || loading_roles"
                        @click="asignarRoles">
                        Guardar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Modal } from 'bootstrap'
import Loading from 'vue-loading-overlay'
import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading
    },
    props: {
        usuario: Object
    },
    data() {
        return {
            roles: store.getters['roles'] || [],
            rolesAsignados: [],
            usuarioSeleccionado: null
        }
    },
    computed: {
        loading_roles() {
            return store.getters['loading_roles']
        },
        result_roles() {
            return store.getters['result_roles']
        },
        error_roles() {
            return store.getters['error_roles']
        }
    },
    watch: {
        usuario: {
            immediate: true,
            handler(usuario) {
                if (usuario) {
                    this.usuarioSeleccionado = usuario.id;
                }
            }
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('asignarRolesModal')
            this.modal = new Modal(modalElement)
            this.modal.show()
        },
        close() {
            const modalElement = document.getElementById('asignarRolesModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async asignarRoles() {
            if (!this.usuarioSeleccionado) return

            await store.dispatch('asignarRoles', {
                usuarioId: this.usuarioSeleccionado,
                roles: this.rolesAsignados
            })

            if (store.getters['result_roles'] && store.getters['result_roles'].status === true) {
                this.close()
                this.$noty({ text: 'Roles asignados correctamente', type: 'success' })
                this.rolesAsignados = []
            }

            await store.dispatch('resetEstados')
        }
    },
}
</script>

<template>
    <loading-overlay :active="loading_roles" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarPermisosModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Asignar Permisos a Rol</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <label for="permisosDisponibles" class="form-label fw-bold">Permisos disponibles</label>
                    <div class="form-check" v-for="permiso in permisos" :key="permiso.id">
                        <input class="form-check-input" type="checkbox" :id="'permiso-' + permiso.id"
                            :value="permiso.name" v-model="permisosAsignados" />
                        <label class="form-check-label" :for="'permiso-' + permiso.id">{{ permiso.name }}</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary fw-bold" :disabled="!permisosAsignados.length || loading_roles"
                        @click="asignarPermisosRol">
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
        rol: Object
    },
    data() {
        return {
            permisos: store.getters['permisos'] || [],
            permisosAsignados: [],
            rolSeleccionado: null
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
        rol: {
            immediate: true,
            handler(rol) {
                if (rol) {
                    this.rolSeleccionado = rol.id;
                    this.permisosAsignados = rol.permissions ? rol.permissions.map(p => p.name) : []
                }
            }
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarPermisosModal')
            const modal = new Modal(modalElement)
            modal.show()
        },
        close() {
            const modalElement = document.getElementById('editarPermisosModal')
            const modal = Modal.getInstance(modalElement)
            if (modal) modal.hide()
        },
        async asignarPermisosRol() {
            if (!this.rolSeleccionado) return

            await store.dispatch('asignarPermisosRol', {
                rolId: this.rolSeleccionado,
                permisos: this.permisosAsignados
            })

            if (store.getters['result_roles'] && store.getters['result_roles'].status === true) {
                this.close()
                this.$noty({ text: store.getters['result_roles'].message, type: 'success' })
                this.permisosAsignados = []
            }

            await store.dispatch('resetEstados')
        }
    }
}
</script>

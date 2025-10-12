<template>
    <div>
        <loading-overlay :active="loading_roles" :is-full-page="false" />

        <div class="row justify-content-between mb-5 align-items-center">
            <div class="col-6">
                <h2 class="fw-bold mb-0">Gestionar Roles</h2>
            </div>
            <div class="col-6 d-flex justify-content-end">
                <button class="btn fw-bold btn-primary" @click="openCrearModal()">
                    <i class="bi bi-plus"></i> Crear rol
                </button>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Permisos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(rol, index) in ListaRoles" :key="rol.id">
                        <td>{{ rol.name }}</td>
                        <td>
                            <span
                                v-if="rol.permissions && rol.permissions.length">
                                <span v-for="(permiso, i) in rol.permissions" :key="permiso.id"
                                    class="badge bg-secondary me-1">
                                    {{ permiso.name }}
                                </span>
                            </span>
                            <span v-else class="text-muted">Sin permisos</span>
                        </td>
                        <td>
                            <button class="btn fw-bold btn-warning me-2" @click="openEditModal(rol)">
                                <i class="bi bi-pencil-square"></i> Editar
                            </button>
                            <button class="btn fw-bold btn-success me-2" @click="openEditPermisosModal(rol)">
                                <i class="bi bi-check2-square"></i> Permisos
                            </button>
                            <!-- <button class="btn fw-bold btn-danger" @click="eliminarRol(rol.id)" :disabled="loading">
                                <i class="bi bi-trash"></i>
                            </button> -->
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />

        <CrearRol ref="crearRolModal"/>
        <EditarRol ref="editarRolModal" :rol="selectedRol"/>
        <AsignarPermisos ref="editarPermisosModal" :rol="selectedRol"/>
    </div>
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import store from '@/store'
import CrearRol from './CrearRol.vue'
import EditarRol from './EditarRol.vue'
import AsignarPermisos from './AsignarPermisosRoles.vue'
import PaginacionComponent from '../tools/PaginationComponent.vue'

export default {
    components: {
        'loading-overlay': Loading,
        CrearRol,
        EditarRol,
        AsignarPermisos,
        PaginacionComponent
    },
    data() {
        return {
            mostrarModal: false,
            paginaActual: 1,
            filasPorPagina: 10,
            selectedRol: null,
        }
    },
    computed: {
        totalPaginas() {
            return Math.ceil(store.getters['roles'].length / this.filasPorPagina);
        },
        ListaRoles() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['roles'].slice(start, end);
        },
        loading_roles() {
            return store.getters['loading_roles']
        }
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openCrearModal() {
            this.$refs.crearRolModal.open();
        },
        openEditModal(rol) {
            if (rol) {
                this.selectedRol = { ...rol };
                this.$refs.editarRolModal.open();
            }
        },
        openEditPermisosModal(rol) {
            if (rol) {
                this.selectedRol = { ...rol };
                this.$refs.editarPermisosModal.open();
            }
        },
        
        async eliminarRol(rolId) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar este rol?',
                    layout: 'center',
                    theme: 'bootstrap-v4',
                    modal: true,
                    killer: true,
                    buttons: [
                        Noty.button('Sí', 'btn fw-bold btn-danger me-2', () => {
                            noty.close();
                            resolve(true);
                        }),
                        Noty.button('Cancelar', 'btn fw-bold btn-secondary', () => {
                            noty.close();
                            resolve(false);
                        })
                    ]
                }).show();
            });

            if (!confirmed) return;

            await store.dispatch('eliminarRol', rolId)
        },

        async obtenerRoles() {
            await store.dispatch('obtenerRoles')
        },
        async obtenerPermisos() {
            await store.dispatch('obtenerPermisos')
        },
    },
    mounted() {
        this.obtenerRoles();
        this.obtenerPermisos();
    },
}
</script>

<template>
    <div>
        <loading-overlay :active="loading_usuario" :is-full-page="false" />

        <div class="row justify-content-between mb-5 align-items-center">
            <div class="col-6">
                <h2 class="fw-bold mb-0">Gestión de Usuarios</h2>
            </div>
            <div class="col-6 d-flex justify-content-end">
                <div class="col-12 d-flex justify-content-end">
                    <button class="btn fw-bold btn-primary" @click="openCrearModal()">
                        <i class="bi bi-plus"></i> Crear Usuario
                    </button>
                </div>
            </div>
        </div>

        <div class="row mt-4 g-4">
            <div class="col-md-6 col-lg-4" v-for="(usuario, index) in ListaUsuarios" :key="usuario.id">
                <div class="card h-100 border-0 shadow-lg rounded-4 bg-white position-relative usuario-card">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div
                                class="avatar bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center">
                                <i class="bi bi-person"></i>
                            </div>
                            <div>
                                <h5 class="card-title fw-bold mb-1 text-dark">
                                    {{ usuario.name }}
                                </h5>
                                <h6 class="card-subtitle mb-0 text-muted small">
                                    {{ usuario.email }}
                                </h6>
                            </div>
                        </div>
                        <ul class="list-unstyled mb-4">
                            <li class="mb-1"><i
                                    class="bi bi-credit-card-2-front me-2 text-primary"></i><strong>RUT:</strong> {{
                                        usuario.rut }}</li>
                            <li>
                                <i class="bi bi-person-badge me-2 text-primary"></i>
                                <strong>Rol: </strong>
                                <span v-if="usuario.roles && usuario.roles.length"
                                    class="badge rounded-pill bg-gradient bg-info text-dark">
                                    {{ usuario.roles[0].name }}
                                </span>
                                <span v-else class="text-muted">Sin rol</span>
                            </li>
                        </ul>
                        <div class="mt-auto">
                            <div class="dropdown">
                                <button
                                    class="btn btn-gradient-primary fw-bold w-100 rounded-pill py-2 dropdown-toggle shadow-sm"
                                    type="button" :id="'accionesDropdown' + usuario.id" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="bi bi-gear me-2"></i> Acciones
                                </button>
                                <ul class="dropdown-menu w-100 rounded-3 shadow"
                                    :aria-labelledby="'accionesDropdown' + usuario.id">
                                    <li>
                                        <button class="dropdown-item" @click="openEditModal(usuario)">
                                            <i class="bi bi-pencil-square me-2"></i> Editar Usuario
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item" @click="openEditPasswordModal(usuario)">
                                            <i class="bi bi-lock me-2"></i> Cambiar Contraseña
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item" @click="openEditRolModal(usuario)">
                                            <i class="bi bi-person-badge me-2"></i> Asignar Rol
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item text-danger" @click="eliminarUsuario(usuario.id)"
                                            :disabled="loading_usuario">
                                            <i class="bi bi-trash me-2"></i> Eliminar
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />

        <CrearUsuario ref="crearUsuarioModal" />
        <EditarUsuario ref="editarUsuarioModal" :editar_usuario="selectedUsuario" />
        <CambiarPassword ref="editarPasswordModal" :editar_password_usuario="selectedUsuario" />
        <AsignarRoles ref="asignarRolesModal" :usuario="selectedUsuario" />
    </div>
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'


import store from '@/store'
import CrearUsuario from './CrearUsuario.vue'
import EditarUsuario from './EditarUsuario.vue'
import PaginacionComponent from '../tools/PaginationComponent.vue'
import CambiarPassword from './CambiarPassword.vue'
import AsignarRoles from '../roles/AsignarRoles.vue'

export default {
    components: {
        'loading-overlay': Loading,
        CrearUsuario,
        EditarUsuario,
        CambiarPassword,
        AsignarRoles,
        PaginacionComponent
    },
    data() {
        return {
            mostrarModal: false,
            paginaActual: 1,
            filasPorPagina: 10,
            selectedUsuario: null,
        }
    },
    computed: {
        totalPaginas() {
            return Math.ceil(store.getters['usuarios'].length / this.filasPorPagina);
        },
        ListaUsuarios() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['usuarios'].slice(start, end);
        },
        loading_usuario() {
            return store.getters['loading_usuario']
        },
        result_usuario() {
            return store.getters['result_usuario']
        },
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openCrearModal() {
            this.$refs.crearUsuarioModal.open();
        },
        openEditModal(usuario) {
            if (usuario) {
                this.selectedUsuario = { ...usuario };
                this.$refs.editarUsuarioModal.open();
            }
        },
        openEditPasswordModal(usuario) {
            if (usuario) {
                this.selectedUsuario = { ...usuario };
                this.$refs.editarPasswordModal.open();
            }
        },
        openEditRolModal(usuario) {
            if (usuario) {
                this.selectedUsuario = { ...usuario };
                this.$refs.asignarRolesModal.open();
            }
        },


        async eliminarUsuario(usuarioId) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar este usuario?',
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

            await store.dispatch('eliminarUsuario', usuarioId)

            if (store.getters['result_usuario'] && store.getters['result_usuario'].status === true) {
                this.$noty({ text: store.getters['result_usuario'].message, type: 'success' });

                await store.dispatch('resetEstados')
            }
        },

        async obtenerUsuarios() {
            await store.dispatch('obtenerUsuarios')
        },
        async obtenerRoles() {
            await store.dispatch('obtenerRoles')
        },

    },
    mounted() {
        this.obtenerUsuarios();
        this.obtenerRoles();
    }
}
</script>


<style scoped>
.btn-gradient-primary {
    background: linear-gradient(90deg, #4f8cff 0%, #6dd5ed 100%);
    color: #fff;
    border: none;
}

.btn-gradient-primary:hover,
.btn-gradient-primary:focus {
    background: linear-gradient(90deg, #3578e5 0%, #38b6ff 100%);
    color: #fff;
}

.avatar {
    width: 48px;
    height: 48px;
    font-size: 1.5rem;
    box-shadow: 0 2px 8px rgba(79, 140, 255, 0.12);
}

.badge-categorias span {
    background: linear-gradient(90deg, #f7971e 0%, #ffd200 100%);
    color: #fff;
    font-weight: 500;
}
</style>

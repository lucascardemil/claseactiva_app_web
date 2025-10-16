<template>
    <loading-overlay :active="loading_asignatura" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="card">
        <div class="card-header fw-bold">
            Crear Asignatura
        </div>
        <div class="card-body">
            <form @submit.prevent="crear">
                <div class="mb-3">
                    <label for="nombreAsignatura" class="form-label fw-bold">Nombre</label>
                    <input type="text" class="form-control" id="nombreAsignatura" v-model="nombreAsignatura" required>
                </div>
                <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_asignatura">Guardar</button>
            </form>
        </div>
    </div>
    <div class="mt-4">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Niveles</th>
                    <th>Ejes</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(asignatura, index) in ListaAsignaturas" :key="asignatura.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ asignatura.nombre }}</td>
                    <td>
                        <span v-for="nivel in asignatura.niveles" :key="nivel.id" class="badge bg-secondary me-1">
                            {{ nivel.nombre }}
                        </span>
                    </td>
                    <td>
                        <span v-for="eje in asignatura.ejes" :key="eje.id" class="badge bg-info text-dark me-1">
                            {{ eje.nombre }}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-2" @click="openEditModal(asignatura)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" @click="eliminarAsignatura(asignatura)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <tr v-if="!(ListaAsignaturas.length)">
                    <td colspan="3" class="text-center">No hay asignaturas</td>
                </tr>
            </tbody>
        </table>

        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />
    </div>

    <EditarAsignatura ref="editarAsignaturaModal" :asignatura="selectedAsignatura"/>
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import PaginacionComponent from '../../tools/PaginationComponent.vue'
import EditarAsignatura from './EditarAsignatura.vue'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading,
        PaginacionComponent,
        EditarAsignatura
    },
    emits: ['asignatura-creada'],
    data() {
        return {
            nombreAsignatura: '',
            paginaActual: 1,
            filasPorPagina: 5,
            selectedAsignatura: null,
        }
    },
    computed: {
        loading_asignatura() {
            return store.getters['loading_asignatura']
        },
        result_asignatura() {
            return store.getters['result_asignatura']
        },
        error_asignatura() {
            return store.getters['error_asignatura']
        },
        totalPaginas() {
            return Math.ceil(store.getters['asignaturas'].length / this.filasPorPagina);
        },
        ListaAsignaturas() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['asignaturas'].slice(start, end);
        },
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openEditModal(asignatura) {
            if (asignatura) {
                this.selectedAsignatura = { ...asignatura };
                this.$refs.editarAsignaturaModal.open();
            }
        },
        async crear() {
            await store.dispatch('crearAsignatura', { nombre: this.nombreAsignatura })

            if (store.getters['result_asignatura'] && store.getters['result_asignatura'].status === true) {
                this.$noty({ text: 'Asignatura creada correctamente', type: 'success' });
                this.nombreAsignatura = '';
            }

            if (store.getters['error_asignatura']) {
                this.$noty({ text: store.getters['error_asignatura'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async eliminarAsignatura(asignatura) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar esta asignatura?',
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

            await store.dispatch('eliminarAsignatura', asignatura.id);

            if (store.getters['result_asignatura'] && store.getters['result_asignatura'].status === true) {
                this.$noty({ text: 'Asignatura eliminada correctamente', type: 'success' });
            }

            if (store.getters['error_asignatura']) {
                this.$noty({ text: store.getters['error_asignatura'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        },
        async obtenerAsignaturas() {
            await store.dispatch('obtenerAsignaturas')
        },
    },
    mounted() {
        this.obtenerAsignaturas();
    },
}
</script>

<template>
    <loading-overlay :active="loading_unidad" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="card">
        <div class="card-header fw-bold">
            Crear Unidad
        </div>
        <div class="card-body">
            <form @submit.prevent="crear">
                <div class="mb-3">
                    <label for="nombreUnidad" class="form-label fw-bold">Nombre</label>
                    <input type="text" class="form-control" id="nombreUnidad" v-model="nombreUnidad"
                        required>
                </div>
                <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_unidad">Guardar</button>
            </form>
        </div>
    </div>

    <div class="mt-4">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Objetivo de Aprendizaje</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(unidad, index) in ListaUnidades" :key="unidad.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ unidad.nombre }}</td>
                    <td>
                        <template v-for="(objetivo, objetivoIndex) in unidad.objetivos_aprendizaje" :key="objetivo.id">
                            <span class="badge bg-secondary me-1">
                                {{ objetivo.descripcion.split(':')[0] }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-2" @click="openEditModal(unidad)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" @click="eliminarUnidad(unidad)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <tr v-if="!(ListaUnidades.length)">
                    <td colspan="3" class="text-center">No hay unidades</td>
                </tr>
            </tbody>
        </table>

        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" 
            @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />
    </div>

    <EditarUnidad ref="editarUnidadModal" :unidad="selectedUnidad" />
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import PaginacionComponent from '../../tools/PaginationComponent.vue'
import EditarUnidad from './EditarUnidad.vue'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading,
        PaginacionComponent,
        EditarUnidad
    },
    data() {
        return {
            nombreUnidad: '',
            paginaActual: 1,
            filasPorPagina: 5,
            selectedUnidad: null,
        }
    },
    computed: {
        loading_unidad() {
            return store.getters['loading_unidad']
        },
        result_unidad() {
            return store.getters['result_unidad']
        },
        error_unidad() {
            return store.getters['error_unidad']
        },
        totalPaginas() {
            return Math.ceil(store.getters['unidades'].length / this.filasPorPagina);
        },
        ListaUnidades() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['unidades'].slice(start, end);
        }
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openEditModal(unidad) {
            if (unidad) {
                this.selectedUnidad = { ...unidad };
                this.$refs.editarUnidadModal.open();
            }
        },
        async crear() {
            await store.dispatch('crearUnidad', { 
                nombre: this.nombreUnidad, 
                tipos_unidades: this.nuevoTiposUnidad 
            })

            if (store.getters['result_unidad'] && store.getters['result_unidad'].status === true) {
                this.$noty({ text: 'Unidad creada correctamente', type: 'success' });
                this.nombreUnidad = '';
                this.nuevoTiposUnidad = [];
            }

            if (store.getters['error_unidad']) {
                this.$noty({ text: store.getters['error_unidad'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async eliminarUnidad(unidad) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar esta unidad?',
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

            await store.dispatch('eliminarUnidad', unidad.id);

            if (store.getters['result_unidad'] && store.getters['result_unidad'].status === true) {
                this.$noty({ text: 'Unidad eliminada correctamente', type: 'success' });
            }

            if (store.getters['error_unidad']) {
                this.$noty({ text: store.getters['error_unidad'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        },
        async obtenerUnidades() {
            await store.dispatch('obtenerUnidades')
        }
    },
    mounted() {
        this.obtenerUnidades();
    },
}
</script>

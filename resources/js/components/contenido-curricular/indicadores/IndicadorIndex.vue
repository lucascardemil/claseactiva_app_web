<template>
    <loading-overlay :active="loading_indicador" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="card">
        <div class="card-header fw-bold">
            Crear Indicador
        </div>
        <div class="card-body">
            <form @submit.prevent="crear">
                <div class="mb-3">
                    <label for="descripcionIndicador" class="form-label fw-bold">Descripción</label>
                    <textarea class="form-control" id="descripcionIndicador" v-model="descripcionIndicador"></textarea>
                </div>
                <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_indicador">Guardar</button>
            </form>
        </div>
    </div>
    <div class="mt-4">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Descripción</th>
                    <th>Objetivo de Aprendizaje</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(indicador, index) in ListaIndicadores" :key="indicador.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ indicador.descripcion }}</td>
                    <td>
                        <template v-for="(objetivo, objetivoIndex) in indicador.objetivos_aprendizaje" :key="objetivo.id">
                            <span class="badge bg-secondary me-1">
                                {{ objetivo.descripcion.split(':')[0] }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-2" @click="openEditModal(indicador)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" @click="eliminarIndicador(indicador)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <tr v-if="!(ListaIndicadores.length)">
                    <td colspan="4" class="text-center">No hay indicadores</td>
                </tr>
            </tbody>
        </table>

        <PaginacionComponent
            :paginaActual="paginaActual"
            :totalPaginas="totalPaginas"
            @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual"
        />
    </div>

    <EditarIndicador ref="editarIndicadorModal" :indicador="selectedIndicador" />
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import PaginacionComponent from '../../tools/PaginationComponent.vue'
import EditarIndicador from './EditarIndicador.vue'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading,
        PaginacionComponent,
        EditarIndicador
    },
    emits: ['indicador-creado'],
    data() {
        return {
            descripcionIndicador: '',
            paginaActual: 1,
            filasPorPagina: 5,
            selectedIndicador: null,
        }
    },
    computed: {
        loading_indicador() {
            return store.getters['loading_indicador']
        },
        result_indicador() {
            return store.getters['result_indicador']
        },
        error_indicador() {
            return store.getters['error_indicador']
        },
        totalPaginas() {
            return Math.ceil(store.getters['indicadores'].length / this.filasPorPagina);
        },
        ListaIndicadores() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['indicadores'].slice(start, end);
        },
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openEditModal(indicador) {
            if (indicador) {
                this.selectedIndicador = { ...indicador };
                this.$refs.editarIndicadorModal.open();
            }
        },
        async crear() {
            await store.dispatch('crearIndicador', {
                descripcion: this.descripcionIndicador
            })

            if (store.getters['result_indicador']?.status === true) {
                this.$noty({ text: 'Indicador creado correctamente', type: 'success' });
                this.nombreIndicador = '';
                this.descripcionIndicador = '';
            }

            if (store.getters['error_indicador']) {
                this.$noty({ text: store.getters['error_indicador'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async eliminarIndicador(indicador) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar este indicador?',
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

            await store.dispatch('eliminarIndicador', indicador.id);

            if (store.getters['result_indicador']?.status === true) {
                this.$noty({ text: 'Indicador eliminado correctamente', type: 'success' });
            }

            if (store.getters['error_indicador']) {
                this.$noty({ text: store.getters['error_indicador'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        },
        async obtenerIndicadores() {
            await store.dispatch('obtenerIndicadores')
        },
    },
    mounted() {
        this.obtenerIndicadores();
    },
}
</script>

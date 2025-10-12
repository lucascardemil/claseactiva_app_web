<template>
    <loading-overlay :active="loading_objetivo" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="card">
        <div class="card-header fw-bold">
            Crear Objetivo de Aprendizaje
        </div>
        <div class="card-body">
            <form @submit.prevent="crear">
                <div class="mb-3">
                    <label for="descripcionObjetivo" class="form-label fw-bold">Descripción</label>
                    <textarea class="form-control" id="descripcionObjetivo" v-model="descripcionObjetivo" rows="5"
                        required></textarea>
                </div>
                <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_objetivo">
                    Guardar
                </button>
            </form>
        </div>
    </div>

    <div class="mt-4">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Niveles</th>
                    <th>Asignaturas</th>
                    <th>Ejes</th>
                    <th>Indicadores</th>
                    <th>Habilidades</th>
                    <th>Unidades</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(objetivo, index) in ListaObjetivos" :key="objetivo.id">
                    <td>{{ index + 1 }}</td>
                    <td>
                        <template v-for="(eje, ejeIndex) in objetivo.ejes" :key="eje.id">
                            <span class="badge bg-secondary me-1" v-if="eje.asignaturas[0]?.niveles.length">
                                {{ eje.asignaturas[0].niveles[0].nombre }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <template v-for="(eje, ejeIndex) in objetivo.ejes" :key="eje.id">
                            <span class="badge bg-secondary me-1" v-for="(asignatura, asignaturaIndex) in eje.asignaturas" :key="asignatura.id">
                                {{ asignatura.nombre }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <template v-for="(eje, ejeIndex) in objetivo.ejes" :key="eje.id">
                            <span class="badge bg-secondary me-1">
                                {{ eje.nombre }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <template v-for="(indicador, indicadorIndex) in objetivo.indicadores" :key="indicador.id">
                            <span class="badge bg-secondary me-1">
                                {{ indicador.descripcion }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <template v-for="(habilidad, habilidadIndex) in objetivo.habilidades" :key="habilidad.id">
                            <span class="badge bg-secondary me-1">
                                {{ habilidad.descripcion }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <template v-for="(unidad, unidadIndex) in objetivo.unidades" :key="unidad.id">
                            <span class="badge bg-secondary me-1">
                                {{ unidad.nombre }}
                            </span>
                        </template>
                    </td>
                    <td>{{ objetivo.descripcion }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning me-2" @click="openEditModal(objetivo)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" @click="eliminarObjetivo(objetivo)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <tr v-if="!(ListaObjetivos.length)">
                    <td colspan="5" class="text-center">No hay objetivos</td>
                </tr>
            </tbody>
        </table>

        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />
    </div>

    <EditarObjetivoAprendizaje ref="editarObjetivoModal" :objetivo="selectedObjetivo" />
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import PaginacionComponent from '../../tools/PaginationComponent.vue'
import EditarObjetivoAprendizaje from './EditarObjetivoAprendizaje.vue'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading,
        PaginacionComponent,
        EditarObjetivoAprendizaje
    },
    data() {
        return {
            descripcionObjetivo: '',
            paginaActual: 1,
            filasPorPagina: 5,
            selectedObjetivo: null,
        }
    },
    computed: {
        loading_objetivo() {
            return store.getters['loading_objetivo']
        },
        result_objetivo() {
            return store.getters['result_objetivo']
        },
        error_objetivo() {
            return store.getters['error_objetivo']
        },
        totalPaginas() {
            return Math.ceil(store.getters['objetivos'].length / this.filasPorPagina);
        },
        ListaObjetivos() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['objetivos'].slice(start, end);
        },
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openEditModal(objetivo) {
            if (objetivo) {
                this.selectedObjetivo = { ...objetivo };
                this.$refs.editarObjetivoModal.open();
            }
        },
        async crear() {
            await store.dispatch('crearObjetivo', { descripcion: this.descripcionObjetivo })

            if (this.result_objetivo?.status === true) {
                this.$noty({ text: 'Objetivo creado correctamente', type: 'success' });
                this.descripcionObjetivo = '';
            }

            if (this.error_objetivo) {
                this.$noty({ text: this.error_objetivo, type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async eliminarObjetivo(objetivo) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar este objetivo?',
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

            await store.dispatch('eliminarObjetivo', objetivo.id);

            if (this.result_objetivo?.status === true) {
                this.$noty({ text: 'Objetivo eliminado correctamente', type: 'success' });
            }

            if (this.error_objetivo) {
                this.$noty({ text: this.error_objetivo, type: 'error' });
            }

            await store.dispatch('resetEstados');
        },
        async obtenerObjetivos() {
            await store.dispatch('obtenerObjetivos')
        },
    },
    mounted() {
        this.obtenerObjetivos();
    },
}
</script>

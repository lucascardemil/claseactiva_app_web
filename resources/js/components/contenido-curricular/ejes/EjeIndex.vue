<template>
    <loading-overlay :active="loading_eje" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="card">
        <div class="card-header fw-bold">
            Crear Eje
        </div>
        <div class="card-body">
            <form @submit.prevent="crear">
                <div class="mb-3">
                    <label for="nombreEje" class="form-label fw-bold">Nombre</label>
                    <input type="text" class="form-control" id="nombreEje" v-model="nombreEje" required>
                </div>
                <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_eje">Guardar</button>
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
                    <th>Asignatura</th>
                    <th>Objetivo de Aprendizaje</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(eje, index) in ListaEjes" :key="eje.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ eje.nombre }}</td>
                    <td>
                        <template v-if="eje.asignaturas[0]?.niveles[0]">
                            <span class="badge bg-secondary me-1">
                                {{ eje.asignaturas[0].niveles[0].nombre }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <span class="badge bg-secondary me-1" v-for="(asignatura, idx) in eje.asignaturas"
                            :key="asignatura.id">
                            {{ asignatura.nombre }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-secondary me-1" v-for="(objetivo, idx) in eje.objetivos_aprendizaje"
                            :key="objetivo.id">
                            {{ objetivo.descripcion.split(':')[0] }}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-2" @click="openEditModal(eje)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" @click="eliminarEje(eje)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <tr v-if="!(ListaEjes.length)">
                    <td colspan="4" class="text-center">No hay ejes</td>
                </tr>
            </tbody>
        </table>

        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />
    </div>

    <EditarEje ref="editarEjeModal" :eje="selectedEje" />
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import PaginacionComponent from '../../tools/PaginationComponent.vue'
import EditarEje from './EditarEje.vue'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading,
        PaginacionComponent,
        EditarEje
    },
    emits: ['eje-creado'],
    data() {
        return {
            nombreEje: '',
            paginaActual: 1,
            filasPorPagina: 5,
            selectedEje: null,
        }
    },
    computed: {
        loading_eje() {
            return store.getters['loading_eje']
        },
        result_eje() {
            return store.getters['result_eje']
        },
        error_eje() {
            return store.getters['error_eje']
        },
        totalPaginas() {
            return Math.ceil(store.getters['ejes'].length / this.filasPorPagina);
        },
        ListaEjes() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['ejes'].slice(start, end);
        },
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openEditModal(eje) {
            if (eje) {
                this.selectedEje = { ...eje };
                this.$refs.editarEjeModal.open();
            }
        },
        async crear() {
            await store.dispatch('crearEje', { nombre: this.nombreEje })

            if (store.getters['result_eje'] && store.getters['result_eje'].status === true) {
                this.$noty({ text: 'Eje creado correctamente', type: 'success' });
                this.nombreEje = '';
            }

            if (store.getters['error_eje']) {
                this.$noty({ text: store.getters['error_eje'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async eliminarEje(eje) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar este eje?',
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

            await store.dispatch('eliminarEje', eje.id);

            if (store.getters['result_eje'] && store.getters['result_eje'].status === true) {
                this.$noty({ text: 'Eje eliminado correctamente', type: 'success' });
            }

            if (store.getters['error_eje']) {
                this.$noty({ text: store.getters['error_eje'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        },
        async obtenerEjes() {
            await store.dispatch('obtenerEjes')
        },
    },
    mounted() {
        this.obtenerEjes();
    },
}
</script>

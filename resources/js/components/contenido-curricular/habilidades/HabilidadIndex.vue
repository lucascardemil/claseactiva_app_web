<template>
    <loading-overlay :active="loading_habilidad" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="card mb-4">
        <div class="card-header fw-bold">
            Crear Tipo de Habilidad
        </div>
        <div class="card-body">
            <form @submit.prevent="crearTH">
                <div class="mb-3">
                    <label for="nombreTipoHabilidad" class="form-label fw-bold">Nombre</label>
                    <input type="text" class="form-control" id="nombreTipoHabilidad" v-model="nombreTipoHabilidad"
                        required>
                </div>
                <button type="submit" class="btn btn-primary fw-bold"
                    :disabled="loading_tipo_habilidad">Guardar</button>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-header fw-bold">
            Crear Habilidad
        </div>
        <div class="card-body">
            <form @submit.prevent="crearH">
                <div class="mb-3">
                    <label for="descripcionHabilidad" class="form-label fw-bold">Descripcion</label>
                    <textarea class="form-control mt-2" rows="3" placeholder="Descripción detallada (opcional)"
                        v-model="descripcionHabilidad"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Relacionar con Tipo de Habilidad</label>
                    <div v-for="tipo_habilidad in $store.getters['tipos_habilidad']" :key="tipo_habilidad.id"
                        class="form-check">
                        <input class="form-check-input" type="checkbox" :value="tipo_habilidad.id"
                            v-model="nuevoTiposHabilidad" :id="'tipo_habilidad_' + tipo_habilidad.id">
                        <label class="form-check-label" :for="'tipo_habilidad_' + tipo_habilidad.id">{{
                            tipo_habilidad.nombre }}</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_habilidad">Guardar</button>
            </form>
        </div>
    </div>
    <div class="mt-4">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Descripcion</th>
                    <th>Tipos de Habilidades</th>
                    <th>Objetivo de Aprendizaje</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(habilidad, index) in ListaHabilidades" :key="habilidad.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ habilidad.descripcion }}</td>
                    <td>
                        <template v-for="(tipo, tipoIndex) in habilidad.tipos_habilidades" :key="tipo.id">
                            <span class="badge bg-secondary me-1">
                                {{ tipo.nombre}}
                            </span>
                        </template>
                    </td>
                    <td>
                        <template v-for="(objetivo, objetivoIndex) in habilidad.objetivos_aprendizaje" :key="objetivo.id">
                            <span class="badge bg-secondary me-1">
                                {{ objetivo.descripcion.split(':')[0] }}
                            </span>
                        </template>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-2" @click="openEditModal(habilidad)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" @click="eliminarHabilidad(habilidad)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <tr v-if="!(ListaHabilidades.length)">
                    <td colspan="3" class="text-center">No hay habilidades</td>
                </tr>
            </tbody>
        </table>

        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />
    </div>

    <EditarHabilidad ref="editarHabilidadModal" :habilidad="selectedHabilidad" />
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import PaginacionComponent from '../../tools/PaginationComponent.vue'
import EditarHabilidad from './EditarHabilidad.vue'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading,
        PaginacionComponent,
        EditarHabilidad
    },
    emits: ['habilidad-creada'],
    data() {
        return {
            nombreTipoHabilidad: '',
            descripcionHabilidad: '',
            nuevoTiposHabilidad: [],
            paginaActual: 1,
            filasPorPagina: 5,
            selectedHabilidad: null,
        }
    },
    computed: {
        loading_habilidad() {
            return store.getters['loading_habilidad']
        },
        result_habilidad() {
            return store.getters['result_habilidad']
        },
        error_habilidad() {
            return store.getters['error_habilidad']
        },
        totalPaginas() {
            return Math.ceil(store.getters['habilidades'].length / this.filasPorPagina);
        },
        ListaHabilidades() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['habilidades'].slice(start, end);
        },

        loading_tipo_habilidad() {
            return store.getters['loading_tipo_habilidad']
        },
        result_tipo_habilidad() {
            return store.getters['result_tipo_habilidad']
        },
        error_tipo_habilidad() {
            return store.getters['error_tipo_habilidad']
        },
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openEditModal(habilidad) {
            if (habilidad) {
                this.selectedHabilidad = { ...habilidad };
                this.$refs.editarHabilidadModal.open();
            }
        },
        async crearTH() {
            await store.dispatch('crearTipoHabilidad', { nombre: this.nombreTipoHabilidad })

            if (store.getters['result_tipo_habilidad'] && store.getters['result_tipo_habilidad'].status === true) {
                this.$noty({ text: 'Tipo de habilidad creado correctamente', type: 'success' });
                this.nombreTipoHabilidad = '';
            }

            if (store.getters['error_tipo_habilidad']) {
                this.$noty({ text: store.getters['error_tipo_habilidad'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async crearH() {

            await store.dispatch('crearHabilidad', { descripcion: this.descripcionHabilidad, tipos_habilidades: this.nuevoTiposHabilidad })

            if (store.getters['result_habilidad'] && store.getters['result_habilidad'].status === true) {
                this.$noty({ text: 'Habilidad creada correctamente', type: 'success' });
                this.descripcionHabilidad = '';
                this.nuevoTiposHabilidad = [];
            }

            if (store.getters['error_habilidad']) {
                this.$noty({ text: store.getters['error_habilidad'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async eliminarHabilidad(habilidad) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar esta habilidad?',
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

            await store.dispatch('eliminarHabilidad', habilidad.id);

            if (store.getters['result_habilidad'] && store.getters['result_habilidad'].status === true) {
                this.$noty({ text: 'Habilidad eliminada correctamente', type: 'success' });
            }

            if (store.getters['error_habilidad']) {
                this.$noty({ text: store.getters['error_habilidad'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        },
        async obtenerHabilidades() {
            await store.dispatch('obtenerHabilidades')
        },
        async obtenerTiposHabilidad() {
            await store.dispatch('obtenerTiposHabilidad')
        },
    },
    mounted() {
        this.obtenerHabilidades();
        this.obtenerTiposHabilidad();
    },
}
</script>

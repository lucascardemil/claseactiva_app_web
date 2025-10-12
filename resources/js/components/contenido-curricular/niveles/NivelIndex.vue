<template>
    <loading-overlay :active="loading_nivel" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="card">
        <div class="card-header fw-bold">
            Crear Nivel
        </div>
        <div class="card-body">
            <form @submit.prevent="crear">
                <div class="mb-3">
                    <label for="nombreNivel" class="form-label fw-bold">Nombre</label>
                    <input type="text" class="form-control" id="nombreNivel" v-model="nombreNivel" required>
                </div>
                <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_nivel">Guardar</button>
            </form>
        </div>
    </div>
    <div class="mt-4">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Tipos de Enseñanzas</th>
                    <th>Asignaturas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(nivel, index) in ListaNiveles" :key="nivel.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ nivel.nombre }}</td>
                    <td>
                        <span class="badge bg-secondary me-1" v-for="(tipo, idx) in nivel.tipos_ensenanza" :key="tipo.id">
                            {{ tipo.nombre }}<span v-if="idx < nivel.tipos_ensenanza.length - 1"></span>
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-secondary me-1"  v-for="(asignatura, idx) in nivel.asignaturas" :key="asignatura.id">
                            {{ asignatura.nombre }}<span v-if="idx < nivel.asignaturas.length - 1"></span>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning me-2" @click="openEditModal(nivel)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" @click="eliminarNivel(nivel)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <tr v-if="!(ListaNiveles.length)">
                    <td colspan="3" class="text-center">No hay niveles</td>
                </tr>
            </tbody>
        </table>

        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />
    </div>

    <EditarNivel ref="editarNivelModal" :nivel="selectedNivel"/>
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import PaginacionComponent from '../../tools/PaginationComponent.vue'
import EditarNivel from './EditarNivel.vue'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading,
        PaginacionComponent,
        EditarNivel
    },
    emits: ['nivel-creado'],
    data() {
        return {
            nombreNivel: '',
            paginaActual: 1,
            filasPorPagina: 5,
            selectedNivel: null,
        }
    },
    computed: {
        loading_nivel() {
            return store.getters['loading_nivel']
        },
        result_nivel() {
            return store.getters['result_nivel']
        },
        error_nivel() {
            return store.getters['error_nivel']
        },
        totalPaginas() {
            return Math.ceil(store.getters['niveles'].length / this.filasPorPagina);
        },
        ListaNiveles() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['niveles'].slice(start, end);
        },
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openEditModal(nivel) {
            if (nivel) {
                this.selectedNivel = { ...nivel };
                this.$refs.editarNivelModal.open();
            }
        },
        async crear() {
            await store.dispatch('crearNivel', { nombre: this.nombreNivel })

            if (store.getters['result_nivel'] && store.getters['result_nivel'].status === true) {
                this.$noty({ text: 'Nivel creado correctamente', type: 'success' });
                this.nombreNivel = '';
            }

            if (store.getters['error_nivel']) {
                this.$noty({ text: store.getters['error_nivel'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async eliminarNivel(nivel) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar este nivel?',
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

            await store.dispatch('eliminarNivel', nivel.id);

            if (store.getters['result_nivel'] && store.getters['result_nivel'].status === true) {
                this.$noty({ text: 'Nivel eliminado correctamente', type: 'success' });
            }

            if (store.getters['error_nivel']) {
                this.$noty({ text: store.getters['error_nivel'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        },
        async obtenerNiveles() {
            await store.dispatch('obtenerNiveles')
        },
    },
    mounted() {
        this.obtenerNiveles();
    },
}
</script>

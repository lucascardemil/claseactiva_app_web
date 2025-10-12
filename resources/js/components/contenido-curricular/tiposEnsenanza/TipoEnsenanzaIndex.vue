<template>
    <loading-overlay :active="loading_tipoEnsenanza" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="card">
        <div class="card-header fw-bold">
            Crear Tipo de Enseñanza
        </div>
        <div class="card-body">
            <form @submit.prevent="crear">
                <div class="mb-3">
                    <label for="nombreTipo" class="form-label fw-bold">Nombre</label>
                    <input type="text" class="form-control" id="nombreTipo" v-model="nombreTipo" required>
                </div>
                <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_tipoEnsenanza">Guardar</button>
            </form>
        </div>
    </div>
    <div class="mt-4">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(tipo, index) in ListaTiposEnsenanza" :key="tipo.id">
                    <td>{{ index + 1 }}</td>
                    <td>{{ tipo.nombre }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning me-2" @click="openEditModal(tipo)">
                            Editar
                        </button>
                        <button class="btn btn-sm btn-danger" @click="eliminarTipoEnsenanza(tipo)">
                            Eliminar
                        </button>
                    </td>
                </tr>
                <tr v-if="!(ListaTiposEnsenanza.length)">
                    <td colspan="2" class="text-center">No hay tipos de enseñanza</td>
                </tr>
            </tbody>
        </table>

        <PaginacionComponent :paginaActual="paginaActual" :totalPaginas="totalPaginas" @cambiar-pagina="cambiarPagina"
            @cambiar-pagina-actual="cambiarPaginaActual" />
    </div>

    <EditarTipoEnsenanza ref="editarTipoEnsenanzaModal" :tipoEnsenanza="selectedTipoEnsenanza"/>
</template>

<script>
import Loading from 'vue-loading-overlay'
import Noty from 'noty'

import PaginacionComponent from '../../tools/PaginationComponent.vue'
import EditarTipoEnsenanza from './EditarTipoEnsenanza.vue'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading,
        PaginacionComponent,
        EditarTipoEnsenanza
    },
    emits: ['tipo-creado'],
    data() {
        return {
            nombreTipo: '',
            paginaActual: 1,
            filasPorPagina: 5,
            selectedTipoEnsenanza: null,
        }
    },
    computed: {
        loading_tipoEnsenanza() {
            return store.getters['loading_tipoEnsenanza']
        },
        result_tipoEnsenanza() {
            return store.getters['result_tipoEnsenanza']
        },
        error_tipoEnsenanza() {
            return store.getters['error_tipoEnsenanza']
        },


        totalPaginas() {
            return Math.ceil(store.getters['tiposEnsenanza'].length / this.filasPorPagina);
        },
        ListaTiposEnsenanza() {
            const start = (this.paginaActual - 1) * this.filasPorPagina;
            const end = start + this.filasPorPagina;
            return store.getters['tiposEnsenanza'].slice(start, end);
        },
    },
    methods: {
        cambiarPaginaActual(newPage) {
            this.paginaActual = newPage;
        },
        cambiarPagina(newPage) {
            this.paginaActual = newPage;
        },
        openEditModal(tipoEnsenanza) {
            if (tipoEnsenanza) {
                this.selectedTipoEnsenanza = { ...tipoEnsenanza };
                this.$refs.editarTipoEnsenanzaModal.open();
            }
        },
        async crear() {
            await store.dispatch('crearTipoEnsenanza', { nombre: this.nombreTipo })

            if (store.getters['result_tipoEnsenanza'] && store.getters['result_tipoEnsenanza'].status === true) {
                this.$noty({ text: 'Tipo de Enseñanza creado correctamente', type: 'success' });
                this.nombreTipo = '';
            }

            if (store.getters['error_tipoEnsenanza']) {
                this.$noty({ text: store.getters['error_tipoEnsenanza'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
        async eliminarTipoEnsenanza(tipo) {
            const confirmed = await new Promise((resolve) => {
                const noty = new Noty({
                    text: '¿Estás seguro de eliminar este tipo de enseñanza?',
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

            await store.dispatch('eliminarTipoEnsenanza', tipo.id);

            if (store.getters['result_tipoEnsenanza'] && store.getters['result_tipoEnsenanza'].status === true) {
                this.$noty({ text: 'Tipo de Enseñanza eliminado correctamente', type: 'success' });
            }

            if (store.getters['error_tipoEnsenanza']) {
                this.$noty({ text: store.getters['error_tipoEnsenanza'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        },
        async obtenerTiposEnsenanza() {
            await store.dispatch('obtenerTiposEnsenanza')
        },
    },
    mounted() {
        this.obtenerTiposEnsenanza();
    },
}
</script>

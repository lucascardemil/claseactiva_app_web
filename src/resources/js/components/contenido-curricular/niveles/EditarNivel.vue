<template>
    <loading-overlay :active="loading_nivel" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarNivelModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Nivel</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editar">
                        <div class="mb-3">
                            <label for="nombreEditarNivel" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombreEditarNivel" v-model="nuevoNivel"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Relacionar con Tipos de Enseñanza</label>
                            <div v-for="tipo in $store.getters['tiposEnsenanza']" :key="tipo.id" class="form-check">
                                <input class="form-check-input" type="checkbox" :value="tipo.id"
                                    v-model="nuevoNivelTipos" :id="'tipoEnsenanza_' + tipo.id">
                                <label class="form-check-label" :for="'tipoEnsenanza_' + tipo.id">{{ tipo.nombre
                                }}</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Relacionar con Asignaturas</label>
                            <div v-for="asignatura in $store.getters['asignaturas']" :key="asignatura.id"
                                class="form-check">
                                <input class="form-check-input" type="checkbox" :value="asignatura.id"
                                    v-model="nuevoNivelAsignaturas" :id="'asignatura_' + asignatura.id">
                                <label class="form-check-label" :for="'asignatura_' + asignatura.id">{{
                                    asignatura.nombre }}</label>
                            </div>
                        </div>



                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_nivel">Editar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Modal } from 'bootstrap';
import Loading from 'vue-loading-overlay'

import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading
    },
    props: {
        nivel: Object
    },
    emits: ['nivel-editado'],
    data() {
        return {
            nuevoNivel: '',
            nuevoNivelTipos: [],
            nuevoNivelAsignaturas: []
        }
    },
    watch: {
        nivel: {
            immediate: true,
            handler(nivel) {
                if (nivel) {
                    this.nuevoNivel = nivel.nombre;
                    this.nuevoNivelTipos = nivel.tipos_ensenanza ? nivel.tipos_ensenanza.map(t => t.id) : [];
                    this.nuevoNivelAsignaturas = nivel.asignaturas ? nivel.asignaturas.map(a => a.id) : [];
                }
            }
        },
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
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarNivelModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarNivelModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async editar() {
            // IDs originales
            const originalesTipos = this.nivel.tipo_ensenanza ? this.nivel.tipo_ensenanza.map(t => t.id) : [];
            const originalesAsignaturas = this.nivel.asignatura ? this.nivel.asignatura.map(a => a.id) : [];

            // Construir tiposEnsenanza con check
            const tiposEnsenanza = [
                // Seleccionados (check: true)
                ...this.nuevoNivelTipos.map(id => ({ id, check: true })),
                // Deseleccionados (check: false)
                ...originalesTipos
                    .filter(id => !this.nuevoNivelTipos.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            // Construir asignaturas con check
            const asignaturas = [
                ...this.nuevoNivelAsignaturas.map(id => ({ id, check: true })),
                ...originalesAsignaturas
                    .filter(id => !this.nuevoNivelAsignaturas.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            await store.dispatch('editarNivel', {
                nivelId: this.nivel.id,
                nivel: {
                    nombre: this.nuevoNivel,
                    tiposEnsenanza,
                    asignaturas
                }
            });

            if (store.getters['result_nivel'] && store.getters['result_nivel'].status === true) {
                this.close();
                this.$noty({ text: 'Nivel editado correctamente', type: 'success' });
            }

            if (store.getters['error_nivel']) {
                this.$noty({ text: store.getters['error_niveles'], type: 'error' });
            }
            await store.dispatch('resetEstados')
        },

        async obtenerTiposEnsenanza() {
            await store.dispatch('obtenerTiposEnsenanza')
        },

        async obtenerAsignaturas() {
            await store.dispatch('obtenerAsignaturas')
        },
    },
    mounted() {
        this.obtenerTiposEnsenanza();
        this.obtenerAsignaturas();
    }
}
</script>

<template>
    <loading-overlay :active="loading_asignaturas" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarAsignaturaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Asignatura</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editar">
                        <div class="mb-3">
                            <label for="nombreEditarAsignatura" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombreEditarAsignatura"
                                v-model="nuevaAsignatura" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Relacionar con Niveles</label>
                            <div v-for="nivel in $store.getters['niveles']" :key="nivel.id"
                                class="form-check">
                                <input class="form-check-input" type="checkbox" :value="nivel.id"
                                    v-model="nuevaAsignaturaNiveles" :id="'nivel_' + nivel.id">
                                <label class="form-check-label" :for="'nivel_' + nivel.id">{{
                                    nivel.nombre }}</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Relacionar con Ejes</label>
                            <div v-for="eje in $store.getters['ejes']" :key="eje.id"
                                class="form-check">
                                <input class="form-check-input" type="checkbox" :value="eje.id"
                                    v-model="nuevaAsignaturaEjes" :id="'eje_' + eje.id">
                                <label class="form-check-label" :for="'eje_' + eje.id">{{
                                    eje.nombre }}</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_asignaturas">Editar</button>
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
        asignatura: Object
    },
    emits: ['nivel-editada'],
    data() {
        return {
            nuevaAsignatura: '',
            nuevaAsignaturaNiveles: [],
            nuevaAsignaturaEjes: []
        }
    },
    watch: {
        asignatura: {
            immediate: true,
            handler(asignatura) {
                if (asignatura) {
                    this.nuevaAsignatura = asignatura.nombre;
                    this.nuevaAsignaturaNiveles = asignatura.niveles ? asignatura.niveles.map(a => a.id) : [];
                    this.nuevaAsignaturaEjes = asignatura.ejes ? asignatura.ejes.map(a => a.id) : [];
                }
            }
        }
    },
    computed: {
        loading_asignaturas() {
            return store.getters['loading_asignaturas']
        },
        result_asignaturas() {
            return store.getters['result_asignaturas']
        },
        error_asignaturas() {
            return store.getters['error_asignaturas']
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarAsignaturaModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarAsignaturaModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async editar() {
            const originalesNiveles = this.asignatura.niveles ? this.asignatura.niveles.map(a => a.id) : [];
            const originalesEjes = this.asignatura.ejes ? this.asignatura.ejes.map(a => a.id) : [];

            // Construir asignaturas con check
            const niveles = [
                ...this.nuevaAsignaturaNiveles.map(id => ({ id, check: true })),
                ...originalesNiveles
                    .filter(id => !this.nuevaAsignaturaNiveles.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            const ejes = [
                ...this.nuevaAsignaturaEjes.map(id => ({ id, check: true })),
                ...originalesEjes
                    .filter(id => !this.nuevaAsignaturaEjes.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            await store.dispatch('editarAsignatura', {
                asignaturaId: this.asignatura.id,
                asignatura: {
                    nombre: this.nuevaAsignatura,
                    ejes,
                    niveles
                }
            });

            if (store.getters['result_asignatura'] && store.getters['result_asignatura'].status === true) {
                this.close();
                this.$noty({ text: 'Asignatura editada correctamente', type: 'success' });
            }

            if (store.getters['error_asignatura']) {
                this.$noty({ text: store.getters['error_asignaturas'], type: 'error' });
            }
            await store.dispatch('resetEstados')
        },
    }
}
</script>

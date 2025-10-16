<template>
    <loading-overlay :active="loading_unidad" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarUnidadModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Unidad</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editar">
                        <div class="mb-3">
                            <label for="nombreEditarUnidad" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombreEditarUnidad" v-model="nuevaNombre"
                                required>
                        </div>

                        <div class="mb-3 objetivos-aprendizaje">
                            <label class="form-label fw-bold">Relacionar con Objetivos de Aprendizaje</label>
                            <div v-for="objetivo in $store.getters['objetivos']" :key="objetivo.id"
                                class="form-check">
                                <input class="form-check-input" type="checkbox" :value="objetivo.id"
                                    v-model="nuevoUnidadObjetivos" :id="'objetivo_' + objetivo.id">
                                <label class="form-check-label" :for="'objetivo_' + objetivo.id">{{
                                    objetivo.descripcion }}</label>
                            </div>
                        </div>


                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_unidad">
                            Guardar cambios
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Modal } from 'bootstrap'
import Loading from 'vue-loading-overlay'
import store from '@/store'

export default {
    components: {
        'loading-overlay': Loading
    },
    props: {
        unidad: Object
    },
    emits: ['unidad-editada'],
    data() {
        return {
            nuevaNombre: '',
            nuevoUnidadObjetivos: []
        }
    },
    watch: {
        unidad: {
            immediate: true,
            handler(unidad) {
                if (unidad) {
                    this.nuevaNombre = unidad.nombre || ''
                    this.nuevoUnidadObjetivos = unidad.objetivos_aprendizaje ? unidad.objetivos_aprendizaje.map(o => o.id) : [];
                }
            }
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
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarUnidadModal')
            const modal = new Modal(modalElement)
            modal.show()
        },
        close() {
            const modalElement = document.getElementById('editarUnidadModal')
            const modal = Modal.getInstance(modalElement)
            if (modal) modal.hide()
        },
        async editar() {
            const originalesUnidades = this.unidad.objetivos ? this.unidad.objetivos.map(o => o.id) : [];

            const objetivos = [
                ...this.nuevoUnidadObjetivos.map(id => ({ id, check: true })),
                ...originalesUnidades
                    .filter(id => !this.nuevoUnidadObjetivos.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            await store.dispatch('editarUnidad', {
                unidadId: this.unidad.id,
                unidad: {
                    nombre: this.nuevaNombre,
                    objetivos
                }
            })

            if (store.getters['result_unidad']?.status === true) {
                this.close()
                this.$noty({ text: 'Unidad editada correctamente', type: 'success' })
            }

            if (store.getters['error_unidad']) {
                this.$noty({ text: store.getters['error_unidad'], type: 'error' })
            }

            await store.dispatch('resetEstados')
        }
    }
}
</script>

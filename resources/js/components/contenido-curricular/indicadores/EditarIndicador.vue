<template>
    <loading-overlay :active="loading_indicador" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarIndicadorModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Indicador</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editar">
                        <div class="mb-3">
                            <label for="descripcionEditarIndicador" class="form-label fw-bold">Descripción</label>
                            <textarea
                                class="form-control"
                                id="descripcionEditarIndicador"
                                v-model="nuevaDescripcion"
                            ></textarea>
                        </div>
                        
                        <div class="mb-3 objetivos-aprendizaje">
                            <label class="form-label fw-bold">Relacionar con Objetivos de Aprendizaje</label>
                            <div v-for="objetivo in $store.getters['objetivos']" :key="objetivo.id"
                                class="form-check">
                                <input class="form-check-input" type="checkbox" :value="objetivo.id"
                                    v-model="nuevoIndicadorObjetivos" :id="'objetivo_' + objetivo.id">
                                <label class="form-check-label" :for="'objetivo_' + objetivo.id">{{
                                    objetivo.descripcion }}</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_indicador">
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
        indicador: Object
    },
    emits: ['indicador-editado'],
    data() {
        return {
            nuevaDescripcion: '',
            nuevoIndicadorObjetivos: []
        }
    },
    watch: {
        indicador: {
            immediate: true,
            handler(indicador) {
                if (indicador) {
                    this.nuevaDescripcion = indicador.descripcion || ''
                    this.nuevoIndicadorObjetivos = indicador.objetivos_aprendizaje ? indicador.objetivos_aprendizaje.map(o => o.id) : [];
                }
            }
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
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarIndicadorModal')
            const modal = new Modal(modalElement)
            modal.show()
        },
        close() {
            const modalElement = document.getElementById('editarIndicadorModal')
            const modal = Modal.getInstance(modalElement)
            if (modal) modal.hide()
        },
        async editar() {

            const originalesObjetivos = this.indicador.objetivos ? this.indicador.objetivos.map(o => o.id) : [];

            const objetivos = [
                ...this.nuevoIndicadorObjetivos.map(id => ({ id, check: true })),
                ...originalesObjetivos
                    .filter(id => !this.nuevoIndicadorObjetivos.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            await store.dispatch('editarIndicador', {
                indicadorId: this.indicador.id,
                indicador: {
                    descripcion: this.nuevaDescripcion,
                    objetivos
                }
            });

            if (store.getters['result_indicador']?.status === true) {
                this.close()
                this.$noty({ text: 'Indicador editado correctamente', type: 'success' })
            }

            if (store.getters['error_indicador']) {
                this.$noty({ text: store.getters['error_indicador'], type: 'error' })
            }

            await store.dispatch('resetEstados')
        }
    }
}
</script>

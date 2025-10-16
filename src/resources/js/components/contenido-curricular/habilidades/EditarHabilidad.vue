<template>
    <loading-overlay :active="loading_habilidad" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarHabilidadModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Habilidad</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editar">
                        <div class="mb-3">
                            <label for="descripcionEditarHabilidad" class="form-label fw-bold">Descripcion</label>
                            <input type="text" class="form-control" id="descripcionEditarHabilidad"
                                v-model="editarDescripcionHabilidad" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Relacionar con Tipo de Habilidad</label>
                            <div v-for="tipo_habilidad in $store.getters['tipos_habilidad']" :key="tipo_habilidad.id"
                                class="form-check">
                                <input class="form-check-input" type="checkbox" :value="tipo_habilidad.id"
                                    v-model="editarTiposHabilidad" :id="'tipo_habilidad_' + tipo_habilidad.id">
                                <label class="form-check-label" :for="'tipo_habilidad_' + tipo_habilidad.id">{{
                                    tipo_habilidad.nombre }}</label>
                            </div>
                        </div>

                        <div class="mb-3 objetivos-aprendizaje">
                            <label class="form-label fw-bold">Relacionar con Objetivos de Aprendizaje</label>
                            <div v-for="objetivo in $store.getters['objetivos']" :key="objetivo.id" class="form-check">
                                <input class="form-check-input" type="checkbox" :value="objetivo.id"
                                    v-model="editarHabilidadObjetivos" :id="'objetivo_' + objetivo.id">
                                <label class="form-check-label" :for="'objetivo_' + objetivo.id">{{
                                    objetivo.descripcion }}</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold"
                            :disabled="loading_habilidad">Editar</button>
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
        habilidad: Object
    },
    emits: ['habilidad-editada'],
    data() {
        return {
            editarDescripcionHabilidad: '',
            editarTiposHabilidad: [],
            editarHabilidadObjetivos: []
        }
    },
    watch: {
        habilidad: {
            immediate: true,
            handler(habilidad) {
                if (habilidad) {
                    this.editarDescripcionHabilidad = habilidad.descripcion;
                    this.editarTiposHabilidad = habilidad.tipos_habilidades ? habilidad.tipos_habilidades.map(a => a.id) : [];
                    this.editarHabilidadObjetivos = habilidad.objetivos_aprendizaje ? habilidad.objetivos_aprendizaje.map(a => a.id) : [];
                }
            }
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
        open() {
            const modalElement = document.getElementById('editarHabilidadModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarHabilidadModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async editar() {
            const originalesTiposHabilidades = this.habilidad.tipos_habilidades ? this.habilidad.tipos_habilidades.map(a => a.id) : [];
            const originalesObjetivos = this.habilidad.objetivos_aprendizaje ? this.habilidad.objetivos_aprendizaje.map(a => a.id) : [];

            // Construir niveles con check
            const tipos_habilidades = [
                ...this.editarTiposHabilidad.map(id => ({ id, check: true })),
                ...originalesTiposHabilidades
                    .filter(id => !this.editarTiposHabilidad.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            // Construir ejes con check
            const objetivos = [
                ...this.editarHabilidadObjetivos.map(id => ({ id, check: true })),
                ...originalesObjetivos
                    .filter(id => !this.editarHabilidadObjetivos.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            await store.dispatch('editarHabilidad', {
                habilidadId: this.habilidad.id,
                habilidad: {
                    descripcion: this.editarDescripcionHabilidad,
                    tipos_habilidades,
                    objetivos
                }
            });

            if (store.getters['result_habilidad'] && store.getters['result_habilidad'].status === true) {
                this.close();
                this.$noty({ text: 'Habilidad editada correctamente', type: 'success' });
                this.$emit('habilidad-editada');
            }

            if (store.getters['error_habilidad']) {
                this.$noty({ text: store.getters['error_habilidad'], type: 'error' });
            }
            await store.dispatch('resetEstados')
        },
    }
}
</script>
<style>
.objetivos-aprendizaje{
    overflow-y: scroll;
    max-height: 300px;
}
</style>

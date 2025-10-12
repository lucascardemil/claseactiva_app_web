<template>
    <loading-overlay :active="loading_objetivo" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarObjetivoModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Objetivo de Aprendizaje</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editar">
                        <div class="mb-3">
                            <label for="descripcionEditarOA" class="form-label fw-bold">Descripción</label>
                            <textarea class="form-control" id="descripcionEditarOA"
                                      v-model="nuevoOA" rows="5" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="ejesEditarOA" class="form-label fw-bold">Relacionar con Ejes</label>
                            <div v-for="eje in $store.getters['ejes']" :key="eje.id" class="form-check">
                                <input class="form-check-input" type="checkbox" :value="eje.id"
                                       v-model="nuevoOAEjes" :id="'eje_' + eje.id">
                                <label class="form-check-label" :for="'eje_' + eje.id">
                                    {{ eje.nombre }}
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="indicadorEditarOA" class="form-label fw-bold">Relacionar con Indicadores</label>
                            <div v-for="indicador in $store.getters['indicadores']" :key="indicador.id" class="form-check">
                                <input class="form-check-input" type="checkbox" :value="indicador.id"
                                       v-model="nuevoOAIndicadores" :id="'indicador_' + indicador.id">
                                <label class="form-check-label" :for="'indicador_' + indicador.id">
                                    {{ indicador.descripcion }}
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="habilidadEditarOA" class="form-label fw-bold">Relacionar con Habilidades</label>
                            <div v-for="habilidad in $store.getters['habilidades']" :key="habilidad.id" class="form-check">
                                <input class="form-check-input" type="checkbox" :value="habilidad.id"
                                       v-model="nuevoOAHabilidades" :id="'habilidad_' + habilidad.id">
                                <label class="form-check-label" :for="'habilidad_' + habilidad.id">
                                    {{ habilidad.descripcion }}
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="unidadEditarOA" class="form-label fw-bold">Relacionar con Unidades</label>
                            <div v-for="unidad in $store.getters['unidades']" :key="unidad.id" class="form-check">
                                <input class="form-check-input" type="checkbox" :value="unidad.id"
                                       v-model="nuevoOAUnidades" :id="'unidad_' + unidad.id">
                                <label class="form-check-label" :for="'unidad_' + unidad.id">
                                    {{ unidad.nombre }}
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_objetivo">
                            Editar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Modal } from 'bootstrap';
import Loading from 'vue-loading-overlay';
import store from '@/store';

export default {
    components: {
        'loading-overlay': Loading
    },
    props: {
        objetivo: Object
    },
    emits: ['oa-editado'],
    data() {
        return {
            nuevoOA: '',
            nuevoOAEjes: [],
            nuevoOAIndicadores: [], 
            nuevoOAHabilidades: [],
            nuevoOAUnidades: []
        }
    },
    watch: {
        objetivo: {
            immediate: true,
            handler(objetivo) {
                if (objetivo) {
                    this.nuevoOA = objetivo.descripcion;
                    this.nuevoOAEjes = objetivo.ejes ? objetivo.ejes.map(e => e.id) : [];
                    this.nuevoOAIndicadores = objetivo.indicadores ? objetivo.indicadores.map(i => i.id) : [];
                    this.nuevoOAHabilidades = objetivo.habilidades ? objetivo.habilidades.map(h => h.id) : [];
                    this.nuevoOAUnidades = objetivo.unidades ? objetivo.unidades.map(u => u.id) : [];
                }
            }
        }
    },
    computed: {
        loading_objetivo() {
            return store.getters['loading_objetivo'];
        },
        result_objetivo() {
            return store.getters['result_objetivo'];
        },
        error_objetivo() {
            return store.getters['error_objetivo'];
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarObjetivoModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarObjetivoModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async editar() {
            const originalesObjetivos = this.objetivo.ejes ? this.objetivo.ejes.map(o => o.id) : [];
            const originalesIndicadores = this.objetivo.indicadores ? this.objetivo.indicadores.map(i => i.id) : [];
            const originalesHabilidades = this.objetivo.habilidades ? this.objetivo.habilidades.map(h => h.id) : [];
            const originalesUnidades = this.objetivo.unidades ? this.objetivo.unidades.map(u => u.id) : [];

            const objetivos = [
                ...this.nuevoOAEjes.map(id => ({ id, check: true })),
                ...originalesObjetivos
                    .filter(id => !this.nuevoOAEjes.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            const indicadores = [
                ...this.nuevoOAIndicadores.map(id => ({ id, check: true })),
                ...originalesIndicadores
                    .filter(id => !this.nuevoOAIndicadores.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            const habilidades = [
                ...this.nuevoOAHabilidades.map(id => ({ id, check: true })),
                ...originalesHabilidades
                    .filter(id => !this.nuevoOAHabilidades.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            const unidades = [
                ...this.nuevoOAUnidades.map(id => ({ id, check: true })),
                ...originalesUnidades
                    .filter(id => !this.nuevoOAUnidades.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            await store.dispatch('editarObjetivo', {
                objetivoId: this.objetivo.id,
                objetivo: {
                    descripcion: this.nuevoOA,
                    objetivos,
                    indicadores,
                    habilidades,
                    unidades
                }
            });

            if (store.getters['result_objetivo'] && store.getters['result_objetivo'].status === true) {
                this.close();
                this.$noty({ text: 'Objetivo de Aprendizaje editado correctamente', type: 'success' });
                this.$emit('oa-editado');
            }

            if (store.getters['error_objetivo']) {
                this.$noty({ text: store.getters['error_objetivo'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        }
    }
}
</script>

<template>
    <loading-overlay :active="loading_eje" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarEjeModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Eje</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editar">
                        <div class="mb-3">
                            <label for="nombreEditarEje" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombreEditarEje" v-model="nuevoEje"
                                required>
                        </div>

                        <div class="mb-3 objetivos-aprendizaje">
                            <label class="form-label fw-bold">Relacionar con Objetivos de Aprendizaje</label>
                            <div v-for="objetivo in $store.getters['objetivos']" :key="objetivo.id"
                                class="form-check">
                                <input class="form-check-input" type="checkbox" :value="objetivo.id"
                                    v-model="nuevoEjeObjetivos" :id="'objetivo_' + objetivo.id">
                                <label class="form-check-label" :for="'objetivo_' + objetivo.id">{{
                                    objetivo.descripcion }}</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_eje">Editar</button>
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
        eje: Object
    },
    emits: ['eje-editado'],
    data() {
        return {
            nuevoEje: '',
            nuevoEjeObjetivos: []
        }
    },
    watch: {
        eje: {
            immediate: true,
            handler(eje) {
                if (eje) {
                    this.nuevoEje = eje.nombre;
                    this.nuevoEjeObjetivos = eje.objetivos_aprendizaje ? eje.objetivos_aprendizaje.map(o => o.id) : [];
                }
            }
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
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarEjeModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarEjeModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async editar() {
            const originalesObjetivos = this.eje.objetivos ? this.eje.objetivos.map(o => o.id) : [];

            const objetivos = [
                ...this.nuevoEjeObjetivos.map(id => ({ id, check: true })),
                ...originalesObjetivos
                    .filter(id => !this.nuevoEjeObjetivos.includes(id))
                    .map(id => ({ id, check: false }))
            ];

            await store.dispatch('editarEje', {
                ejeId: this.eje.id,
                eje: {
                    nombre: this.nuevoEje,
                    objetivos
                }
            });

            if (store.getters['result_eje'] && store.getters['result_eje'].status === true) {
                this.close();
                this.$noty({ text: 'Eje editado correctamente', type: 'success' });
            }

            if (store.getters['error_eje']) {
                this.$noty({ text: store.getters['error_eje'], type: 'error' });
            }

            await store.dispatch('resetEstados');
        },

        async obtenerObjetivos() {
            await store.dispatch('obtenerObjetivos');
        }
    },
    mounted() {
        this.obtenerObjetivos();
    }
}
</script>
<style>
.objetivos-aprendizaje{
    overflow-y: scroll;
    max-height: 300px;
}
</style>

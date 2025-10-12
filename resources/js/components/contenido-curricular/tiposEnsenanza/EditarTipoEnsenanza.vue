<template>
    <loading-overlay :active="loading_tipos" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarTipoEnsenanzaModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Tipo de Enseñanza</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editar">
                        <div class="mb-3">
                            <label for="nombreEditarTipoEnsenanza" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombreEditarTipoEnsenanza"
                                v-model="nuevoTipoEnsenanza" required>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_tipos">Editar</button>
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
        tipoEnsenanza: Object
    },
    emits: ['tipo-ensenanza-editado'],
    data() {
        return {
            nuevoTipoEnsenanza: '',
        }
    },
    watch: {
        tipoEnsenanza: {
            immediate: true,
            handler(tipoEnsenanza) {
                if (tipoEnsenanza) {
                    this.nuevoTipoEnsenanza = tipoEnsenanza.nombre;
                }
            }
        }
    },
    computed: {
        loading_tipos() {
            return store.getters['loading_tipos']
        },
        result_tipos() {
            return store.getters['result_tipos']
        },
        error_tipos() {
            return store.getters['error_tipos']
        }
    },
    methods: {
        open() {
            const modalElement = document.getElementById('editarTipoEnsenanzaModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarTipoEnsenanzaModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async editar() {
            await store.dispatch('editarTipoEnsenanza', { tipoEnsenanzaId: this.tipoEnsenanza.id, tipoEnsenanza: { nombre: this.nuevoTipoEnsenanza } });

            if (store.getters['result_tipoEnsenanza'] && store.getters['result_tipoEnsenanza'].status === true) {
                this.close();
                this.$noty({ text: 'Tipo de enseñanza editado correctamente', type: 'success' });
            }

            if (store.getters['error_tipoEnsenanza']) {
                this.$noty({ text: store.getters['error_tipos'], type: 'error' });
            }
            await store.dispatch('resetEstados')

        },
    }
}

</script>
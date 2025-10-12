<template>
    <loading-overlay :active="loading_roles" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="crearRolModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Crear Rol</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="crearRol">
                        <div class="mb-3">
                            <label for="nombreRol" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombreRol" v-model="nuevoRol"
                                required>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_roles">Guardar</button>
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
    emits: ['rol-creado'],
    data() {
        return {
            nuevoRol: '',
        }
    },
    computed: {
        loading_roles() {
            return store.getters['loading_roles']
        },
        result_roles() {
            return store.getters['result_roles']
        },
        error_roles() {
            return store.getters['error_roles']
        }
    },
    methods: {
        open() {
            this.nuevoRol = ''; // Reset the input field
            const modalElement = document.getElementById('crearRolModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('crearRolModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async crearRol() {
            await store.dispatch('crearRol', { name: this.nuevoRol })
            
            if (store.getters['result_roles'] && store.getters['result_roles'].status === true) {
                this.close();
                this.$noty({ text: 'Rol creado correctamente', type: 'success' });
                this.nuevoRol = '';
            }

            if(store.getters['error_roles']) {
                this.$noty({ text: store.getters['error_roles'], type: 'error' });
            }

            await store.dispatch('resetEstados')
        },
    }
}
</script>

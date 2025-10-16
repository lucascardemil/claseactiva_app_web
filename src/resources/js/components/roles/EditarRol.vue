<template>
    <loading-overlay :active="loading_roles" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="editarRolModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Editar Rol</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="editarRol">
                        <div class="mb-3">
                            <label for="nombreEditarRol" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="nombreEditarRol" v-model="nuevoRol" required>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold" :disabled="loading_roles">Editar</button>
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
        rol: Object
    },
    emits: ['rol-editado'],
    data() {
        return {
            nuevoRol: '',
        }
    },
    watch: {
        rol: {
            immediate: true,
            handler(rol) {
                if (rol) {
                    this.nuevoRol = rol.name;
                }
            }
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
            const modalElement = document.getElementById('editarRolModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('editarRolModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        async editarRol() {
            await store.dispatch('editarRol', { rolId: this.rol.id, rol: { name: this.nuevoRol } });

            if (store.getters['result_roles'] && store.getters['result_roles'].status === true) {
                this.close();
                this.$noty({ text: 'Rol editado correctamente', type: 'success' });
            }

            if (store.getters['error_roles']) {
                this.$noty({ text: store.getters['error_roles'], type: 'error' });
            }

            await store.dispatch('resetEstados')

        },
    }
}

</script>
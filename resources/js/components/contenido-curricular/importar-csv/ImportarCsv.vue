<template>
    <loading-overlay :active="loading_importarCsv" :is-full-page="false" />
    <!-- Modal Bootstrap -->
    <div class="modal fade" id="importarCsvModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Importar datos desde un archivo CSV</h5>
                    <button type="button" class="btn-close" @click="close()"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="subirArchivo">
                        <div class="mb-3">
                            <label for="tablaSelect" class="form-label fw-bold">Selecciona la tabla</label>
                            <select id="tablaSelect" class="form-select" v-model="tablaSeleccionada" required>
                                <option value="" disabled>Selecciona una tabla</option>
                                <option v-for="tabla in tablas" :key="tabla" :value="tabla.id">{{ tabla.nombre }}</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="archivoCsv" class="form-label fw-bold">Archivo CSV</label>
                            <input type="file" class="form-control" id="archivoCsv" accept=".csv" @change="onFileChange"
                                required>
                        </div>
                        <button type="submit" class="btn btn-primary fw-bold"
                            :disabled="loading_importarCsv">Importar</button>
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
    data() {
        return {
            archivoCsv: null,
            tablaSeleccionada: '',
            tablas: [
                { nombre: 'Asignaturas', id: 'asignaturas' },
                { nombre: 'Asignaturas con Ejes', id: 'asignatura_eje' },
                { nombre: 'Ejes', id: 'ejes' },
                { nombre: 'Eje - Objetivos de Aprendizaje', id: 'eje_objetivo_aprendizaje' },
                { nombre: 'Habilidades', id: 'habilidades' },
                { nombre: 'Habilidad - Objetivos de Aprendizaje', id: 'habilidad_objetivo_aprendizaje' },
                { nombre: 'Habilidad - Tipo de Habilidad', id: 'habilidad_tipo_habilidad' },
                { nombre: 'Indicadores', id: 'indicadores' },
                { nombre: 'Indicador - Objetivos de Aprendizaje', id: 'indicador_objetivo_aprendizaje' },
                { nombre: 'Niveles', id: 'niveles' },
                { nombre: 'Nivel - Asignaturas', id: 'nivel_asignatura' },
                { nombre: 'Nivel - Tipos', id: 'nivel_tipo' },
                { nombre: 'Objetivos de Aprendizaje', id: 'objetivos_aprendizaje' },
                { nombre: 'Tipos de Enseñanza', id: 'tipos_ensenanza' },
                { nombre: 'Tipos de Habilidad', id: 'tipos_habilidad' },
                { nombre: 'Unidades', id: 'unidades' },
                { nombre: 'Unidad - Objetivos de Aprendizaje', id: 'unidad_objetivo_aprendizaje' }
            ]
        }
    },
    computed: {
        loading_importarCsv() {
            return store.getters['loading_importarCsv']
        },
        result_importarCsv() {
            return store.getters['result_importarCsv']
        },
        error_importarCsv() {
            return store.getters['error_importarCsv']
        },
    },
    methods: {
        open() {
            const modalElement = document.getElementById('importarCsvModal');
            const modal = new Modal(modalElement);
            modal.show();
        },
        close() {
            const modalElement = document.getElementById('importarCsvModal');
            const modal = Modal.getInstance(modalElement);
            if (modal) modal.hide();
        },
        onFileChange(e) {
            this.archivoCsv = e.target.files[0];
        },
        async subirArchivo() {
            if (!this.archivoCsv || !this.tablaSeleccionada) return;
            const formData = new FormData();
            formData.append("file", this.archivoCsv);
            formData.append("table", this.tablaSeleccionada);

            this.loading_tipos = true;
            await store.dispatch('importarCsv', formData);

            if (store.getters['result_importarCsv'] && store.getters['result_importarCsv'].status === true) {
                await store.dispatch('obtenerTiposEnsenanza');
                await store.dispatch('obtenerAsignaturas');
                await store.dispatch('obtenerEjes');
                await store.dispatch('obtenerHabilidades');
                await store.dispatch('obtenerIndicadores');
                await store.dispatch('obtenerNiveles');
                await store.dispatch('obtenerObjetivos');
                await store.dispatch('obtenerTiposHabilidad');
                await store.dispatch('obtenerUnidades');

                this.$noty({ text: 'Archivo CSV importado correctamente', type: 'success' });
                this.archivoCsv = null;
                this.tablaSeleccionada = '';
                this.close();
            }

            if (store.getters['error_importarCsv']) {
                this.$noty({ text: store.getters['error_importarCsv'], type: 'error' });
            }

            await store.dispatch('resetEstados');
            this.loading_tipos = false;
        },
    }
}
</script>
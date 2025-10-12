<template>
    <div>
        <loading-overlay :active="loading_contenido_curricular" :is-full-page="false" />

        <div class="row justify-content-between mb-5 align-items-center">
            <div class="col-6">
                <h2 class="fw-bold mb-0">Gestión de Contenido Curricular</h2>
            </div>
            <div class="col-6 d-flex justify-content-end">
                <button class="btn fw-bold btn-success" @click="openImportarCsvModal()">
                    <i class="bi bi-filetype-csv"></i> Importar CSV
                </button>
            </div>
        </div>

        <div class="row my-4">
            <div class="col-12">
                <ul class="nav nav-tabs">
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-secondary" :class="{ active: activeTab === 'tab-tipos' }" href="#"
                            @click.prevent="setActiveTab('tab-tipos')">Tipos de Enseñanza</a>
                    </li>
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-secondary" :class="{ active: activeTab === 'tab-niveles' }" href="#"
                            @click.prevent="setActiveTab('tab-niveles')">Niveles</a>
                    </li>
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-secondary" :class="{ active: activeTab === 'tab-asignaturas' }" href="#"
                            @click.prevent="setActiveTab('tab-asignaturas')">Asignaturas</a>
                    </li>
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-secondary" :class="{ active: activeTab === 'tab-ejes' }" href="#"
                            @click.prevent="setActiveTab('tab-ejes')">Ejes</a>
                    </li>
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-secondary" :class="{ active: activeTab === 'tab-oas' }" href="#"
                            @click.prevent="setActiveTab('tab-oas')">Objetivos de Aprendizaje</a>
                    </li>
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-secondary" :class="{ active: activeTab === 'tab-indicadores' }" href="#"
                            @click.prevent="setActiveTab('tab-indicadores')">Indicadores</a>
                    </li>
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-secondary" :class="{ active: activeTab === 'tab-habilidades' }" href="#"
                            @click.prevent="setActiveTab('tab-habilidades')">Habilidades</a>
                    </li>
                    <li class="nav-item fw-bold">
                        <a class="nav-link text-secondary" :class="{ active: activeTab === 'tab-unidades' }" href="#"
                            @click.prevent="setActiveTab('tab-unidades')">Unidades</a>
                    </li>
                </ul>
            </div>
        </div>

        <TipoEnsenanza v-if="activeTab === 'tab-tipos'" />
        <Nivel v-if="activeTab === 'tab-niveles'" />
        <Asignatura v-if="activeTab === 'tab-asignaturas'" />
        <Eje v-if="activeTab === 'tab-ejes'" />
        <ObjetivoAprendizaje v-if="activeTab === 'tab-oas'" />
        <Indicador v-if="activeTab === 'tab-indicadores'" />
        <Habilidad v-if="activeTab === 'tab-habilidades'" />
        <Unidad v-if="activeTab === 'tab-unidades'" />


        <importarCsv ref="importarCsvModal" />

    </div>
</template>

<script>
import Loading from 'vue-loading-overlay'
import store from '@/store'

import TipoEnsenanza from './tiposEnsenanza/TipoEnsenanzaIndex.vue'
import Nivel from './niveles/NivelIndex.vue'
import Asignatura from './asignaturas/AsignaturaIndex.vue'
import Eje from './ejes/EjeIndex.vue'
import ObjetivoAprendizaje from './objetivosAprendizaje/ObjetivoAprendizajeIndex.vue'
import Indicador from './indicadores/IndicadorIndex.vue'
import Habilidad from './habilidades/HabilidadIndex.vue'
import Unidad from './unidades/UnidadIndex.vue'

import importarCsv from './importar-csv/ImportarCsv.vue'

export default {
    components: {
        'loading-overlay': Loading,
        TipoEnsenanza,
        Nivel,
        Asignatura,
        Eje,
        ObjetivoAprendizaje,
        Indicador,
        Habilidad,
        Unidad,
        importarCsv
    },
    data() {
        return {
            activeTab: 'tab-tipos', // Tab activa por defecto
        }
    },
    computed: {
        loading_contenido_curricular() {
            return store.getters['loading_contenido_curricular']
        }
    },
    methods: {
        setActiveTab(tab) {
            this.activeTab = tab;
        },
        openImportarCsvModal() {
            this.$refs.importarCsvModal.open()
        },

    },
    mounted() {

    }
}
</script>
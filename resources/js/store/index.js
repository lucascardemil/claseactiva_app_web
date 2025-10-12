import { createStore } from 'vuex'
import createPersistedState from 'vuex-persistedstate'
import auth from '@/store/auth'
import roles from '@/store/roles'
import permisos from '@/store/permisos'
import usuarios from '@/store/usuarios'
import reset from '@/store/reset'
import '@/plugins/axios'


import tipoEnsenanza from '@/store/tipoEnsenanza'
import nivel from '@/store/nivel'
import asignatura from '@/store/asignatura'
import eje from '@/store/eje'
import objetivoAprendizaje from '@/store/objetivoAprendizaje'
import indicador from '@/store/indicador'
import habilidad from '@/store/habilidad'
import unidad from '@/store/unidad'
import importar_csv from '@/store/importar_csv'

const store = createStore({
    plugins: [
        createPersistedState()
    ],
    modules: {
        reset,
        auth,
        roles,
        permisos,
        usuarios,
        tipoEnsenanza,
        nivel,
        asignatura,
        eje,
        objetivoAprendizaje,
        indicador,
        habilidad,
        unidad,
        importar_csv
    }
})

export default store
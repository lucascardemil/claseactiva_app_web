import axios from 'axios'

export default {
    state: {
        tiposEnsenanza: [],
        loading_tipoEnsenanza: false,
        error_tipoEnsenanza: false,
        result_tipoEnsenanza: null
    },
    mutations: {
        SET_TIPOS_ENSENANZA(state, tiposEnsenanza) {
            state.tiposEnsenanza = tiposEnsenanza
        },
        SET_LOADING_TIPOS_ENSENANZA(state, loading) {
            state.loading_tipoEnsenanza = loading
        },
        SET_ERROR_TIPOS_ENSENANZA(state, error) {
            state.error_tipoEnsenanza = error
        },
        SET_RESULT_TIPOS_ENSENANZA(state, result) {
            state.result_tipoEnsenanza = result
        }
    },
    actions: {
        async obtenerTiposEnsenanza({ commit }) {
            commit('SET_LOADING_TIPOS_ENSENANZA', true)
            try {
                const res = await axios.get('/api/tipos-ensenanza')
                commit('SET_TIPOS_ENSENANZA', res.data)
            } catch (error) {
                // Handle notification in component or use a global notification module
            } finally {
                commit('SET_LOADING_TIPOS_ENSENANZA', false)
            }
        },
        async eliminarTipoEnsenanza({ dispatch, commit }, tipoEnsenanzaId) {
            commit('SET_LOADING_TIPOS_ENSENANZA', true)
            try {
                await axios.delete(`/api/tipos-ensenanza/${tipoEnsenanzaId}`)
                await dispatch('obtenerTiposEnsenanza')
            } catch (error) {
                // Handle notification in component or use a global notification module
            } finally {
                commit('SET_LOADING_TIPOS_ENSENANZA', false)
            }
        },
        async crearTipoEnsenanza({ dispatch, commit }, tipoEnsenanza) {
            commit('SET_LOADING_TIPOS_ENSENANZA', true)
            try {
                const response = await axios.post('/api/tipos-ensenanza', tipoEnsenanza)
                commit('SET_RESULT_TIPOS_ENSENANZA', response.data)
                await dispatch('obtenerTiposEnsenanza')
            } catch (error) {
                commit('SET_ERROR_TIPOS_ENSENANZA', error.response?.data?.message || 'Error al crear el tipo de enseñanza')
            } finally {
                commit('SET_LOADING_TIPOS_ENSENANZA', false)
            }
        },
        async editarTipoEnsenanza({ dispatch, commit }, { tipoEnsenanzaId, tipoEnsenanza }) {
            commit('SET_LOADING_TIPOS_ENSENANZA', true)
            try {
                const response = await axios.put(`/api/tipos-ensenanza/${tipoEnsenanzaId}`, tipoEnsenanza)
                commit('SET_RESULT_TIPOS_ENSENANZA', response.data)
                await dispatch('obtenerTiposEnsenanza')
            } catch (error) {
                commit('SET_ERROR_TIPOS_ENSENANZA', error.response?.data?.message || 'Error al editar el tipo de enseñanza')
            } finally {
                commit('SET_LOADING_TIPOS_ENSENANZA', false)
            }
        }
    },
    getters: {
        tiposEnsenanza: state => state.tiposEnsenanza,
        loading_tipoEnsenanza: state => state.loading_tipoEnsenanza,
        error_tipoEnsenanza: state => state.error_tipoEnsenanza,
        result_tipoEnsenanza: state => state.result_tipoEnsenanza
    }
}

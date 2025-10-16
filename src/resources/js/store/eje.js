import axios from 'axios'

export default {
    state: {
        ejes: [],
        loading_eje: false,
        error_eje: false,
        result_eje: null
    },
    mutations: {
        SET_EJES(state, ejes) {
            state.ejes = ejes
        },
        SET_LOADING_EJE(state, loading) {
            state.loading_eje = loading
        },
        SET_ERROR_EJE(state, error) {
            state.error_eje = error
        },
        SET_RESULT_EJE(state, result) {
            state.result_eje = result
        }
    },
    actions: {
        async obtenerEjes({ commit }) {
            commit('SET_LOADING_EJE', true)
            try {
                const res = await axios.get('/api/ejes')
                commit('SET_EJES', res.data)
            } catch (error) {
                // Handle notification in component or use a global notification module
            } finally {
                commit('SET_LOADING_EJE', false)
            }
        },
        async eliminarEje({ dispatch, commit }, ejeId) {
            commit('SET_LOADING_EJE', true)
            try {
                await axios.delete(`/api/ejes/${ejeId}`)
                await dispatch('obtenerEjes')
            } catch (error) {
                // Handle notification in component or use a global notification module
            } finally {
                commit('SET_LOADING_EJE', false)
            }
        },
        async crearEje({ dispatch, commit }, eje) {
            commit('SET_LOADING_EJE', true)
            try {
                const response = await axios.post('/api/ejes', eje)
                commit('SET_RESULT_EJE', response.data)
                await dispatch('obtenerEjes')
            } catch (error) {
                commit('SET_ERROR_EJE', error.response?.data?.message || 'Error al crear el eje')
            } finally {
                commit('SET_LOADING_EJE', false)
            }
        },
        async editarEje({ dispatch, commit }, { ejeId, eje }) {
            commit('SET_LOADING_EJE', true)
            try {
                const response = await axios.put(`/api/ejes/${ejeId}`, eje)
                commit('SET_RESULT_EJE', response.data)
                await dispatch('obtenerEjes')
            } catch (error) {
                commit('SET_ERROR_EJE', error.response?.data?.message || 'Error al editar el eje')
            } finally {
                commit('SET_LOADING_EJE', false)
            }
        }
    },
    getters: {
        ejes: state => state.ejes,
        loading_eje: state => state.loading_eje,
        error_eje: state => state.error_eje,
        result_eje: state => state.result_eje
    }
}

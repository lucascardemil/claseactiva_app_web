import axios from 'axios'

export default {
    state: {
        niveles: [],
        loading_nivel: false,
        error_nivel: false,
        result_nivel: null
    },
    mutations: {
        SET_NIVELES(state, niveles) {
            state.niveles = niveles
        },
        SET_LOADING_NIVEL(state, loading) {
            state.loading_nivel = loading
        },
        SET_ERROR_NIVEL(state, error) {
            state.error_nivel = error
        },
        SET_RESULT_NIVEL(state, result) {
            state.result_nivel = result
        }
    },
    actions: {
        async obtenerNiveles({ commit }) {
            commit('SET_LOADING_NIVEL', true)
            try {
                const res = await axios.get('/api/niveles')
                commit('SET_NIVELES', res.data)
            } catch (error) {
                // Handle notification in component or use a global notification module
            } finally {
                commit('SET_LOADING_NIVEL', false)
            }
        },
        async eliminarNivel({ dispatch, commit }, nivelId) {
            commit('SET_LOADING_NIVEL', true)
            try {
                await axios.delete(`/api/niveles/${nivelId}`)
                await dispatch('obtenerNiveles')
            } catch (error) {
                // Handle notification in component or use a global notification module
            } finally {
                commit('SET_LOADING_NIVEL', false)
            }
        },
        async crearNivel({ dispatch, commit }, nivel) {
            commit('SET_LOADING_NIVEL', true)
            try {
                const response = await axios.post('/api/niveles', nivel)
                commit('SET_RESULT_NIVEL', response.data)
                await dispatch('obtenerNiveles')
            } catch (error) {
                commit('SET_ERROR_NIVEL', error.response?.data?.message || 'Error al crear el nivel')
            } finally {
                commit('SET_LOADING_NIVEL', false)
            }
        },
        async editarNivel({ dispatch, commit }, { nivelId, nivel }) {
            commit('SET_LOADING_NIVEL', true)
            try {
                const response = await axios.put(`/api/niveles/${nivelId}`, nivel)
                commit('SET_RESULT_NIVEL', response.data)
                await dispatch('obtenerNiveles')
            } catch (error) {
                commit('SET_ERROR_NIVEL', error.response?.data?.message || 'Error al editar el nivel')
            } finally {
                commit('SET_LOADING_NIVEL', false)
            }
        }
    },
    getters: {
        niveles: state => state.niveles,
        loading_nivel: state => state.loading_nivel,
        error_nivel: state => state.error_nivel,
        result_nivel: state => state.result_nivel
    }
}

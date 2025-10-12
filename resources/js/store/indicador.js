import axios from 'axios'

export default {
    state: {
        indicadores: [],
        loading_indicador: false,
        error_indicador: false,
        result_indicador: null
    },
    mutations: {
        SET_INDICADORES(state, indicadores) {
            state.indicadores = indicadores
        },
        SET_LOADING_INDICADOR(state, loading) {
            state.loading_indicador = loading
        },
        SET_ERROR_INDICADOR(state, error) {
            state.error_indicador = error
        },
        SET_RESULT_INDICADOR(state, result) {
            state.result_indicador = result
        }
    },
    actions: {
        async obtenerIndicadores({ commit }) {
            commit('SET_LOADING_INDICADOR', true)
            try {
                const res = await axios.get('/api/indicadores')
                commit('SET_INDICADORES', res.data)
            } catch (error) {
                commit('SET_ERROR_INDICADOR', error.response?.data?.message || 'Error al obtener los indicadores')
            } finally {
                commit('SET_LOADING_INDICADOR', false)
            }
        },
        async eliminarIndicador({ dispatch, commit }, indicadorId) {
            commit('SET_LOADING_INDICADOR', true)
            try {
                await axios.delete(`/api/indicadores/${indicadorId}`)
                await dispatch('obtenerIndicadores')
            } catch (error) {
                commit('SET_ERROR_INDICADOR', error.response?.data?.message || 'Error al eliminar el indicador')
            } finally {
                commit('SET_LOADING_INDICADOR', false)
            }
        },
        async crearIndicador({ dispatch, commit }, indicador) {
            commit('SET_LOADING_INDICADOR', true)
            try {
                const response = await axios.post('/api/indicadores', indicador)
                commit('SET_RESULT_INDICADOR', response.data)
                await dispatch('obtenerIndicadores')
            } catch (error) {
                commit('SET_ERROR_INDICADOR', error.response?.data?.message || 'Error al crear el indicador')
            } finally {
                commit('SET_LOADING_INDICADOR', false)
            }
        },
        async editarIndicador({ dispatch, commit }, { indicadorId, indicador }) {
            commit('SET_LOADING_INDICADOR', true)
            try {
                const response = await axios.put(`/api/indicadores/${indicadorId}`, indicador)
                commit('SET_RESULT_INDICADOR', response.data)
                await dispatch('obtenerIndicadores')
            } catch (error) {
                commit('SET_ERROR_INDICADOR', error.response?.data?.message || 'Error al editar el indicador')
            } finally {
                commit('SET_LOADING_INDICADOR', false)
            }
        },
        async resetEstados({ commit }) {
            commit('SET_ERROR_INDICADOR', false)
            commit('SET_RESULT_INDICADOR', null)
        }
    },
    getters: {
        indicadores: state => state.indicadores,
        loading_indicador: state => state.loading_indicador,
        error_indicador: state => state.error_indicador,
        result_indicador: state => state.result_indicador
    }
}

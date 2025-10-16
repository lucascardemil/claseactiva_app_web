import axios from 'axios'

export default {
    state: {
        unidades: [],
        loading_unidad: false,
        error_unidad: false,
        result_unidad: null
    },
    mutations: {
        SET_UNIDADES(state, unidades) {
            state.unidades = unidades
        },
        SET_LOADING_UNIDAD(state, loading) {
            state.loading_unidad = loading
        },
        SET_ERROR_UNIDAD(state, error) {
            state.error_unidad = error
        },
        SET_RESULT_UNIDAD(state, result) {
            state.result_unidad = result
        }
    },
    actions: {
        async obtenerUnidades({ commit }) {
            commit('SET_LOADING_UNIDAD', true)
            try {
                const res = await axios.get('/api/unidades')
                commit('SET_UNIDADES', res.data)
            } catch (error) {
                commit(
                    'SET_ERROR_UNIDAD',
                    error.response?.data?.message || 'Error al obtener las unidades'
                )
            } finally {
                commit('SET_LOADING_UNIDAD', false)
            }
        },
        async eliminarUnidad({ dispatch, commit }, unidadId) {
            commit('SET_LOADING_UNIDAD', true)
            try {
                await axios.delete(`/api/unidades/${unidadId}`)
                await dispatch('obtenerUnidades')
            } catch (error) {
                commit(
                    'SET_ERROR_UNIDAD',
                    error.response?.data?.message || 'Error al eliminar la unidad'
                )
            } finally {
                commit('SET_LOADING_UNIDAD', false)
            }
        },
        async crearUnidad({ dispatch, commit }, unidad) {
            commit('SET_LOADING_UNIDAD', true)
            try {
                const response = await axios.post('/api/unidades', unidad)
                commit('SET_RESULT_UNIDAD', response.data)
                await dispatch('obtenerUnidades')
            } catch (error) {
                commit(
                    'SET_ERROR_UNIDAD',
                    error.response?.data?.message || 'Error al crear la unidad'
                )
            } finally {
                commit('SET_LOADING_UNIDAD', false)
            }
        },
        async editarUnidad({ dispatch, commit }, { unidadId, unidad }) {
            commit('SET_LOADING_UNIDAD', true)
            try {
                const response = await axios.put(`/api/unidades/${unidadId}`, unidad)
                commit('SET_RESULT_UNIDAD', response.data)
                await dispatch('obtenerUnidades')
            } catch (error) {
                commit(
                    'SET_ERROR_UNIDAD',
                    error.response?.data?.message || 'Error al editar la unidad'
                )
            } finally {
                commit('SET_LOADING_UNIDAD', false)
            }
        },
        async resetEstados({ commit }) {
            commit('SET_ERROR_UNIDAD', false)
            commit('SET_RESULT_UNIDAD', null)
        }
    },
    getters: {
        unidades: state => state.unidades,
        loading_unidad: state => state.loading_unidad,
        error_unidad: state => state.error_unidad,
        result_unidad: state => state.result_unidad
    }
}

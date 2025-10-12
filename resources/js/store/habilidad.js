import axios from 'axios'

export default {
    state: {
        habilidades: [],
        loading_habilidad: false,
        error_habilidad: false,
        result_habilidad: null,

        loading_tipo_habilidad: false,
        error_tipo_habilidad: false,
        result_tipo_habilidad: null,
        tipos_habilidad: []
    },
    mutations: {
        SET_HABILIDADES(state, habilidades) {
            state.habilidades = habilidades
        },
        SET_LOADING_HABILIDAD(state, loading) {
            state.loading_habilidad = loading
        },
        SET_ERROR_HABILIDAD(state, error) {
            state.error_habilidad = error
        },
        SET_RESULT_HABILIDAD(state, result) {
            state.result_habilidad = result
        },

        SET_TIPOS_HABILIDAD(state, tipos) {
            state.tipos_habilidad = tipos
        },
        SET_LOADING_TIPO_HABILIDAD(state, loading) {
            state.loading_tipo_habilidad = loading
        },
        SET_ERROR_TIPO_HABILIDAD(state, error) {
            state.error_tipo_habilidad = error
        },
        SET_RESULT_TIPO_HABILIDAD(state, result) {
            state.result_tipo_habilidad = result
        }
    },
    actions: {
        async obtenerHabilidades({ commit }) {
            commit('SET_LOADING_HABILIDAD', true)
            try {
                const res = await axios.get('/api/habilidades')
                commit('SET_HABILIDADES', res.data)
            } catch (error) {
                // Notificación global o local en el componente
            } finally {
                commit('SET_LOADING_HABILIDAD', false)
            }
        },
        async obtenerTiposHabilidad({ commit }) {
            commit('SET_LOADING_TIPO_HABILIDAD', true)
            try {
                const res = await axios.get('/api/tipos-habilidad')
                commit('SET_TIPOS_HABILIDAD', res.data)
            } catch (error) {
                // Notificación global o local en el componente
            } finally {
                commit('SET_LOADING_TIPO_HABILIDAD', false)
            }
        },
        async eliminarHabilidad({ dispatch, commit }, habilidadId) {
            commit('SET_LOADING_HABILIDAD', true)
            try {
                await axios.delete(`/api/habilidades/${habilidadId}`)
                await dispatch('obtenerHabilidades')
            } catch (error) {
                // Notificación global o local en el componente
            } finally {
                commit('SET_LOADING_HABILIDAD', false)
            }
        },
        async crearTipoHabilidad({ dispatch, commit }, tipoHabilidad) {
            commit('SET_LOADING_TIPO_HABILIDAD', true)
            try {
                const response = await axios.post('/api/tipos-habilidad', tipoHabilidad)
                commit('SET_RESULT_TIPO_HABILIDAD', response.data)
                await dispatch('obtenerTiposHabilidad')
            } catch (error) {
                commit('SET_ERROR_TIPO_HABILIDAD', error.response?.data?.message || 'Error al crear el tipo de habilidad')
            }
            finally {
                commit('SET_LOADING_TIPO_HABILIDAD', false)
            }
        },
        async crearHabilidad({ dispatch, commit }, habilidad) {
            commit('SET_LOADING_HABILIDAD', true)
            try {
                const response = await axios.post('/api/habilidades', habilidad)
                commit('SET_RESULT_HABILIDAD', response.data)
                await dispatch('obtenerHabilidades')
            } catch (error) {
                commit('SET_ERROR_HABILIDAD', error.response?.data?.message || 'Error al crear la habilidad')
            } finally {
                commit('SET_LOADING_HABILIDAD', false)
            }
        },
        async editarHabilidad({ dispatch, commit }, { habilidadId, habilidad }) {
            commit('SET_LOADING_HABILIDAD', true)
            try {
                const response = await axios.put(`/api/habilidades/${habilidadId}`, habilidad)
                commit('SET_RESULT_HABILIDAD', response.data)
                await dispatch('obtenerHabilidades')
            } catch (error) {
                commit('SET_ERROR_HABILIDAD', error.response?.data?.message || 'Error al editar la habilidad')
            } finally {
                commit('SET_LOADING_HABILIDAD', false)
            }
        },
        async resetEstados({ commit }) {
            commit('SET_ERROR_HABILIDAD', null)
            commit('SET_RESULT_HABILIDAD', null)
            commit('SET_ERROR_TIPO_HABILIDAD', null)
            commit('SET_RESULT_TIPO_HABILIDAD', null)
        }
    },
    getters: {
        habilidades: state => state.habilidades,
        loading_habilidad: state => state.loading_habilidad,
        error_habilidad: state => state.error_habilidad,
        result_habilidad: state => state.result_habilidad,
        tipos_habilidad: state => state.tipos_habilidad,
        loading_tipo_habilidad: state => state.loading_tipo_habilidad,
        error_tipo_habilidad: state => state.error_tipo_habilidad,
        result_tipo_habilidad: state => state.result_tipo_habilidad,
    }
}

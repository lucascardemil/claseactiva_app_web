import axios from 'axios'

export default {
    state: {
        asignaturas: [],
        loading_asignatura: false,
        error_asignatura: false,
        result_asignatura: null
    },
    mutations: {
        SET_ASIGNATURAS(state, asignaturas) {
            state.asignaturas = asignaturas
        },
        SET_LOADING_ASIGNATURA(state, loading) {
            state.loading_asignatura = loading
        },
        SET_ERROR_ASIGNATURA(state, error) {
            state.error_asignatura = error
        },
        SET_RESULT_ASIGNATURA(state, result) {
            state.result_asignatura = result
        }
    },
    actions: {
        async obtenerAsignaturas({ commit }) {
            commit('SET_LOADING_ASIGNATURA', true)
            try {
                const res = await axios.get('/api/asignaturas')
                commit('SET_ASIGNATURAS', res.data)
            } catch (error) {
                // Handle notification in component or use a global notification module
            } finally {
                commit('SET_LOADING_ASIGNATURA', false)
            }
        },
        async eliminarAsignatura({ dispatch, commit }, asignaturaId) {
            commit('SET_LOADING_ASIGNATURA', true)
            try {
                await axios.delete(`/api/asignaturas/${asignaturaId}`)
                await dispatch('obtenerAsignaturas')
            } catch (error) {
                // Handle notification in component or use a global notification module
            } finally {
                commit('SET_LOADING_ASIGNATURA', false)
            }
        },
        async crearAsignatura({ dispatch, commit }, asignatura) {
            commit('SET_LOADING_ASIGNATURA', true)
            try {
                const response = await axios.post('/api/asignaturas', asignatura)
                commit('SET_RESULT_ASIGNATURA', response.data)
                await dispatch('obtenerAsignaturas')
            } catch (error) {
                commit('SET_ERROR_ASIGNATURA', error.response?.data?.message || 'Error al crear la asignatura')
            } finally {
                commit('SET_LOADING_ASIGNATURA', false)
            }
        },
        async editarAsignatura({ dispatch, commit }, { asignaturaId, asignatura }) {
            commit('SET_LOADING_ASIGNATURA', true)
            try {
                const response = await axios.put(`/api/asignaturas/${asignaturaId}`, asignatura)
                commit('SET_RESULT_ASIGNATURA', response.data)
                await dispatch('obtenerAsignaturas')
            } catch (error) {
                commit('SET_ERROR_ASIGNATURA', error.response?.data?.message || 'Error al editar la asignatura')
            } finally {
                commit('SET_LOADING_ASIGNATURA', false)
            }
        }
    },
    getters: {
        asignaturas: state => state.asignaturas,
        loading_asignatura: state => state.loading_asignatura,
        error_asignatura: state => state.error_asignatura,
        result_asignatura: state => state.result_asignatura
    }
}

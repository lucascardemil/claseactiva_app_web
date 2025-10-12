import axios from 'axios'

export default {
    state: {
        permisos: [],
        loading_permisos: false,
        error_permisos: false,
        result_permisos: null
    },
    mutations: {
        SET_PERMISOS(state, permisos) {
            state.permisos = permisos
        },
        SET_LOADING_PERMISOS(state, loading_permisos) {
            state.loading_permisos = loading_permisos
        },
        SET_ERROR_PERMISOS(state, error_permisos) {
            state.error_permisos = error_permisos
        },
        SET_RESULT_PERMISOS(state, result_permisos) {
            state.result_permisos = result_permisos
        }
    },
    actions: {
        async obtenerPermisos({ commit }) {
            commit('SET_LOADING_PERMISOS', true)
            try {
                const response = await axios.get('/api/permisos')
                commit('SET_PERMISOS', response.data)
            } catch (error) {
                commit('SET_ERROR_PERMISOS', true)
            } finally {
                commit('SET_LOADING_PERMISOS', false)
            }
        },
        async eliminarPermiso({ dispatch, commit }, permisoId) {
            commit('SET_LOADING_PERMISOS', true)
            try {
                await axios.delete(`/api/permisos/${permisoId}`)
                await dispatch('obtenerPermisos')
            } catch (error) {
                commit('SET_ERROR_PERMISOS', true)
            } finally {
                commit('SET_LOADING_PERMISOS', false)
            }
        },
        async crearPermiso({ dispatch, commit }, permiso) {
            commit('SET_LOADING_PERMISOS', true)
            try {
                const response = await axios.post('/api/permisos', permiso)
                commit('SET_RESULT_PERMISOS', response.data)
                await dispatch('obtenerPermisos')
            } catch (error) {
                commit('SET_ERROR_PERMISOS', error.response?.data?.message || 'Error al crear el permiso')
            } finally {
                commit('SET_LOADING_PERMISOS', false)
            }
        },
        async editarPermiso({ dispatch, commit }, { permisoId, permiso }) {
            commit('SET_LOADING_PERMISOS', true)
            try {
                const response = await axios.put(`/api/permisos/${permisoId}`, permiso)
                commit('SET_RESULT_PERMISOS', response.data)
                await dispatch('obtenerPermisos')
            } catch (error) {
                commit('SET_ERROR_PERMISOS', error.response?.data?.message || 'Error al editar el permiso')
            } finally {
                commit('SET_LOADING_PERMISOS', false)
            }
        }
    },
    getters: {
        permisos: state => state.permisos,
        loading_permisos: state => state.loading_permisos,
        error_permisos: state => state.error_permisos,
        result_permisos: state => state.result_permisos
    }
}

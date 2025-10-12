import axios from 'axios'

export default {
    state: {
        roles: [],
        loading_roles: false,
        error_roles: false,
        result_roles: null
    },
    mutations: {
        SET_ROLES(state, roles) {
            state.roles = roles
        },
        SET_LOADING_ROLES(state, loading_roles) {
            state.loading_roles = loading_roles
        },
        SET_ERROR_ROLES(state, error_roles) {
            state.error_roles = error_roles
        },
        SET_RESULT_ROLES(state, result_roles) {
            state.result_roles = result_roles
        }
    },
    actions: {
        async obtenerRoles({ commit }) {
            commit('SET_LOADING_ROLES', true)
            try {
                const response = await axios.get('/api/roles')
                commit('SET_ROLES', response.data)
            } catch (error) {
                commit('SET_ERROR_ROLES', true)
            } finally {
                commit('SET_LOADING_ROLES', false)
            }
        },
        async eliminarRol({ dispatch, commit }, rolId) {
            commit('SET_LOADING_ROLES', true)
            try {
                await axios.delete(`/api/roles/${rolId}`)
                await dispatch('obtenerRoles')
            } catch (error) {
                commit('SET_ERROR_ROLES', true)
            } finally {
                commit('SET_LOADING_ROLES', false)
            }
        },
        async crearRol({ dispatch, commit }, rol) {
            commit('SET_LOADING_ROLES', true)
            try {
                const response = await axios.post('/api/roles', rol)
                commit('SET_RESULT_ROLES', response.data)
                await dispatch('obtenerRoles')
            } catch (error) {
                commit('SET_ERROR_ROLES', error.response?.data?.message || 'Error al crear el rol')
            } finally {
                commit('SET_LOADING_ROLES', false)
            }
        },
        async editarRol({ dispatch, commit }, { rolId, rol }) {
            commit('SET_LOADING_ROLES', true)
            try {
                const response = await axios.put(`/api/roles/${rolId}`, rol)
                commit('SET_RESULT_ROLES', response.data)
                await dispatch('obtenerRoles')
            } catch (error) {
                commit('SET_ERROR_ROLES', error.response?.data?.message || 'Error al editar el rol')
            } finally {
                commit('SET_LOADING_ROLES', false)
            }
        },
        async asignarRoles({ commit }, { usuarioId, roles }) {
            commit('SET_LOADING_ROLES', true)
            try {
                const response = await axios.post(`/api/usuarios/${usuarioId}/roles`, { roles })
                commit('SET_RESULT_ROLES', response.data)
                await dispatch('obtenerRoles')
            } catch (error) {
                commit('SET_ERROR_ROLES', error.response?.data?.message || 'Error al asignar roles')
            } finally {
                commit('SET_LOADING_ROLES', false)
            }
        },
        async asignarPermisosRol({ commit }, { rolId, permisos }) {
            commit('SET_LOADING_ROLES', true)
            try {
                const response = await axios.post(`/api/permisos/${rolId}`, { permisos })
                commit('SET_RESULT_ROLES', response.data)
                await dispatch('obtenerRoles')
            } catch (error) {
                commit('SET_ERROR_ROLES', error.response?.data?.message || 'Error al asignar permisos al rol')
            } finally {
                commit('SET_LOADING_ROLES', false)
            }
        }
    },
    getters: {
        roles: state => state.roles,
        loading_roles: state => state.loading_roles,
        error_roles: state => state.error_roles,
        result_roles: state => state.result_roles
    }
}

import axios from 'axios'

export default {
    state: {
        usuarios: [],
        loading_usuario: false,
        error_usuario: false,
        result_usuario: null
    },
    mutations: {
        SET_USUARIOS(state, usuarios) {
            state.usuarios = usuarios
        },
        SET_LOADING_USUARIOS(state, loading_usuario) {
            state.loading_usuario = loading_usuario
        },
        SET_ERROR_USUARIOS(state, error_usuario) {
            state.error_usuario = error_usuario
        },
        SET_RESULT_USUARIOS(state, result_usuario) {
            state.result_usuario = result_usuario
        }
    },
    actions: {
        async obtenerUsuarios({ commit }) {
            commit('SET_LOADING_USUARIOS', true)
            try {
                const res = await axios.get('/api/usuarios')
                commit('SET_USUARIOS', res.data)
            } catch (error) {
                // Manejar notificación en el componente o usar un módulo global
            } finally {
                commit('SET_LOADING_USUARIOS', false)
            }
        },
        async eliminarUsuario({ dispatch, commit }, usuarioId) {
            commit('SET_LOADING_USUARIOS', true)
            try {
                const res = await axios.delete(`/api/usuarios/${usuarioId}`)
                commit('SET_RESULT_USUARIOS', res.data)
                await dispatch('obtenerUsuarios')
            } catch (error) {
                // Manejar notificación en el componente o usar un módulo global
            } finally {
                commit('SET_LOADING_USUARIOS', false)
            }
        },
        async crearUsuario({ dispatch, commit }, usuario) {
            commit('SET_LOADING_USUARIOS', true)
            try {
                const response = await axios.post('/api/usuarios', usuario)
                commit('SET_RESULT_USUARIOS', response.data)
                await dispatch('obtenerUsuarios')
            } catch (error) {
                commit('SET_ERROR_USUARIOS', error.response?.data?.errors || 'Error al crear el usuario')
            } finally {
                commit('SET_LOADING_USUARIOS', false)
            }
        },
        async editarUsuario({ dispatch, commit },  usuario ) {
            commit('SET_LOADING_USUARIOS', true)
            try {
                const response = await axios.put(`/api/usuarios/${usuario.id}`, usuario)
                commit('SET_RESULT_USUARIOS', response.data)
                await dispatch('obtenerUsuarios')
            } catch (error) {
                commit('SET_ERROR_USUARIOS', error.response?.data?.message || 'Error al editar el usuario')
            } finally {
                commit('SET_LOADING_USUARIOS', false)
            }
        },
        async actualizarPerfil({ commit }, usuario) {
            commit('SET_LOADING_USUARIOS', true)
            try {
                const response = await axios.put(`/api/usuarios/perfil/${usuario.id}`, usuario)
                commit('SET_RESULT_USUARIOS', response.data)
            } catch (error) {
                commit('SET_ERROR_USUARIOS', error.response?.data?.message || 'Error al actualizar el perfil')
            } finally {
                commit('SET_LOADING_USUARIOS', false)
            }
        },
        async cambiarPassword({ commit }, usuario) {
            commit('SET_LOADING_USUARIOS', true)
            try {
                const response = await axios.put(`/api/usuarios/${usuario.id}/cambiar-password`, {
                    password: usuario.password
                })
                commit('SET_RESULT_USUARIOS', response.data)
            } catch (error) {
                commit('SET_ERROR_USUARIOS', error.response?.data?.message || 'Error al cambiar la contraseña')
            } finally {
                commit('SET_LOADING_USUARIOS', false)
            }
        }
    },
    getters: {
        usuarios: state => state.usuarios,
        loading_usuario: state => state.loading_usuario,
        error_usuario: state => state.error_usuario,
        result_usuario: state => state.result_usuario
    }
}

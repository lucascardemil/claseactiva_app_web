import axios from 'axios'

export default {
    state: {
        objetivos: [],
        loading_objetivo: false,
        error_objetivo: false,
        result_objetivo: null
    },
    mutations: {
        SET_OBJETIVOS(state, objetivos) {
            state.objetivos = objetivos
        },
        SET_LOADING_OBJETIVO(state, loading) {
            state.loading_objetivo = loading
        },
        SET_ERROR_OBJETIVO(state, error) {
            state.error_objetivo = error
        },
        SET_RESULT_OBJETIVO(state, result) {
            state.result_objetivo = result
        }
    },
    actions: {
        async obtenerObjetivos({ commit }) {
            commit('SET_LOADING_OBJETIVO', true)
            try {
                const res = await axios.get('/api/objetivos-aprendizaje')
                commit('SET_OBJETIVOS', res.data)
            } catch (error) {
                commit('SET_ERROR_OBJETIVO', error.response?.data?.message || 'Error al obtener los objetivos')
            } finally {
                commit('SET_LOADING_OBJETIVO', false)
            }
        },
        async eliminarObjetivo({ dispatch, commit }, objetivoId) {
            commit('SET_LOADING_OBJETIVO', true)
            try {
                await axios.delete(`/api/objetivos-aprendizaje/${objetivoId}`)
                await dispatch('obtenerObjetivos')
            } catch (error) {
                commit('SET_ERROR_OBJETIVO', error.response?.data?.message || 'Error al eliminar el objetivo')
            } finally {
                commit('SET_LOADING_OBJETIVO', false)
            }
        },
        async crearObjetivo({ dispatch, commit }, objetivo) {
            commit('SET_LOADING_OBJETIVO', true)
            try {
                const response = await axios.post('/api/objetivos-aprendizaje', objetivo)
                commit('SET_RESULT_OBJETIVO', response.data)
                await dispatch('obtenerObjetivos')
            } catch (error) {
                commit('SET_ERROR_OBJETIVO', error.response?.data?.message || 'Error al crear el objetivo')
            } finally {
                commit('SET_LOADING_OBJETIVO', false)
            }
        },
        async editarObjetivo({ dispatch, commit }, { objetivoId, objetivo }) {
            commit('SET_LOADING_OBJETIVO', true)
            try {
                const response = await axios.put(`/api/objetivos-aprendizaje/${objetivoId}`, objetivo)
                commit('SET_RESULT_OBJETIVO', response.data)
                await dispatch('obtenerObjetivos')
            } catch (error) {
                commit('SET_ERROR_OBJETIVO', error.response?.data?.message || 'Error al editar el objetivo')
            } finally {
                commit('SET_LOADING_OBJETIVO', false)
            }
        }
    },
    getters: {
        objetivos: state => state.objetivos,
        loading_objetivo: state => state.loading_objetivo,
        error_objetivo: state => state.error_objetivo,
        result_objetivo: state => state.result_objetivo
    }
}

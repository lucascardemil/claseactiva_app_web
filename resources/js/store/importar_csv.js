import axios from 'axios'

export default {
    state: {
        loading_importarCsv: false,
        error_importarCsv: null,
        result_importarCsv: null
    },
    mutations: {
        SET_LOADING_IMPORTAR_CSV(state, loading) {
            state.loading_importarCsv = loading
        },
        SET_ERROR_IMPORTAR_CSV(state, error) {
            state.error_importarCsv = error
        },
        SET_RESULT_IMPORTAR_CSV(state, result) {
            state.result_importarCsv = result
        },
        RESET_ESTADOS(state) {
            state.error_importarCsv = null
            state.result_importarCsv = null
        }
    },
    actions: {
        async importarCsv({ commit }, formData) {
            commit('SET_LOADING_IMPORTAR_CSV', true)
            try {
                const response = await axios.post('/api/importar-csv', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                })
                commit('SET_RESULT_IMPORTAR_CSV', response.data)
            } catch (error) {
                commit('SET_ERROR_IMPORTAR_CSV', error.response?.data?.message || 'Error al importar CSV')
            } finally {
                commit('SET_LOADING_IMPORTAR_CSV', false)
            }
        },
        resetEstados({ commit }) {
            commit('RESET_ESTADOS')
        }
    },
    getters: {
        loading_importarCsv: state => state.loading_importarCsv,
        error_importarCsv: state => state.error_importarCsv,
        result_importarCsv: state => state.result_importarCsv
    }
}

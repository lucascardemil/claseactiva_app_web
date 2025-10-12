export default {
    actions: {
        resetEstados({ commit }) {

            // Reset de Roles
            commit('SET_ERROR_ROLES', false)
            commit('SET_LOADING_ROLES', false)
            commit('SET_RESULT_ROLES', null)


            // Reset de Permisos
            commit('SET_ERROR_PERMISOS', false)
            commit('SET_LOADING_PERMISOS', false)
            commit('SET_RESULT_PERMISOS', null)

            // Reset de Usuarios
            commit('SET_ERROR_USUARIOS', false)
            commit('SET_LOADING_USUARIOS', false)
            commit('SET_RESULT_USUARIOS', null)

            // Reset de Enseñanza
            commit('SET_ERROR_TIPOS_ENSENANZA', false)
            commit('SET_LOADING_TIPOS_ENSENANZA', false)
            commit('SET_RESULT_TIPOS_ENSENANZA', null)


            // Reset de Niveles
            commit('SET_ERROR_NIVEL', false)
            commit('SET_LOADING_NIVEL', false)
            commit('SET_RESULT_NIVEL', null)

            // Reset de Asignaturas
            commit('SET_ERROR_ASIGNATURA', false)
            commit('SET_LOADING_ASIGNATURA', false)
            commit('SET_RESULT_ASIGNATURA', null)

            // Reset de Ejes
            commit('SET_ERROR_EJE', false)
            commit('SET_LOADING_EJE', false)
            commit('SET_RESULT_EJE', null)

            // Reset de Objetivos de Aprendizaje
            commit('SET_ERROR_OBJETIVO', false)
            commit('SET_LOADING_OBJETIVO', false)
            commit('SET_RESULT_OBJETIVO', null)

            // Reset de Indicadores
            commit('SET_ERROR_INDICADOR', false)
            commit('SET_LOADING_INDICADOR', false)
            commit('SET_RESULT_INDICADOR', null)

            // Reset de Habilidades
            commit('SET_ERROR_HABILIDAD', false)
            commit('SET_LOADING_HABILIDAD', false)
            commit('SET_RESULT_HABILIDAD', null)
            commit('SET_ERROR_TIPO_HABILIDAD', false)
            commit('SET_LOADING_TIPO_HABILIDAD', false)
            commit('SET_RESULT_TIPO_HABILIDAD', null)

            // Reset de Unidades
            commit('SET_ERROR_UNIDAD', false)
            commit('SET_LOADING_UNIDAD', false)
            commit('SET_RESULT_UNIDAD', null)

        },
    }
}

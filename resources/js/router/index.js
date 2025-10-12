import { createWebHistory, createRouter } from 'vue-router'
import store from '@/store'


/* Guest Component */
const Login = () => import('@/components/Login.vue')
const Register = () => import('@/components/Register.vue')
const OlvidarPassword = () => import('@/components/OlvidarPassword.vue')
const RestablecerPassword = () => import('@/components/RestablecerPassword.vue')
/* Guest Component */

/* Layouts */
const DahboardLayout = () => import('@/components/layouts/Default.vue')
/* Layouts */

/* Authenticated Component */
const Dashboard = () => import('@/components/Dashboard.vue')
/* Authenticated Component */

/* Roles and Permissions */
const RolesIndex = () => import('@/components/roles/RolesIndex.vue')

/* Usuarios */
const UsuariosIndex = () => import('@/components/usuarios/UsuariosIndex.vue')
const PerfilIndex = () => import('@/components/perfil/PerfilIndex.vue')

/* Contenido Curricular */
const ContenidoCurricularIndex = () => import('@/components/contenido-curricular/ContenidoCurricularIndex.vue')



const routes = [
    {
        name: "login",
        path: "/login",
        component: Login,
        meta: {
            middleware: "guest",
            title: `Iniciar Sesión`
        }
    },
    {
        name: "register",
        path: "/register",
        component: Register,
        meta: {
            middleware: "guest",
            title: `Register`
        }
    },
    {
        name: "olvidar-password",
        path: "/olvidar-password",
        component: OlvidarPassword,
        meta: {
            middleware: "guest",
            title: `Olvidar Contraseña`
        }
    },
    {
        name: 'resetear-password',
        path: '/resetear-password/:token',
        component: RestablecerPassword,
        props: route => ({
            token: route.params.token,
            email: route.query.email
        }),
        meta: {
            middleware: "guest",
            title: `Restablecer Contraseña`
        }
    },

    {
        path: "/",
        component: DahboardLayout,
        meta: {
            middleware: "auth"
        },
        children: [
            {
                name: "dashboard",
                path: '/',
                component: Dashboard,
                meta: {
                    title: `Dashboard`
                }
            },
            {
                name: "roles",
                path: "/roles",
                component: RolesIndex,
                meta: {
                    title: "Gestión de Roles"
                }
            },
            {
                path: "/usuarios",
                name: "usuarios",
                component: UsuariosIndex,
                meta: {
                    title: "Gestión de Usuarios",
                }
            },
            {
                name: "perfil",
                path: "/perfil",
                component: PerfilIndex,
                meta: {
                    title: "Perfil de Usuario"
                }
            },
            {
                name: "contenido-curricular",
                path: "/contenido-curricular",
                component: ContenidoCurricularIndex,
                meta: {
                    title: "Gestión de Contenido Curricular",
                    permission: "contenido-curricular"
                }
            }
        ]
    }
]

const router = createRouter({
    history: createWebHistory(),
    routes, // short for `routes: routes`
})

router.beforeEach(async (to, from, next) => {
    document.title = to.meta.title
    await store.dispatch('resetEstados')
    if (to.meta.middleware == "guest") {
        if (store.state.auth.authenticated) {
            next({ name: "dashboard" })
        }
        next()
    } else {
        if (store.state.auth.authenticated) {
            next()
        } else {
            next({ name: "login" })
        }
    }
})

export default router
<template>
    <div>
        <header class="navbar sticky-top bg-white flex-md-nowrap p-0 shadow">
            <router-link class="navbar-brand col-md-3 col-lg-2 me-0 px-3" to="/">
                <img src="/images/logo.png" alt="" class="img-fluid">
            </router-link>
            <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        </header>

        <div class="container-fluid">
            <div class="row">
                <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar collapse">
                    <div class="d-flex flex-column p-4 h-100">
                        <ul class="nav nav-pills flex-column mb-auto">
                            <li class="nav-item" v-if="can('contenido-curricular')">
                                <router-link to="/contenido-curricular" class="nav-link" active-class="active">
                                    <i class="bi bi-card-list me-2"></i>
                                    Contenido Curricular
                                </router-link>
                            </li>
                            <li class="nav-item" v-if="can('roles')">
                                <router-link to="/roles" class="nav-link" active-class="active">
                                    <i class="bi bi-person-lock me-2"></i>
                                    Roles
                                </router-link>
                            </li>
                            <li class="nav-item" v-if="can('usuarios')">
                                <router-link to="/usuarios" class="nav-link" active-class="active">
                                    <i class="bi bi-people me-2"></i>
                                    Usuarios
                                </router-link>
                            </li>
                        </ul>
                        <hr>

                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center link-dark text-decoration-none dropdown-toggle"
                                id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false">
                                <strong>{{ user.name }}</strong>
                            </a>
                            <ul class="dropdown-menu text-small shadow" aria-labelledby="dropdownUser2" style="">
                                <li>
                                    <router-link to="/perfil" class="dropdown-item">
                                        <i class="bi bi-person"></i>
                                        Perfil
                                    </router-link>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0)" @click="logout">
                                        <i class="bi bi-door-open"></i>
                                        Cerrar Sesión</a>
                                </li>
                            </ul>
                        </div>

                    </div>
                </nav>

                <main class="col-md-9 ms-sm-auto col-lg-10 pt-4 px-md-4">
                    <router-view></router-view>
                </main>
            </div>
        </div>
    </div>
</template>

<script>
import { can } from '@/helpers/permisos'
import { mapActions } from 'vuex'
export default {
    name: "default-layout",
    computed: {
        can() {
            return can
        }
    },
    data() {
        return {
            user: this.$store.state.auth.user
        }
    },
    methods: {
        ...mapActions({
            signOut: "auth/logout"
        }),
        async logout() {
            await axios.post('/logout').then(({ data }) => {
                this.signOut()
                this.$router.push({ name: "login" })
            })
        }
    }
}
</script>
<style>
.img-fluid {
    max-height: 70px;
}
.navbar-brand {
    background-color: white;
}
</style>

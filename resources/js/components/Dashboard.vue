<template>

    <h2 class="fw-bold">Bienvenido</h2>
    <p class="mb-0">Has iniciado sesión como <b>{{ user.email }}</b></p>

</template>

<script>
export default {
    name: "dashboard",
    data() {
        return {
            user: this.$store.state.auth.user
        }
    }
}
</script>
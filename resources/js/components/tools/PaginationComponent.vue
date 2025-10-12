<template>
    <div class="btn-toolbar justify-content-end my-3" v-if="totalPaginas > 1">
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <li class="page-item" @click="anteriorPagina" v-if="paginaActual !== 1"><a class="page-link"
                        href="#">Anterior</a></li>
                <li class="page-item" v-for="pagina in totalPaginas"
                    v-bind:class="[pagina === paginaActiva ? 'active' : '']" @click="irPagina(pagina)"><a
                        class="page-link" href="#">{{ pagina }}</a></li>
                <li class="page-item" @click="siguientePagina" v-if="paginaActual !== totalPaginas"><a class="page-link"
                        href="#">Siguiente</a></li>
            </ul>
        </nav>
    </div>
</template>

<script>
export default {
    props: {
        paginaActual: {
            type: Number,
            required: true
        },
        totalPaginas: {
            type: Number,
            required: true
        }
    },
    computed: {
        paginaActiva() {
            return this.paginaActual
        },
    },
    methods: {
        irPagina(pagina) {
            this.$emit('cambiar-pagina-actual', pagina);
        },
        siguientePagina() {
            if (this.paginaActual < this.totalPaginas) {
                this.$emit('cambiar-pagina', this.paginaActual + 1);
            }
        },
        anteriorPagina() {
            if (this.paginaActual > 1) {
                this.$emit('cambiar-pagina', this.paginaActual - 1);
            }
        }
    }
};
</script>
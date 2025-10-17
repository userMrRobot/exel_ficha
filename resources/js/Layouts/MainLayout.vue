<template>
    <div class="w-2/3 mx-auto">

        <navigation></navigation>
        <!-- Navigation Links -->
<!--        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex justify-center">-->

<!--        </div>-->


        <slot/>
    </div>
</template>
<script>
import {Link} from "@inertiajs/vue3";
import Navigation from "@/Components/Navigation.vue";

export default {
    name: "MainLayout",
    components: {Link, Navigation},

    data() {
        return {}
    },

    methods: {}
}
</script>


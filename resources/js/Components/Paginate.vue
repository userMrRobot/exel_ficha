<template>
    <div class="">

        <div class="flex items-center justify-between border-t border-white/10 px-4 py-3 sm:px-6">

            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">

                <div>
                    <nav aria-label="Pagination" class="isolate inline-flex -space-x-px rounded-md">
<
                        <!-- Current: "z-10 text-white focus-visible:outline-2 focus-visible:outline-offset-2 bg-indigo-500 focus-visible:outline-indigo-500", Default: "inset-ring focus:outline-offset-0 text-gray-200 inset-ring-gray-700 hover:bg-white/5" -->
                        <template v-for="link in meta.links">
                            <Link v-if="link.url" :href="link.url"
                               :class="['relative inline-flex items-center px-4 py-2 text-sm font-bold',link.active
                                ? 'z-10 text-white focus-visible:outline-2 focus-visible:outline-offset-2 bg-indigo-500 focus-visible:outline-indigo-500'
                                : 'inset-ring focus:outline-offset-0 text-black-500 inset-ring-gray-700 hover:bg-white/5']"
                               v-html="link.label">
                            </Link>
                        </template>



                    </nav>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: "Paginate",

    props: [
        "meta"
    ],

    methods: {

    },

    components: {
        Link
    }




}
</script>


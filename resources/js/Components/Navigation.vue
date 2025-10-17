<template>

    <div class="mb-3 ">
        <!-- Include this script tag or install `@tailwindplus/elements` via npm: -->
        <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script> -->
        <nav class="relative  bg-gray-800  after:pointer-events-none after:absolute after:inset-x-0 after:bottom-0 after:h-px after:bg-white/10">
            <div class="mx-auto max-w-7xl px-2 sm:px-6 lg:px-8">
                <div class="relative flex h-16 items-center justify-between">

                    <div class="flex flex-1 items-center justify-center">

                        <div class="hidden sm:ml-6 sm:block">
                            <div class="flex space-x-4">
                                <Link :class="['rounded-md px-3 py-2 text-sm font-medium', $page.component === 'Project/Import'
                                ? 'bg-gray-950/50 text-white' :'text-gray-300 hover:bg-white/5 hover:text-white']" :href="route('project.import')">Import</Link>
                                <Link :class="['rounded-md px-3 py-2 text-sm font-medium', $page.component === 'Project/Index'
                                ? 'bg-gray-950/50 text-white' :'text-gray-300 hover:bg-white/5 hover:text-white']" :href="route('project.index')">Project</Link>
                                <Link :class="['rounded-md px-3 py-2 text-sm font-medium', $page.component === 'Task/Index'
                                ? 'bg-gray-950/50 text-white' :'text-gray-300 hover:bg-white/5 hover:text-white']" :href="route('task.index')">Tasks</Link>
                                <Link :class="['rounded-md px-3 py-2 text-sm font-medium', $page.component === 'Message/Index'
                                ? 'bg-gray-950/50 text-white' :'text-gray-300 hover:bg-white/5 hover:text-white']" :href="route('message.index')">Message</Link>

                                <Link :class="['rounded-md px-3 py-2 text-sm font-medium', $page.component === 'Bitrix24/Index'
                                ? 'bg-gray-950/50 text-white' :'text-gray-300 hover:bg-white/5 hover:text-white']" :href="route('bitrix.index')">Bitrix</Link>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </nav>
    </div>

</template>
<script>

import {Link} from "@inertiajs/vue3";
export default {
    name: "Navigation",

    components: {Link},
}
</script>



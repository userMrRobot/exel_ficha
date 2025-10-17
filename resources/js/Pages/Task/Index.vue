<template>
<div class="">


    <table v-if="tasks" class="table-auto text-lg w-full text-center">
        <thead class="bg-lime-600">
        <tr>
            <th>Пользователь</th>
            <th>Имя файла</th>
            <th>Путь к файлу</th>
            <th>В каком статусе обработка</th>
            <th>Действие</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="task in tasks.data">
            <td>{{ task.user.name }}</td>
            <td>{{ task.file.title }}</td>
            <td>{{ task.file.path }}</td>
            <td>{{ task.status }}</td>
            <td v-if="task.failed_rows_count > 0">
                <Link class="block w-32 p-1 bg-lime-500 text-center border rounded-full my-3
                             hover:text-white hover:bg-yellow-500 cursor-pointer"
                    :href="route('task.failed_rows', task.id)">Ошибки</Link>
            </td>
        </tr>

        </tbody>
    </table>

    <paginate :meta="tasks.meta"></paginate>
</div>
</template>
<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Link} from "@inertiajs/vue3";
import Paginate from "@/Components/Paginate.vue";

export default {
    name: "Task Index",
    layout:
    MainLayout
    ,

    components: {
        Paginate,
        Link
    },

    props: [
        'tasks',
        'meta'

    ],
    data() {
        return {}
    },

    methods: {


    },
}
</script>


<template>
    <div class="">
    <div class="block w-32 p-3 bg-lime-500 text-center border rounded-full my-3
    hover:text-white hover:bg-yellow-500 cursor-pointer">
    <Link :href="route('task.index')">Назад</Link>
    </div>
    <table v-if="failedRows" class="table-auto text-lg w-full text-center">
        <thead class="bg-lime-600">
        <tr>
<!--            <th>id</th>-->
            <th>key</th>
            <th>message</th>
            <th>row</th>
            <th>task_id</th>
            <th>created_at</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="failedRow in failedRows.data">
<!--            <td>{{failedRow.id}}</td>-->
            <td>{{failedRow.key}}</td>
            <td>{{failedRow.message}}</td>
            <td>{{failedRow.row}}</td>
            <td>{{failedRow.task_id}}</td>
            <td>{{failedRow.created_at}}</td>
        </tr>

        </tbody>
    </table>
        <div class="">
            <Paginate :meta="failedRows.meta"></Paginate>
        </div>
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
        'failedRows'
    ],
    data() {
        return {}
    },

    methods: {},
}
</script>


<template>
<div class="">
    Project Index

    <div v-if="projects" class="overflow-x-auto whitespace-nowrap">
        <table class="min-w-full text-base border-collapse">
            <thead class="bg-lime-600 text-white">
            <tr>
                <th class="p-2 border">Type</th>
                <th class="p-2 border">Title</th>
                <th class="p-2 border">Created<br>Project</th>
                <th class="p-2 border">Finish<br>Project</th>
                <th class="p-2 border">Contract<br>Signing</th>
                <th class="p-2 border">Is<br>Chain</th>
                <th class="p-2 border">Has<br>Outsource</th>
                <th class="p-2 border">Has<br>Investors</th>
                <th class="p-2 border">Is<br>Finished</th>
                <th class="p-2 border">Count<br>Workers</th>
                <th class="p-2 border">Count<br>Services</th>
                <th class="p-2 border">Payment<br>1st Step</th>
                <th class="p-2 border">Payment<br>2nd Step</th>
                <th class="p-2 border">Payment<br>3rd Step</th>
                <th class="p-2 border">Payment<br>4th Step</th>
                <th class="p-2 border">Comment</th>
                <th class="p-2 border">Effection<br>Value</th>
                <th class="p-2 border">Created<br>At</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="project in projects.data" class="hover:bg-gray-50">
                <td class="p-2 border">{{project.type.title}}</td>
                <td class="p-2 border">{{project.title}}</td>
                <td class="p-2 border">{{project.created_at_project}}</td>
                <td class="p-2 border">{{project.finish_at_project}}</td>
                <td class="p-2 border">{{project.contract_signing}}</td>
                <td class="p-2 border">{{project.is_chain}}</td>
                <td class="p-2 border">{{project.has_outsource}}</td>
                <td class="p-2 border">{{project.has_investors}}</td>
                <td class="p-2 border">{{project.is_finished}}</td>
                <td class="p-2 border">{{project.count_workers}}</td>
                <td class="p-2 border">{{project.count_services}}</td>
                <td class="p-2 border">{{project.payment_first_step}}</td>
                <td class="p-2 border">{{project.payment_second_step}}</td>
                <td class="p-2 border">{{project.payment_third_step}}</td>
                <td class="p-2 border">{{project.payment_fourth_step}}</td>
                <td class="p-2 border">{{project.comment}}</td>
                <td class="p-2 border">{{project.effection_value}}</td>
                <td class="p-2 border">{{project.created_at}}</td>
            </tr>
            </tbody>
        </table>
    </div>

    <paginate :meta="projects.meta"></paginate>
</div>
</template>
<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import Paginate from "@/Components/Paginate.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Project Import",
    components: {
        Link,
        Paginate
    },
    layout:
        MainLayout
    ,
    props: ['projects']

    ,

    data(){
        return{

        }
    },

    methods: {

    },
}
</script>

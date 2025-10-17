<template>
<div class="flex justify-center">
    <div class="mt-3 mr-2">

        <input class="w-16 rounded-full" type="number" min="1" max="2" v-model="type">
    </div>
    <div class="mt-3">
        <input @change="getFile" type="file" ref="file" class="hidden">
        <a @click.prevent="selectFile" class="block w-32 bg-green-600 text-white border rounded-full py-2 px-2
                    hover:text-black hover:bg-green-300" href="#">Выбрать файл</a>
    </div>

    <div v-if="file" class="mt-3">

        <a @click.prevent="uploadFile" class="block w-60 bg-sky-600 text-white border rounded-full py-2 px-2
                    hover:text-black hover:bg-sky-300" href="#">Загрузить файл</a>
    </div>
</div>

    <div v-if="errors" class="">
        <p v-for="error in errors" class=" text-xs text-red-700">{{error}}</p>
    </div>
</template>
<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import {Link} from "@inertiajs/vue3";

export default {
    name: "Project Import",

    layout:
        MainLayout
    ,
    components: {
        Link
    },
    data(){
        return{
            file: null,
            type: 1,
        }
    },

    props:[
        'errors'
    ],

    methods: {
        //метод выбора файла при нажатии
        selectFile(){
            this.$refs.file.click()

        },

        getFile(e){
            this.file= e.target.files[0]


        },
        uploadFile(){
            const formData = new FormData
            formData.append('file', this.file)
            formData.append('type', this.type)
            this.$inertia.post('/projects/import', formData)
            this.file = null
        }

    },
}
</script>

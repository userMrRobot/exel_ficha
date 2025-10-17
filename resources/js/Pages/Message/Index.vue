<template>
    <div class="">

        <div class="flex justify-center">


            <div class="mt-3 mr-2">
            <textarea v-model="message" type="text"
                      class="rounded-full w-68" placeholder="Введите сообщение"></textarea>
            </div>
            <div class="mt-3">
                <a @click.prevent="getMessage" class="block w-32 bg-sky-600 text-white border rounded-full py-2 px-2
                    hover:text-black hover:bg-sky-300" href="#">Отправить</a>
            </div>
        </div>
        <div v-if="messages" v-for="message in messages" class="flex justify-between mt-3 mb-8 mr-6">
            <p>ID: {{ message.id }}</p>
            <p>Message: {{ message.message }}</p>
            <p class="border-b-2">{{ message.time }}</p>
        </div>
    </div>
    <div v-if="errors" class="">
        <p v-for="error in errors" class=" text-xs text-red-700">{{ error }}</p>
    </div>
</template>
<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import Paginate from "@/Components/Paginate.vue";
import {Link} from "@inertiajs/vue3";
import axios from "axios";

export default {
    name: "MessageIndex",
    props: [
        'messages'
    ],

    data() {
        return {
            message: '',
            errors: ''
        }
    },

    created() {

        window.Echo.channel('store_message')
            .listen('.store_message', res => {
                this.messages.unshift(res.message);
            })
    },

    methods: {
        getMessage() {
            axios.post('/messages', {message: this.message})
                .then(r => {
                    this.messages.unshift(r.data)
                    this.message = ''
                })
                .catch(e => {
                    this.errors = e.response.data.errors

                })

        }
    },
    components: {
        Link

    },


    // mounted() {
    //     console.log(window.Echo)
    // },

    layout:
    MainLayout
    ,
}
</script>



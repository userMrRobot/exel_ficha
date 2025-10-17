<template>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-md w-full max-w-md p-6">

            <!-- Заголовок -->
            <h1 class="text-2xl font-bold text-center mb-6">Оставьте заявку</h1>

            <!-- Уведомление об успехе -->
            <div v-if="successMessage" class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ successMessage }}
            </div>

            <!-- Уведомление об ошибке -->
            <div v-if="errorMessage" class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ errorMessage }}
            </div>

            <!-- Форма -->
            <form @submit.prevent="submitForm">

                <!-- Имя -->
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Имя *</label>
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        class="w-full p-2 border border-gray-300 rounded"
                    >
                    <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name }}</p>
                </div>

                <!-- Телефон -->
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Телефон *</label>
                    <input
                        v-model="form.phone"
                        type="tel"
                        required
                        class="w-full p-2 border border-gray-300 rounded"
                    >
                    <p v-if="errors.phone" class="text-red-500 text-sm mt-1">{{ errors.phone }}</p>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-700 mb-2">Email</label>
                    <input
                        v-model="form.email"
                        type="email"
                        class="w-full p-2 border border-gray-300 rounded"
                    >
                    <p v-if="errors.email" class="text-red-500 text-sm mt-1">{{ errors.email }}</p>
                </div>

                <!-- Комментарий -->
                <div class="mb-6">
                    <label class="block text-gray-700 mb-2">Комментарий</label>
                    <textarea
                        v-model="form.comment"
                        rows="3"
                        class="w-full p-2 border border-gray-300 rounded"
                    ></textarea>
                    <p v-if="errors.comment" class="text-red-500 text-sm mt-1">{{ errors.comment }}</p>
                </div>

                <!-- Кнопка -->
                <button
                    type="submit"
                    :disabled="loading"
                    class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600 disabled:bg-gray-400"
                >
                    {{ loading ? 'Отправка...' : 'Отправить' }}
                </button>

            </form>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import Paginate from "@/Components/Paginate.vue";
import {Link} from "@inertiajs/vue3";
import axios from "axios";

export default {
    name: "BitrixIndex",

    layout: MainLayout,

    data() {
        return {
            form: {
                name: '',
                phone: '',
                email: '',
                comment: ''
            },
            errors: {},
            loading: false,
            successMessage: '',
            errorMessage: ''
        }
    },
    methods: {
        submitForm() {
            this.loading = true
            this.errors = {}
            this.successMessage = ''
            this.errorMessage = ''

            // Отправка формы через Inertia
            this.$inertia.post('/bitrix', this.form, {
                onSuccess: () => {
                    this.successMessage = 'Заявка отправлена успешно!'
                    this.form = {name: '', phone: '', email: '', comment: ''}
                },
                onError: (errors) => {
                    this.errors = errors
                    this.errorMessage = 'Ошибка при отправке формы'
                },
                onFinish: () => {
                    this.loading = false
                }
            })
        }
    }


}
</script>





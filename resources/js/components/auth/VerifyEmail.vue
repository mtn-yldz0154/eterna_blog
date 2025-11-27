<template>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 px-4">
        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Email Doğrulama
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Mailinize gelen 6 haneli doğrulama kodunu giriniz
                </p>
            </div>
            
            <form class="mt-8 space-y-6" @submit.prevent="handleVerify">
                <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    {{ error }}
                </div>
                
                <div v-if="success" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                    {{ success }}
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                            Doğrulama Kodu
                        </label>
                        <input
                            id="code"
                            v-model="form.code"
                            type="text"
                            maxlength="6"
                            required
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm text-center text-2xl tracking-widest"
                            placeholder="000000"
                            @input="form.code = form.code.replace(/\D/g, '')"
                        />
                    </div>
                </div>

                <div class="space-y-3">
                    <button
                        type="submit"
                        :disabled="loading"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition duration-150"
                    >
                        <span v-if="!loading">Doğrula</span>
                        <span v-else class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Doğrulanıyor...
                        </span>
                    </button>
                    
                    <button
                        type="button"
                        @click="resendCode"
                        :disabled="resending || loading"
                        class="w-full flex justify-center py-2 px-4 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition duration-150"
                    >
                        <span v-if="!resending">Kodu Tekrar Gönder</span>
                        <span v-else>Gönderiliyor...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { authService } from '../../services/authService';
import alertify from 'alertifyjs';

const router = useRouter();
const route = useRoute();

const form = ref({
    code: '',
});

const loading = ref(false);
const resending = ref(false);
const error = ref('');
const success = ref('');

const userToken = ref('');

onMounted(() => {
    // URL'den userToken al
    userToken.value = route.query.userToken || '';
    
    if (!userToken.value) {
        alertify.error('Geçersiz istek');
        router.push('/login');
    }
});

const handleVerify = async () => {
    error.value = '';
    success.value = '';
    loading.value = true;

    try {
        const response = await authService.verifyEmail(userToken.value, form.value.code);
        
        if (response.success) {
            alertify.success('Email başarıyla doğrulandı');
            router.push('/');
        } else {
            error.value = response.message || 'Doğrulama başarısız';
        }
    } catch (err) {
        error.value = err.response?.data?.message || err.message || 'Bir hata oluştu';
    } finally {
        loading.value = false;
    }
};

const resendCode = async () => {
    resending.value = true;
    error.value = '';
    success.value = '';

    try {
        const response = await authService.sendVerificationCode(userToken.value);
        if (response.success) {
            success.value = 'Doğrulama kodu tekrar gönderildi';
            alertify.success('Doğrulama kodu tekrar gönderildi');
        }
    } catch (err) {
        error.value = err.response?.data?.message || err.message || 'Kod gönderilemedi';
    } finally {
        resending.value = false;
    }
};
</script>





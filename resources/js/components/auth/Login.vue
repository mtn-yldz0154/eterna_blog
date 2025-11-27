<template>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 px-4">
        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Blog'a Giriş Yap
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Hesabınız yok mu?
                    <router-link to="/register" class="font-medium text-indigo-600 hover:text-indigo-500">
                        Kayıt ol
                    </router-link>
                </p>
            </div>
            
            <form class="mt-8 space-y-6" @submit.prevent="handleLogin">
                <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    {{ error }}
                </div>
                
                <div class="space-y-4">
                    <div>
                        <label for="emailOrPhone" class="block text-sm font-medium text-gray-700 mb-2">
                            Email veya Telefon
                        </label>
                        <input
                            id="emailOrPhone"
                            v-model="form.emailOrPhone"
                            type="text"
                            required
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                            placeholder="ornek@email.com veya +905551234567"
                        />
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Şifre
                        </label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm"
                            placeholder="Şifrenizi giriniz"
                        />
                    </div>
                </div>

                <div>
                    <button
                        type="submit"
                        :disabled="loading"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition duration-150"
                    >
                        <span v-if="!loading">Giriş Yap</span>
                        <span v-else class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Giriş yapılıyor...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { authService } from '../../services/authService';
import alertify from 'alertifyjs';

const router = useRouter();

const form = ref({
    emailOrPhone: '',
    password: '',
});

const loading = ref(false);
const error = ref('');

const handleLogin = async () => {
    error.value = '';
    loading.value = true;

    try {
        const response = await authService.login(form.value.emailOrPhone, form.value.password);
        
        if (response.success) {
            router.push('/');
        } else {
            // Eğer doğrulama gerekiyorsa
            if (response.data?.requiresVerification) {
                alertify.error('Lütfen mailinize gelen doğrulama kodunu giriniz');
                router.push(`/verify-email?userToken=${response.data.userToken}`);
                return;
            }
            
            // Eğer admin onayı gerekiyorsa
            if (response.data?.requiresAdminApproval) {
                alertify.warning('Admin onaylanması gerekir. Onaylandığınızda mail bildirimi alacaksınız');
                error.value = response.message || 'Admin onayı bekleniyor';
                return;
            }
            
            error.value = response.message || 'Giriş başarısız';
        }
    } catch (err) {
        error.value = err.response?.data?.message || err.message || 'Bir hata oluştu';
    } finally {
        loading.value = false;
    }
};
</script>


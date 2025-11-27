<template>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-50 to-pink-100 px-4 py-12">
        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Yeni Hesap Oluştur
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Zaten hesabınız var mı?
                    <router-link to="/login" class="font-medium text-indigo-600 hover:text-indigo-500">
                        Giriş yap
                    </router-link>
                </p>
            </div>
            
            <form class="mt-8 space-y-6" @submit.prevent="handleRegister">
                <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                    {{ error }}
                </div>
                
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Ad <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="name"
                                v-model="form.name"
                                type="text"
                                required
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="Adınız"
                            />
                        </div>
                        
                        <div>
                            <label for="lastName" class="block text-sm font-medium text-gray-700 mb-2">
                                Soyad
                            </label>
                            <input
                                id="lastName"
                                v-model="form.lastName"
                                type="text"
                                class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                                placeholder="Soyadınız"
                            />
                        </div>
                    </div>
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="email"
                            v-model="form.email"
                            type="email"
                            required
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            placeholder="ornek@email.com"
                        />
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Telefon
                        </label>
                        <input
                            id="phone"
                            v-model="form.phone"
                            type="tel"
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            placeholder="+905551234567"
                        />
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">
                            Hesap Tipi <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer transition hover:bg-gray-50" :class="form.userType === 'user' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300'">
                                <input
                                    type="radio"
                                    v-model="form.userType"
                                    value="user"
                                    class="sr-only"
                                    required
                                />
                                <div class="flex-1">
                                    <div class="font-medium text-gray-900">Kullanıcı</div>
                                    <div class="text-sm text-gray-500">Hemen aktif olur</div>
                                </div>
                                <svg v-if="form.userType === 'user'" class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </label>
                            
                            <label class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer transition hover:bg-gray-50" :class="form.userType === 'writer' ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300'">
                                <input
                                    type="radio"
                                    v-model="form.userType"
                                    value="writer"
                                    class="sr-only"
                                    required
                                />
                                <div class="flex-1">
                                    <div class="font-medium text-gray-900">Yazar</div>
                                    <div class="text-sm text-gray-500">Admin onayı gerekir</div>
                                </div>
                                <svg v-if="form.userType === 'writer'" class="w-5 h-5 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Şifre <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            minlength="6"
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            placeholder="En az 6 karakter"
                        />
                    </div>
                    
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Şifre Tekrar <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            required
                            minlength="6"
                            class="appearance-none relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                            placeholder="Şifrenizi tekrar giriniz"
                        />
                    </div>
                </div>

                <div>
                    <button
                        type="submit"
                        :disabled="loading"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 disabled:cursor-not-allowed transition duration-150"
                    >
                        <span v-if="!loading">Kayıt Ol</span>
                        <span v-else class="flex items-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Kayıt yapılıyor...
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
    name: '',
    lastName: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    userType: 'user', // 'writer' veya 'user'
});

const loading = ref(false);
const error = ref('');

const handleRegister = async () => {
    error.value = '';
    
    if (form.value.password !== form.value.password_confirmation) {
        error.value = 'Şifreler eşleşmiyor';
        return;
    }
    
    loading.value = true;

    try {
        const response = await authService.register(form.value);
        
        if (response.success) {
            // Eğer doğrulama gerekiyorsa
            if (response.data?.requiresVerification) {
                alertify.success('Kayıt başarılı. Lütfen mailinize gelen doğrulama kodunu giriniz');
                router.push(`/verify-email?userToken=${response.data.user.userToken}`);
            } else {
                router.push('/');
            }
        } else {
            error.value = response.message || 'Kayıt başarısız';
        }
    } catch (err) {
        const errorMessage = err.response?.data?.message || err.response?.data?.error || err.message || 'Bir hata oluştu';
        error.value = errorMessage;
    } finally {
        loading.value = false;
    }
};
</script>


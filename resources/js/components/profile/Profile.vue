<template>
    <div class="min-h-screen bg-gray-50">
        <Header />
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="bg-white rounded-lg shadow-sm p-8">
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Hesabım</h1>
                    <p class="mt-2 text-gray-600">Profil bilgilerinizi düzenleyin</p>
                </div>

                <form @submit.prevent="handleSubmit" class="space-y-6">
                    <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                        {{ error }}
                    </div>

                    <div v-if="success" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                        {{ success }}
                    </div>

                    <!-- Profil Fotoğrafı -->
                    <div class="flex flex-col items-center mb-8">
                        <div class="relative group">
                            <div class="w-32 h-32 rounded-full overflow-hidden border-4 border-indigo-200 bg-gray-100 flex items-center justify-center">
                                <img
                                    v-if="profileImageUrl && profileImageUrl !== '/storage/default.png'"
                                    :src="profileImageUrl"
                                    alt="Profil Fotoğrafı"
                                    class="w-full h-full object-cover"
                                />
                                <svg
                                    v-else
                                    class="w-16 h-16 text-gray-400"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <label class="absolute bottom-0 right-0 bg-indigo-600 text-white rounded-full p-3 cursor-pointer hover:bg-indigo-700 transition shadow-lg group-hover:scale-110">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <input
                                    type="file"
                                    ref="fileInput"
                                    @change="handleFileChange"
                                    accept="image/*"
                                    class="hidden"
                                />
                            </label>
                        </div>
                        <p class="mt-3 text-sm text-gray-500">Fotoğrafı değiştirmek için kamera ikonuna tıklayın</p>
                    </div>

                    <!-- Form Alanları -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ad</label>
                            <input
                                v-model="form.name"
                                type="text"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Soyad</label>
                            <input
                                v-model="form.lastName"
                                type="text"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kullanıcı Adı</label>
                            <input
                                v-model="form.username"
                                type="text"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                            <input
                                v-model="form.phone"
                                type="text"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input
                                v-model="form.email"
                                type="email"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            />
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                        <router-link
                            to="/"
                            class="px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                        >
                            İptal
                        </router-link>
                        <button
                            type="submit"
                            :disabled="loading"
                            class="px-6 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span v-if="!loading">Kaydet</span>
                            <span v-else class="flex items-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Kaydediliyor...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { authService } from '../../services/authService';
import Header from '../layout/Header.vue';
import alertify from 'alertifyjs';

const router = useRouter();

const fileInput = ref(null);
const loading = ref(false);
const error = ref('');
const success = ref('');
const selectedFile = ref(null);

const user = computed(() => authService.getUser());

const form = ref({
    name: '',
    lastName: '',
    username: '',
    email: '',
    phone: '',
});

const profileImageUrl = computed(() => {
    if (selectedFile.value) {
        return URL.createObjectURL(selectedFile.value);
    }
    if (user.value?.pp) {
        return `/storage/${user.value.pp}`;
    }
    return '/storage/default.png';
});

onMounted(() => {
    if (!user.value) {
        router.push('/login');
        return;
    }
    
    form.value = {
        name: user.value.name || '',
        lastName: user.value.lastName || '',
        username: user.value.username || '',
        email: user.value.email || '',
        phone: user.value.phone || '',
    };
});

const handleFileChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        if (file.size > 2 * 1024 * 1024) {
            alertify.error('Dosya boyutu 2MB\'dan küçük olmalıdır');
            return;
        }
        selectedFile.value = file;
    }
};

const handleSubmit = async () => {
    error.value = '';
    success.value = '';
    loading.value = true;

    try {
        // Önce profil fotoğrafını güncelle
        if (selectedFile.value) {
            const pictureResponse = await authService.updateProfilePicture(selectedFile.value);
            if (!pictureResponse.success) {
                error.value = 'Profil fotoğrafı güncellenemedi';
                loading.value = false;
                return;
            }
        }

        // Sonra diğer bilgileri güncelle
        const response = await authService.updateProfile(form.value);
        
        if (response.success) {
            success.value = 'Profil başarıyla güncellendi';
            alertify.success('Profil başarıyla güncellendi');
            // localStorage'ı güncelle
            localStorage.setItem('auth_user', JSON.stringify(response.data));
            setTimeout(() => {
                router.push('/');
            }, 1000);
        } else {
            error.value = response.message || 'Profil güncellenemedi';
        }
    } catch (err) {
        error.value = err.response?.data?.message || err.message || 'Bir hata oluştu';
        alertify.error(error.value);
    } finally {
        loading.value = false;
    }
};
</script>


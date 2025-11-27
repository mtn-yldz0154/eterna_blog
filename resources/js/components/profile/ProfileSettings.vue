<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto" @click.self="close">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" @click="close"></div>

            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium leading-6 text-gray-900">Hesabım</h3>
                        <button @click="close" class="text-gray-400 hover:text-gray-500">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <form @submit.prevent="handleSubmit" class="space-y-4">
                        <div v-if="error" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
                            {{ error }}
                        </div>

                        <div v-if="success" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
                            {{ success }}
                        </div>

                        <!-- Profil Fotoğrafı -->
                        <div class="flex flex-col items-center mb-6">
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
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ad</label>
                                <input
                                    v-model="form.name"
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Soyad</label>
                                <input
                                    v-model="form.lastName"
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kullanıcı Adı</label>
                                <input
                                    v-model="form.username"
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input
                                    v-model="form.email"
                                    type="email"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Telefon</label>
                                <input
                                    v-model="form.phone"
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                />
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3 pt-4">
                            <button
                                type="button"
                                @click="close"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50"
                            >
                                İptal
                            </button>
                            <button
                                type="submit"
                                :disabled="loading"
                                class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 disabled:opacity-50"
                            >
                                <span v-if="!loading">Kaydet</span>
                                <span v-else>Kaydediliyor...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { authService } from '../../services/authService';
import alertify from 'alertifyjs';

const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false,
    },
    user: {
        type: Object,
        default: null,
    },
});

const emit = defineEmits(['close', 'updated']);

const fileInput = ref(null);
const loading = ref(false);
const error = ref('');
const success = ref('');
const selectedFile = ref(null);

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
    if (props.user?.pp) {
        return `/storage/${props.user.pp}`;
    }
    return '/storage/default.png';
});

watch(() => props.user, (newUser) => {
    if (newUser) {
        form.value = {
            name: newUser.name || '',
            lastName: newUser.lastName || '',
            username: newUser.username || '',
            email: newUser.email || '',
            phone: newUser.phone || '',
        };
    }
}, { immediate: true });

watch(() => props.isOpen, (isOpen) => {
    if (isOpen && props.user) {
        form.value = {
            name: props.user.name || '',
            lastName: props.user.lastName || '',
            username: props.user.username || '',
            email: props.user.email || '',
            phone: props.user.phone || '',
        };
        selectedFile.value = null;
        error.value = '';
        success.value = '';
    }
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
            emit('updated', response.data);
            setTimeout(() => {
                close();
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

const close = () => {
    emit('close');
};
</script>


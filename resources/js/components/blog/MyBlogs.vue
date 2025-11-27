<template>
    <div class="min-h-screen bg-gray-50">
        <Header />
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Bloglarım</h1>
                    <p class="mt-2 text-gray-600">Blog yazılarınızı yönetin</p>
                </div>
                <button
                    @click="openCreateModal"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium"
                >
                    + Yeni Blog
                </button>
            </div>

            <!-- Loading State -->
            <div v-if="loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                <p class="mt-2 text-gray-600">Yükleniyor...</p>
            </div>

            <!-- Empty State -->
            <div v-else-if="blogs.length === 0" class="text-center py-12 bg-white rounded-lg shadow">
                <p class="text-gray-500 text-lg mb-4">Henüz blog yazınız bulunmamaktadır.</p>
                <button
                    @click="openCreateModal"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700"
                >
                    İlk Blogunuzu Oluşturun
                </button>
            </div>

            <!-- Blog List -->
            <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="blog in blogs"
                    :key="blog.blogToken"
                    class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow"
                >
                    <div class="relative w-full h-48 overflow-hidden bg-gray-200">
                        <img
                            v-if="blog.blogImage"
                            :src="'/storage/' + blog.blogImage"
                            :alt="blog.blogTitle"
                            class="w-full h-full object-cover"
                            @error="handleImageError"
                        />
                        <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                            <svg class="w-16 h-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="absolute top-2 right-2">
                            <span
                                :class="[
                                    blog.status === 1
                                        ? 'bg-green-500'
                                        : blog.status === 0
                                        ? 'bg-yellow-500'
                                        : 'bg-gray-500',
                                    'px-2 py-1 text-xs text-white rounded-full'
                                ]"
                            >
                                {{ blog.status === 1 ? 'Yayında' : blog.status === 0 ? 'Taslak' : 'Arşiv' }}
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-1">{{ blog.blogTitle }}</h3>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ blog.blogContent }}</p>
                        <div class="flex flex-wrap gap-1 mb-4">
                            <span
                                v-for="category in blog.categories"
                                :key="category.categoryToken"
                                class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded"
                            >
                                {{ category.categoryName }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Oluşturulma: {{ formatDate(blog.created_at) }}</span>
                            </div>
                            <div v-if="blog.blogPublishedAt" class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>Yayın: {{ formatDate(blog.blogPublishedAt) }}</span>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button
                                @click="editBlog(blog)"
                                class="flex-1 px-3 py-2 text-sm font-medium text-indigo-600 hover:bg-indigo-50 rounded-md"
                            >
                                Düzenle
                            </button>
                            <button
                                v-if="blog.status === 0"
                                @click="publishBlog(blog.blogToken)"
                                :disabled="processing"
                                class="flex-1 px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50 rounded-md disabled:opacity-50"
                            >
                                Yayınla
                            </button>
                            <button
                                v-if="blog.status === 1"
                                @click="unpublishBlog(blog.blogToken)"
                                :disabled="processing"
                                class="flex-1 px-3 py-2 text-sm font-medium text-yellow-600 hover:bg-yellow-50 rounded-md disabled:opacity-50"
                            >
                                Taslağa Al
                            </button>
                            <button
                                @click="deleteBlog(blog.blogToken)"
                                :disabled="processing"
                                class="px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-md disabled:opacity-50"
                            >
                                Sil
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Blog Modal -->
        <div v-if="showCreateModal || showEditModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click.self="closeModal">
            <div class="relative top-10 mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ showEditModal ? 'Blog Düzenle' : 'Yeni Blog Oluştur' }}
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blog Başlığı *</label>
                            <input
                                v-model="blogForm.blogTitle"
                                type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Blog başlığını giriniz"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blog İçeriği *</label>
                            <textarea
                                v-model="blogForm.blogContent"
                                rows="8"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Blog içeriğini giriniz"
                            ></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blog Slug *</label>
                            <input
                                v-model="blogForm.blogSlug"
                                type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="blog-slug"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blog Resmi <span v-if="!showEditModal">*</span></label>
                            <!-- Mevcut Resim -->
                            <div v-if="showEditModal && currentImageUrl" class="mb-3">
                                <p class="text-sm text-gray-600 mb-2">Mevcut Resim:</p>
                                <div class="relative inline-block">
                                    <img
                                        :src="currentImageUrl"
                                        alt="Mevcut blog resmi"
                                        class="w-48 h-32 object-cover rounded-md border border-gray-300"
                                    />
                                    <button
                                        type="button"
                                        @click="removeCurrentImage"
                                        class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1 hover:bg-red-600"
                                        title="Resmi kaldır"
                                    >
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <!-- Yeni Resim Seç -->
                            <input
                                type="file"
                                ref="fileInput"
                                @change="handleImageChange"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <p v-if="showEditModal && !currentImageUrl && !blogForm.blogImage" class="mt-1 text-xs text-gray-500">
                                Yeni resim seçmediğiniz takdirde mevcut resim korunacaktır.
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategoriler *</label>
                            <div v-if="loadingCategories" class="text-sm text-gray-500">Kategoriler yükleniyor...</div>
                            <div v-else-if="categories.length === 0" class="text-sm text-red-500">
                                Henüz kategori bulunmamaktadır. Lütfen admin panelinden kategori ekleyin.
                            </div>
                            <div v-else class="flex flex-wrap gap-2">
                                <label
                                    v-for="category in categories"
                                    :key="category.categoryToken"
                                    class="flex items-center space-x-2 cursor-pointer"
                                >
                                    <input
                                        type="checkbox"
                                        :value="category.categoryToken"
                                        v-model="blogForm.categories"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                    />
                                    <span class="text-sm text-gray-700">{{ category.categoryName }}</span>
                                </label>
                            </div>
                            <p v-if="!loadingCategories && categories.length > 0 && blogForm.categories.length === 0" class="mt-1 text-xs text-red-500">
                                En az 1 kategori seçmelisiniz
                            </p>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button
                            @click="closeModal"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400"
                        >
                            İptal
                        </button>
                        <button
                            @click="saveBlog"
                            :disabled="processing || !isFormValid"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{ showEditModal ? 'Güncelle' : 'Oluştur' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { blogService } from '../../services/blogService';
import Header from '../layout/Header.vue';
import alertify from 'alertifyjs';

const loading = ref(false);
const loadingCategories = ref(false);
const processing = ref(false);
const blogs = ref([]);
const categories = ref([]);
const showCreateModal = ref(false);
const showEditModal = ref(false);
const editingBlog = ref(null);
const blogForm = ref({
    blogTitle: '',
    blogContent: '',
    blogSlug: '',
    blogImage: null,
    categories: [],
});

const currentImageUrl = computed(() => {
    // Yeni seçilen resim varsa göster
    if (blogForm.value.blogImage && blogForm.value.blogImage instanceof File) {
        return URL.createObjectURL(blogForm.value.blogImage);
    }
    // Mevcut resim varsa göster (düzenleme modunda)
    if (showEditModal.value && editingBlog.value && editingBlog.value.blogImage) {
        return '/storage/' + editingBlog.value.blogImage;
    }
    return null;
});

const isFormValid = computed(() => {
    return blogForm.value.blogTitle.trim() &&
           blogForm.value.blogContent.trim() &&
           blogForm.value.blogSlug.trim() &&
           blogForm.value.categories.length > 0 &&
           (showEditModal.value || blogForm.value.blogImage || (editingBlog.value && editingBlog.value.blogImage));
});

const loadBlogs = async () => {
    loading.value = true;
    try {
        const response = await blogService.getMyBlogs();
        if (response.success) {
            blogs.value = response.data;
        }
    } catch (error) {
        console.error('Bloglar yüklenemedi:', error);
        alertify.error('Bloglar yüklenemedi');
    } finally {
        loading.value = false;
    }
};

const loadCategories = async () => {
    loadingCategories.value = true;
    try {
        const response = await blogService.getCategories();
        if (response.success) {
            categories.value = response.data;
        } else {
            console.error('Kategoriler yüklenemedi:', response.message);
            alertify.error('Kategoriler yüklenemedi');
        }
    } catch (error) {
        console.error('Kategoriler yüklenemedi:', error);
        alertify.error('Kategoriler yüklenirken bir hata oluştu');
    } finally {
        loadingCategories.value = false;
    }
};

const resetBlogForm = () => {
    blogForm.value = {
        blogTitle: '',
        blogContent: '',
        blogSlug: '',
        blogImage: null,
        categories: [],
    };
    editingBlog.value = null;
};

const closeModal = () => {
    showCreateModal.value = false;
    showEditModal.value = false;
    resetBlogForm();
};

const handleImageError = (event) => {
    event.target.src = 'https://via.placeholder.com/400x300?text=Blog+Image';
};

const formatDate = (dateString) => {
    if (!dateString) return 'Tarih yok';
    const date = new Date(dateString);
    const now = new Date();
    
    // Tarihleri sadece gün bazında karşılaştır (saat bilgisini yok say)
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    const blogDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
    
    const diffTime = today - blogDate;
    const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) return 'Bugün';
    if (diffDays === 1) return 'Dün';
    if (diffDays < 7) return `${diffDays} gün önce`;
    if (diffDays < 30) return `${Math.floor(diffDays / 7)} hafta önce`;
    if (diffDays < 365) return `${Math.floor(diffDays / 30)} ay önce`;
    return date.toLocaleDateString('tr-TR', { day: 'numeric', month: 'long', year: 'numeric' });
};

const fileInput = ref(null);

const handleImageChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        blogForm.value.blogImage = file;
    }
};

const removeCurrentImage = () => {
    // Yeni resim seçilmediğini belirtmek için özel bir flag kullanabiliriz
    // veya blogImage'ı boş string yapabiliriz
    blogForm.value.blogImage = '';
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const openCreateModal = async () => {
    resetBlogForm();
    // Kategorileri yükle
    if (categories.value.length === 0) {
        await loadCategories();
    }
    showCreateModal.value = true;
};

const editBlog = async (blog) => {
    try {
        // Kategorileri yükle
        if (categories.value.length === 0) {
            await loadCategories();
        }

        const response = await blogService.getBlog(blog.blogToken);
        
        if (response.success) {
            editingBlog.value = response.data;
            // Kategorileri categoryToken array'ine dönüştür
            const categoryTokens = Array.isArray(response.data.categories) 
                ? response.data.categories.map(cat => typeof cat === 'string' ? cat : cat.categoryToken || cat)
                : [];
            
            blogForm.value = {
                blogTitle: response.data.blogTitle,
                blogContent: response.data.blogContent,
                blogSlug: response.data.blogSlug,
                blogImage: null,
                categories: categoryTokens,
            };
            showEditModal.value = true;
        }
    } catch (error) {
        console.error('Blog detayı yüklenemedi:', error);
        alertify.error('Blog detayı yüklenemedi');
    }
};

const saveBlog = async () => {
    if (!isFormValid.value) {
        alertify.error('Lütfen tüm gerekli alanları doldurun');
        return;
    }

    processing.value = true;
    try {
        // Form verilerini hazırla - TÜM alanları gönder
        const formData = {
            blogTitle: blogForm.value.blogTitle.trim(),
            blogContent: blogForm.value.blogContent.trim(),
            blogSlug: blogForm.value.blogSlug.trim(),
            categories: blogForm.value.categories || [],
        };

        // Yeni resim seçildiyse ekle (File instance ise)
        if (blogForm.value.blogImage && blogForm.value.blogImage instanceof File) {
            formData.blogImage = blogForm.value.blogImage;
        }

        const isEditMode = showEditModal.value;
        let response;
        if (isEditMode) {
            response = await blogService.updateBlog(editingBlog.value.blogToken, formData);
        } else {
            response = await blogService.createBlog(formData);
        }

        if (response.success) {
            await loadBlogs();
            closeModal();
            alertify.success(isEditMode ? 'Blog başarıyla güncellendi' : 'Blog başarıyla oluşturuldu');
        } else {
            console.error('İşlem başarısız:', response);
            alertify.error('İşlem başarısız: ' + (response.message || 'Bilinmeyen hata'));
        }
    } catch (error) {
        console.error('Blog kaydedilemedi:', error);
        console.error('Error response:', error.response);
        const errorMessage = error.response?.data?.message || error.message || 'Bilinmeyen hata';
        alertify.error('Blog kaydedilemedi: ' + errorMessage);
    } finally {
        processing.value = false;
    }
};

const deleteBlog = async (blogToken) => {
    alertify.confirm(
        'Blog Silme',
        'Bu blogu silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.',
        async () => {
            processing.value = true;
            try {
                const response = await blogService.deleteBlog(blogToken);
                if (response.success) {
                    await loadBlogs();
                    alertify.success('Blog başarıyla silindi');
                } else {
                    alertify.error('Blog silinemedi: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Blog silinemedi:', error);
                alertify.error('Blog silinemedi');
            } finally {
                processing.value = false;
            }
        },
        () => {}
    );
};

const publishBlog = async (blogToken) => {
    processing.value = true;
    try {
        const response = await blogService.publishBlog(blogToken);
        if (response.success) {
            await loadBlogs();
            alertify.success('Blog başarıyla yayınlandı');
        } else {
            alertify.error('Blog yayınlanamadı: ' + (response.message || 'Bilinmeyen hata'));
        }
    } catch (error) {
        console.error('Blog yayınlanamadı:', error);
        alertify.error('Blog yayınlanamadı');
    } finally {
        processing.value = false;
    }
};

const unpublishBlog = async (blogToken) => {
    processing.value = true;
    try {
        const response = await blogService.unpublishBlog(blogToken);
        if (response.success) {
            await loadBlogs();
            alertify.success('Blog başarıyla taslağa alındı');
        } else {
            alertify.error('Blog taslağa alınamadı: ' + (response.message || 'Bilinmeyen hata'));
        }
    } catch (error) {
        console.error('Blog taslağa alınamadı:', error);
        alertify.error('Blog taslağa alınamadı');
    } finally {
        processing.value = false;
    }
};

onMounted(async () => {
    await loadBlogs();
    await loadCategories();
});
</script>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>


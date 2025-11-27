<template>
    <div class="min-h-screen bg-gray-50">
        <Header />
        
        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Loading State -->
            <div v-if="loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                <p class="mt-2 text-gray-600">Yükleniyor...</p>
            </div>

            <!-- Error State -->
            <div v-else-if="error" class="text-center py-12">
                <p class="text-red-600 text-lg">{{ error }}</p>
                <router-link to="/" class="mt-4 inline-block text-indigo-600 hover:text-indigo-700">
                    Ana Sayfaya Dön
                </router-link>
            </div>

            <!-- Blog Content -->
            <article v-else-if="blog" class="bg-white rounded-lg shadow-md overflow-hidden">
                <!-- Blog Image -->
                <div class="relative w-full h-96 overflow-hidden bg-gray-200">
                    <img
                        :src="blog.image || 'https://via.placeholder.com/800x400?text=Blog+Image'"
                        :alt="blog.title"
                        class="w-full h-full object-cover"
                        @error="handleImageError"
                    />
                </div>
                
                <!-- Blog Content -->
                <div class="p-6 md:p-8">
                    <!-- Title -->
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        {{ blog.title }}
                    </h1>
                    
                    <!-- Meta Information -->
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-6 pb-6 border-b">
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ formatDate(blog.publishedAt) }}</span>
                        </div>
                        <div v-if="blog.writerName" class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>{{ blog.writerName }}</span>
                        </div>
                        <div v-if="blog.categories && blog.categories.length > 0" class="flex flex-wrap gap-2">
                            <span
                                v-for="category in blog.categories"
                                :key="category"
                                class="px-2 py-1 text-xs bg-indigo-100 text-indigo-700 rounded"
                            >
                                {{ category }}
                            </span>
                        </div>
                    </div>

                    <!-- Blog Content -->
                    <div class="prose max-w-none mb-8">
                        <div class="text-gray-700 leading-relaxed whitespace-pre-wrap" v-html="formatContent(blog.content)"></div>
                    </div>
                </div>
            </article>

            <!-- Comments Section -->
            <div v-if="blog" class="mt-8 bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6 md:p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">
                        Yorumlar ({{ comments.length }})
                    </h2>

                    <!-- Comment Form (Only for authenticated users) -->
                    <div v-if="isAuthenticated" class="mb-8 pb-8 border-b">
                        <form @submit.prevent="handleSubmitComment" class="space-y-4">
                            <div>
                                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                                    Yorumunuz
                                </label>
                                <textarea
                                    id="comment"
                                    v-model="newComment"
                                    rows="4"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                                    placeholder="Yorumunuzu buraya yazın..."
                                    required
                                    maxlength="1000"
                                ></textarea>
                                <p class="mt-1 text-sm text-gray-500">{{ newComment.length }}/1000</p>
                            </div>
                            <button
                                type="submit"
                                :disabled="submittingComment"
                                class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed transition"
                            >
                                <span v-if="submittingComment">Gönderiliyor...</span>
                                <span v-else>Yorum Yap</span>
                            </button>
                        </form>
                    </div>

                    <!-- Login Prompt (For non-authenticated users) -->
                    <div v-else class="mb-8 pb-8 border-b text-center">
                        <p class="text-gray-600 mb-4">Yorum yapmak için giriş yapmalısınız.</p>
                        <router-link
                            to="/login"
                            class="inline-block px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition"
                        >
                            Giriş Yap
                        </router-link>
                    </div>

                    <!-- Comments List -->
                    <div v-if="comments.length > 0" class="space-y-6">
                        <div
                            v-for="comment in comments"
                            :key="comment.commentToken"
                            class="border-b border-gray-200 pb-6 last:border-b-0"
                        >
                            <div class="flex items-start space-x-4">
                                <div class="flex-shrink-0">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <span class="text-indigo-600 font-semibold">
                                            {{ getInitials(comment.commenterName) }}
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-2">
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ comment.commenterName }}</p>
                                            <p class="text-sm text-gray-500">{{ formatDate(comment.createdAt) }}</p>
                                        </div>
                                        <button
                                            v-if="isAuthenticated && canDeleteComment(comment)"
                                            @click="handleDeleteComment(comment.commentToken)"
                                            class="text-red-600 hover:text-red-700 text-sm"
                                        >
                                            Sil
                                        </button>
                                    </div>
                                    <p class="text-gray-700 whitespace-pre-wrap">{{ comment.commentContent }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty Comments State -->
                    <div v-else class="text-center py-8">
                        <p class="text-gray-500">Henüz yorum yapılmamış. İlk yorumu siz yapın!</p>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import Header from '../layout/Header.vue';
import { blogService } from '../../services/blogService';
import { authService } from '../../services/authService';
import alertify from 'alertifyjs';

const route = useRoute();
const router = useRouter();

const blog = ref(null);
const comments = ref([]);
const loading = ref(false);
const error = ref(null);
const newComment = ref('');
const submittingComment = ref(false);

const isAuthenticated = computed(() => authService.isAuthenticated());
const currentUser = computed(() => authService.getUser());
const isAdmin = computed(() => authService.isAdmin());

const loadBlog = async () => {
    loading.value = true;
    error.value = null;
    try {
        const blogSlug = route.params.slug;
        const response = await blogService.getBlogBySlug(blogSlug);
        if (response.success) {
            blog.value = response.data;
            comments.value = response.data.comments || [];
        } else {
            error.value = response.message || 'Blog bulunamadı';
        }
    } catch (err) {
        console.error('Blog yüklenemedi:', err);
        error.value = 'Blog yüklenirken bir hata oluştu';
    } finally {
        loading.value = false;
    }
};

const loadComments = async () => {
    if (!blog.value) return;
    try {
        const response = await blogService.getComments(blog.value.blogToken);
        if (response.success) {
            comments.value = response.data;
        }
    } catch (err) {
        console.error('Yorumlar yüklenemedi:', err);
    }
};

const handleSubmitComment = async () => {
    if (!newComment.value.trim() || !blog.value) return;
    
    submittingComment.value = true;
    try {
        const response = await blogService.createComment(blog.value.blogToken, newComment.value.trim());
        if (response.success) {
            // Admin değilse ve yorum onay bekliyorsa özel mesaj göster
            if (response.data.status === 0) {
                alertify.success('Yorumunuz başarıyla eklendi. Admin onayından sonra yayınlanacaktır.');
            } else {
                alertify.success(response.message || 'Yorumunuz başarıyla eklendi');
            }
            newComment.value = '';
            await loadComments();
        } else {
            alertify.error(response.message || 'Yorum eklenirken bir hata oluştu');
        }
    } catch (err) {
        console.error('Yorum eklenemedi:', err);
        alertify.error('Yorum eklenirken bir hata oluştu');
    } finally {
        submittingComment.value = false;
    }
};

const handleDeleteComment = async (commentToken) => {
    if (!confirm('Bu yorumu silmek istediğinize emin misiniz?')) return;
    
    try {
        const response = await blogService.deleteComment(commentToken);
        if (response.success) {
            alertify.success('Yorum başarıyla silindi');
            await loadComments();
        } else {
            alertify.error(response.message || 'Yorum silinirken bir hata oluştu');
        }
    } catch (err) {
        console.error('Yorum silinemedi:', err);
        alertify.error('Yorum silinirken bir hata oluştu');
    }
};

const canDeleteComment = (comment) => {
    if (!currentUser.value) return false;
    // Admin veya yorum sahibi silebilir
    const isCommentOwner = comment.commenterEmail === currentUser.value.email;
    return isAdmin.value || isCommentOwner;
};

const formatDate = (dateString) => {
    if (!dateString) return 'Tarih yok';
    const date = new Date(dateString);
    return date.toLocaleDateString('tr-TR', { 
        day: 'numeric', 
        month: 'long', 
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

const formatContent = (content) => {
    if (!content) return '';
    // HTML etiketlerini escape et ve satır sonlarını <br> ile değiştir
    return content
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/\n/g, '<br>');
};

const getInitials = (name) => {
    if (!name) return '?';
    const parts = name.trim().split(' ');
    if (parts.length >= 2) {
        return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return name[0].toUpperCase();
};

const handleImageError = (event) => {
    event.target.src = 'https://via.placeholder.com/800x400?text=Blog+Image';
};

onMounted(() => {
    loadBlog();
});
</script>

<style scoped>
.prose {
    color: #374151;
}

.prose p {
    margin-bottom: 1rem;
}

.prose h1, .prose h2, .prose h3 {
    font-weight: 700;
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}
</style>


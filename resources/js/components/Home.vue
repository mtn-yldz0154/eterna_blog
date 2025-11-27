<template>
    <div class="min-h-screen bg-gray-50">
        <Header />
        
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Page Title -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">EternaBlogs</h1>
                <p class="text-gray-600">En son blog yazılarını keşfedin</p>
            </div>
            
            <!-- Loading State -->
            <div v-if="loading" class="text-center py-12">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                <p class="mt-2 text-gray-600">Yükleniyor...</p>
            </div>

            <!-- Blog Grid -->
            <div v-else-if="blogs.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <BlogCard
                    v-for="blog in blogs"
                    :key="blog.blogToken"
                    :blog="blog"
                    @view="handleViewBlog"
                />
            </div>
            
            <!-- Empty State -->
            <div v-else class="text-center py-12">
                <p class="text-gray-500 text-lg">Henüz blog yazısı bulunmamaktadır.</p>
            </div>
        </main>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import Header from './layout/Header.vue';
import BlogCard from './blog/BlogCard.vue';
import { blogService } from '../services/blogService';

const router = useRouter();

const blogs = ref([]);
const loading = ref(false);

const loadBlogs = async () => {
    loading.value = true;
    try {
        const response = await blogService.getPublishedBlogs();
        if (response.success) {
            blogs.value = response.data;
        }
    } catch (error) {
        console.error('Bloglar yüklenemedi:', error);
    } finally {
        loading.value = false;
    }
};

const handleViewBlog = (blog) => {
    // Blog detay sayfasına slug ile yönlendirme
    router.push({ name: 'BlogDetail', params: { slug: blog.slug } });
};

onMounted(() => {
    loadBlogs();
});
</script>


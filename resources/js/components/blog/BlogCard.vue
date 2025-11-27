<template>
    <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
        <!-- Blog Image -->
        <div class="relative w-full h-64 overflow-hidden bg-gray-200">
            <img
                :src="blog.image || 'https://via.placeholder.com/400x300?text=Blog+Image'"
                :alt="blog.title"
                class="w-full h-full object-cover"
                @error="handleImageError"
            />
        </div>
        
        <!-- Blog Content -->
        <div class="p-4">
            <!-- Title -->
            <h2 class="text-xl font-bold text-gray-900 mb-2 line-clamp-1">
                {{ blog.title }}
            </h2>
            
            <!-- Content Preview -->
            <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                {{ truncateContent(blog.content, 150) }}
            </p>

            <!-- Categories -->
            <div v-if="blog.categories && blog.categories.length > 0" class="flex flex-wrap gap-1 mb-3">
                <span
                    v-for="category in blog.categories"
                    :key="category"
                    class="px-2 py-1 text-xs bg-indigo-100 text-indigo-700 rounded"
                >
                    {{ category }}
                </span>
            </div>
            
            <!-- Meta Information -->
            <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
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
            </div>
            
            <!-- Read More Button -->
            <button
                @click="$emit('view', blog)"
                class="w-full py-2 text-sm font-medium text-indigo-600 hover:text-indigo-700 hover:bg-indigo-50 rounded-lg transition"
            >
                Devamını Oku
            </button>
        </div>
    </article>
</template>

<script setup>
defineProps({
    blog: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['view']);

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

const handleImageError = (event) => {
    event.target.src = 'https://via.placeholder.com/400x300?text=Blog+Image';
};

const truncateContent = (content, maxLength = 150) => {
    if (!content) return '';
    if (content.length <= maxLength) return content;
    return content.substring(0, maxLength).trim() + '...';
};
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


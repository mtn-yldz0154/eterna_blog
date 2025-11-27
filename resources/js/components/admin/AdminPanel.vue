<template>
    <div class="min-h-screen bg-gray-50">
        <Header />
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Yönetim Paneli</h1>
                <p class="mt-2 text-gray-600">Sistem yönetimi ve içerik kontrolü</p>
            </div>

            <!-- Dashboard Stats -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Toplam Kullanıcı</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ stats.totalUsers || 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Toplam Yazar</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ stats.totalWriters || 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Bekleyen Yazarlar</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ stats.pendingWriters || 0 }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500">Toplam Blog</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ stats.totalBlogs || 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="bg-white rounded-lg shadow">
                <div class="border-b border-gray-200">
                    <nav class="flex -mb-px">
                        <button
                            @click="activeTab = 'writers'"
                            :class="[
                                activeTab === 'writers'
                                    ? 'border-indigo-500 text-indigo-600'
                                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                                'whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm'
                            ]"
                        >
                            Yazarlar
                            <span v-if="stats.pendingWriters > 0" class="ml-2 bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                {{ stats.pendingWriters }}
                            </span>
                        </button>
                        <button
                            @click="activeTab = 'users'"
                            :class="[
                                activeTab === 'users'
                                    ? 'border-indigo-500 text-indigo-600'
                                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                                'whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm'
                            ]"
                        >
                            Kullanıcılar
                        </button>
                        <button
                            @click="activeTab = 'blogs'"
                            :class="[
                                activeTab === 'blogs'
                                    ? 'border-indigo-500 text-indigo-600'
                                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                                'whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm'
                            ]"
                        >
                            Bloglar
                        </button>
                        <button
                            @click="activeTab = 'categories'"
                            :class="[
                                activeTab === 'categories'
                                    ? 'border-indigo-500 text-indigo-600'
                                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300',
                                'whitespace-nowrap py-4 px-6 border-b-2 font-medium text-sm'
                            ]"
                        >
                            Kategoriler
                        </button>
                    </nav>
                </div>

                <div class="p-6">
                    <!-- Writers Tab -->
                    <div v-if="activeTab === 'writers'" class="space-y-4">
                        <div v-if="loading" class="text-center py-8">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                            <p class="mt-2 text-gray-600">Yükleniyor...</p>
                        </div>
                        <div v-else-if="writers.length === 0" class="text-center py-8 text-gray-500">
                            Henüz yazar bulunmamaktadır.
                        </div>
                        <div v-else class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ad Soyad</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telefon</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kayıt Tarihi</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="writer in writers" :key="writer.userToken">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ writer.name }} {{ writer.lastName }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">{{ writer.email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">{{ writer.phone || '-' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="[
                                                    writer.status === 1
                                                        ? 'bg-green-100 text-green-800'
                                                        : writer.status === 2
                                                        ? 'bg-red-100 text-red-800'
                                                        : 'bg-yellow-100 text-yellow-800',
                                                    'px-2 inline-flex text-xs leading-5 font-semibold rounded-full'
                                                ]"
                                            >
                                                {{ writer.status === 1 ? 'Onaylandı' : writer.status === 2 ? 'Silindi' : 'Beklemede' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ new Date(writer.created_at).toLocaleDateString('tr-TR') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button
                                                v-if="writer.status === 0"
                                                @click="approveWriter(writer.userToken)"
                                                :disabled="processing"
                                                class="text-indigo-600 hover:text-indigo-900 mr-4 disabled:opacity-50"
                                            >
                                                Onayla
                                            </button>
                                            <button
                                                v-if="writer.status === 0"
                                                @click="rejectWriter(writer.userToken)"
                                                :disabled="processing"
                                                class="text-red-600 hover:text-red-900 mr-4 disabled:opacity-50"
                                            >
                                                Reddet
                                            </button>
                                            <button
                                                v-if="writer.status === 1"
                                                @click="deactivateWriter(writer.userToken)"
                                                :disabled="processing"
                                                class="text-yellow-600 hover:text-yellow-900 mr-4 disabled:opacity-50"
                                            >
                                                Pasif Yap
                                            </button>
                                            <button
                                                v-if="writer.status !== 2"
                                                @click="deleteWriter(writer.userToken)"
                                                :disabled="processing"
                                                class="text-red-600 hover:text-red-900 disabled:opacity-50"
                                            >
                                                Sil
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Users Tab -->
                    <div v-if="activeTab === 'users'" class="space-y-4">
                        <div v-if="loading" class="text-center py-8">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                            <p class="mt-2 text-gray-600">Yükleniyor...</p>
                        </div>
                        <div v-else-if="users.length === 0" class="text-center py-8 text-gray-500">
                            Henüz kullanıcı bulunmamaktadır.
                        </div>
                        <div v-else class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ad Soyad</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rol</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kayıt Tarihi</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="user in users" :key="user.userToken">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ user.name }} {{ user.lastName }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">{{ user.email }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                {{ user.roleName }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="[
                                                    user.status === 1
                                                        ? 'bg-green-100 text-green-800'
                                                        : user.status === 2
                                                        ? 'bg-red-100 text-red-800'
                                                        : 'bg-gray-100 text-gray-800',
                                                    'px-2 inline-flex text-xs leading-5 font-semibold rounded-full'
                                                ]"
                                            >
                                                {{ user.status === 1 ? 'Aktif' : user.status === 2 ? 'Silindi' : 'Pasif' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ new Date(user.created_at).toLocaleDateString('tr-TR') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button
                                                v-if="user.status !== 2"
                                                @click="deleteUser(user.userToken)"
                                                :disabled="processing"
                                                class="text-red-600 hover:text-red-900 disabled:opacity-50"
                                            >
                                                Sil
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Blogs Tab -->
                    <div v-if="activeTab === 'blogs'" class="space-y-4">
                        <div v-if="loading" class="text-center py-8">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                            <p class="mt-2 text-gray-600">Yükleniyor...</p>
                        </div>
                        <div v-else-if="blogs.length === 0" class="text-center py-8 text-gray-500">
                            Henüz blog bulunmamaktadır.
                        </div>
                        <div v-else class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Başlık</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Yazar</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategoriler</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Yayın Tarihi</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="blog in blogs" :key="blog.blogToken">
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">{{ blog.blogTitle }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-500">{{ blog.writerName }}</div>
                                            <div class="text-xs text-gray-400">{{ blog.writerEmail }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-wrap gap-1">
                                                <span
                                                    v-for="category in blog.categories"
                                                    :key="category"
                                                    class="px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded"
                                                >
                                                    {{ category }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="[
                                                    blog.status === 1
                                                        ? 'bg-green-100 text-green-800'
                                                        : blog.status === 0
                                                        ? 'bg-yellow-100 text-yellow-800'
                                                        : 'bg-gray-100 text-gray-800',
                                                    'px-2 inline-flex text-xs leading-5 font-semibold rounded-full'
                                                ]"
                                            >
                                                {{ blog.status === 1 ? 'Yayında' : blog.status === 0 ? 'Taslak' : 'Arşiv' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ blog.blogPublishedAt ? new Date(blog.blogPublishedAt).toLocaleDateString('tr-TR') : '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button
                                                @click="editBlog(blog)"
                                                :disabled="processing"
                                                class="text-indigo-600 hover:text-indigo-900 mr-4 disabled:opacity-50"
                                            >
                                                Düzenle
                                            </button>
                                            <button
                                                @click="openCommentsModal(blog)"
                                                :disabled="processing"
                                                class="text-blue-600 hover:text-blue-900 mr-4 disabled:opacity-50"
                                            >
                                                Yorumlar
                                            </button>
                                            <button
                                                @click="deleteBlog(blog.blogToken)"
                                                :disabled="processing"
                                                class="text-red-600 hover:text-red-900 disabled:opacity-50"
                                            >
                                                Sil
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Categories Tab -->
                    <div v-if="activeTab === 'categories'" class="space-y-4">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="text-lg font-semibold text-gray-900">Kategori Yönetimi</h2>
                            <button
                                @click="showCategoryModal = true; editingCategory = null; categoryForm.name = ''"
                                class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm font-medium"
                            >
                                + Yeni Kategori
                            </button>
                        </div>

                        <div v-if="loading" class="text-center py-8">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                            <p class="mt-2 text-gray-600">Yükleniyor...</p>
                        </div>
                        <div v-else-if="categories.length === 0" class="text-center py-8 text-gray-500">
                            Henüz kategori bulunmamaktadır.
                        </div>
                        <div v-else class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori Adı</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durum</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Oluşturulma Tarihi</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">İşlemler</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="category in categories" :key="category.categoryToken">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ category.categoryName }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                :class="[
                                                    category.status === 1
                                                        ? 'bg-green-100 text-green-800'
                                                        : category.deleted_at
                                                        ? 'bg-red-100 text-red-800'
                                                        : 'bg-yellow-100 text-yellow-800',
                                                    'px-2 inline-flex text-xs leading-5 font-semibold rounded-full'
                                                ]"
                                            >
                                                {{ category.status === 1 ? 'Aktif' : category.deleted_at ? 'Silindi' : 'Pasif' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ new Date(category.created_at).toLocaleDateString('tr-TR') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button
                                                v-if="category.status === 1 && !category.deleted_at"
                                                @click="editCategory(category)"
                                                :disabled="processing"
                                                class="text-indigo-600 hover:text-indigo-900 mr-4 disabled:opacity-50"
                                            >
                                                Düzenle
                                            </button>
                                            <button
                                                v-if="category.status === 1 && !category.deleted_at"
                                                @click="deactivateCategory(category.categoryToken)"
                                                :disabled="processing"
                                                class="text-yellow-600 hover:text-yellow-900 mr-4 disabled:opacity-50"
                                            >
                                                Pasif Yap
                                            </button>
                                            <button
                                                v-if="category.status === 0 && !category.deleted_at"
                                                @click="activateCategory(category.categoryToken)"
                                                :disabled="processing"
                                                class="text-green-600 hover:text-green-900 mr-4 disabled:opacity-50"
                                            >
                                                Aktif Yap
                                            </button>
                                            <button
                                                v-if="!category.deleted_at"
                                                @click="deleteCategory(category.categoryToken)"
                                                :disabled="processing"
                                                class="text-red-600 hover:text-red-900 disabled:opacity-50"
                                            >
                                                Sil
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category Modal -->
        <div v-if="showCategoryModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click.self="showCategoryModal = false">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">
                        {{ editingCategory ? 'Kategori Düzenle' : 'Yeni Kategori Ekle' }}
                    </h3>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Adı</label>
                        <input
                            v-model="categoryForm.name"
                            type="text"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Kategori adını giriniz"
                        />
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button
                            @click="showCategoryModal = false; editingCategory = null; categoryForm.name = ''"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400"
                        >
                            İptal
                        </button>
                        <button
                            @click="saveCategory"
                            :disabled="processing || !categoryForm.name.trim()"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{ editingCategory ? 'Güncelle' : 'Kaydet' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Modal -->
        <div v-if="showCommentsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click.self="showCommentsModal = false">
            <div class="relative top-10 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h3 class="text-lg font-medium text-gray-900">Yorum Yönetimi</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ selectedBlog?.blogTitle }}</p>
                        </div>
                        <button
                            @click="showCommentsModal = false; selectedBlog = null; blogComments = []"
                            class="text-gray-400 hover:text-gray-600"
                        >
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    
                    <div v-if="loadingComments" class="text-center py-8">
                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
                        <p class="mt-2 text-gray-600">Yorumlar yükleniyor...</p>
                    </div>
                    
                    <div v-else-if="blogComments.length === 0" class="text-center py-8 text-gray-500">
                        Bu blog için henüz yorum yapılmamış.
                    </div>
                    
                    <div v-else class="space-y-4">
                        <div
                            v-for="comment in blogComments"
                            :key="comment.commentToken"
                            class="border rounded-lg p-4"
                            :class="{
                                'bg-green-50 border-green-200': comment.status === 1,
                                'bg-yellow-50 border-yellow-200': comment.status === 0,
                                'bg-red-50 border-red-200': comment.status === 2
                            }"
                        >
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900">{{ comment.commenterName }}</p>
                                    <p class="text-xs text-gray-500">{{ comment.commenterEmail }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ formatDate(comment.createdAt) }}</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span
                                        class="px-2 py-1 text-xs rounded font-semibold"
                                        :class="{
                                            'bg-green-100 text-green-800': comment.status === 1,
                                            'bg-yellow-100 text-yellow-800': comment.status === 0,
                                            'bg-red-100 text-red-800': comment.status === 2
                                        }"
                                    >
                                        {{ getStatusText(comment.status) }}
                                    </span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-700 mb-3 whitespace-pre-wrap bg-white p-3 rounded border">{{ comment.commentContent }}</p>
                            <div class="flex space-x-2">
                                <button
                                    v-if="comment.status !== 1"
                                    @click="updateCommentStatus(comment.commentToken, 1)"
                                    :disabled="processing"
                                    class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50"
                                >
                                    Aktif Yap
                                </button>
                                <button
                                    v-if="comment.status !== 0"
                                    @click="updateCommentStatus(comment.commentToken, 0)"
                                    :disabled="processing"
                                    class="px-3 py-1 text-xs bg-yellow-600 text-white rounded hover:bg-yellow-700 disabled:opacity-50"
                                >
                                    Pasif Yap
                                </button>
                                <button
                                    v-if="comment.status !== 2"
                                    @click="deleteComment(comment.commentToken)"
                                    :disabled="processing"
                                    class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700 disabled:opacity-50"
                                >
                                    Sil
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Blog Modal -->
        <div v-if="showBlogModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click.self="showBlogModal = false">
            <div class="relative top-10 mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-md bg-white max-h-[90vh] overflow-y-auto">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Blog Düzenle</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blog Başlığı</label>
                            <input
                                v-model="blogForm.blogTitle"
                                type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Blog başlığını giriniz"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blog İçeriği</label>
                            <textarea
                                v-model="blogForm.blogContent"
                                rows="6"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="Blog içeriğini giriniz"
                            ></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blog Slug</label>
                            <input
                                v-model="blogForm.blogSlug"
                                type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="blog-slug"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blog Resmi</label>
                            <!-- Mevcut Resim -->
                            <div v-if="editingBlog && editingBlog.blogImage" class="mb-3">
                                <p class="text-sm text-gray-600 mb-2">Mevcut Resim:</p>
                                <div class="relative inline-block">
                                    <img
                                        :src="'/storage/' + editingBlog.blogImage"
                                        alt="Mevcut blog resmi"
                                        class="w-48 h-32 object-cover rounded-md border border-gray-300"
                                    />
                                    <button
                                        type="button"
                                        @click="removeBlogImage"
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
                                ref="blogFileInput"
                                @change="handleBlogImageChange"
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            />
                            <p v-if="editingBlog && editingBlog.blogImage && !blogForm.blogImage" class="mt-1 text-xs text-gray-500">
                                Yeni resim seçmediğiniz takdirde mevcut resim korunacaktır.
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategoriler</label>
                            <div class="flex flex-wrap gap-2">
                                <label
                                    v-for="category in allCategories"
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
                            <p v-if="blogForm.categories.length === 0" class="mt-1 text-xs text-red-500">
                                En az 1 kategori seçmelisiniz
                            </p>
                        </div>
                        <!-- Yorumlar Bölümü -->
                        <div v-if="editingBlog && editingBlog.comments" class="border-t pt-4 mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-3">Yorumlar ({{ editingBlog.comments.length }})</label>
                            <div class="max-h-64 overflow-y-auto space-y-3">
                                <div
                                    v-for="comment in editingBlog.comments"
                                    :key="comment.commentToken"
                                    class="border rounded-lg p-3"
                                    :class="{
                                        'bg-green-50 border-green-200': comment.status === 1,
                                        'bg-yellow-50 border-yellow-200': comment.status === 0,
                                        'bg-red-50 border-red-200': comment.status === 2
                                    }"
                                >
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-gray-900">{{ comment.commenterName }}</p>
                                            <p class="text-xs text-gray-500">{{ formatDate(comment.createdAt) }}</p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span
                                                class="px-2 py-1 text-xs rounded"
                                                :class="{
                                                    'bg-green-100 text-green-800': comment.status === 1,
                                                    'bg-yellow-100 text-yellow-800': comment.status === 0,
                                                    'bg-red-100 text-red-800': comment.status === 2
                                                }"
                                            >
                                                {{ getStatusText(comment.status) }}
                                            </span>
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-700 mb-3 whitespace-pre-wrap">{{ comment.commentContent }}</p>
                                    <div class="flex space-x-2">
                                        <button
                                            v-if="comment.status !== 1"
                                            @click="updateCommentStatus(comment.commentToken, 1)"
                                            class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700"
                                        >
                                            Aktif Yap
                                        </button>
                                        <button
                                            v-if="comment.status !== 0"
                                            @click="updateCommentStatus(comment.commentToken, 0)"
                                            class="px-3 py-1 text-xs bg-yellow-600 text-white rounded hover:bg-yellow-700"
                                        >
                                            Pasif Yap
                                        </button>
                                        <button
                                            v-if="comment.status !== 2"
                                            @click="deleteComment(comment.commentToken)"
                                            class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700"
                                        >
                                            Sil
                                        </button>
                                    </div>
                                </div>
                                <div v-if="editingBlog.comments.length === 0" class="text-center py-4 text-gray-500 text-sm">
                                    Bu blog için henüz yorum yapılmamış.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-end space-x-3 mt-6">
                        <button
                            @click="showBlogModal = false; editingBlog = null; resetBlogForm()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400"
                        >
                            İptal
                        </button>
                        <button
                            @click="saveBlog"
                            :disabled="processing || !blogForm.blogTitle.trim() || !blogForm.blogContent.trim() || blogForm.categories.length === 0"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50"
                        >
                            Güncelle
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { adminService } from '../../services/adminService';
import Header from '../layout/Header.vue';
import alertify from 'alertifyjs';

const activeTab = ref('writers');
const loading = ref(false);
const processing = ref(false);
const stats = ref({
    totalUsers: 0,
    totalWriters: 0,
    pendingWriters: 0,
    totalBlogs: 0,
    publishedBlogs: 0,
    draftBlogs: 0,
});
const writers = ref([]);
const users = ref([]);
const blogs = ref([]);
const categories = ref([]);
const showCategoryModal = ref(false);
const editingCategory = ref(null);
const categoryForm = ref({
    name: '',
});
const allCategories = ref([]);
const showBlogModal = ref(false);
const editingBlog = ref(null);
const blogForm = ref({
    blogTitle: '',
    blogContent: '',
    blogSlug: '',
    blogImage: null,
    categories: [],
});
const showCommentsModal = ref(false);
const selectedBlog = ref(null);
const blogComments = ref([]);
const loadingComments = ref(false);

const loadDashboardStats = async () => {
    try {
        const response = await adminService.getDashboardStats();
        if (response.success) {
            stats.value = response.data;
        }
    } catch (error) {
        console.error('Dashboard stats yüklenemedi:', error);
    }
};

const loadWriters = async () => {
    loading.value = true;
    try {
        const response = await adminService.getWriters();
        if (response.success) {
            writers.value = response.data;
        }
    } catch (error) {
        console.error('Yazarlar yüklenemedi:', error);
    } finally {
        loading.value = false;
    }
};

const loadUsers = async () => {
    loading.value = true;
    try {
        const response = await adminService.getUsers();
        if (response.success) {
            users.value = response.data;
        }
    } catch (error) {
        console.error('Kullanıcılar yüklenemedi:', error);
    } finally {
        loading.value = false;
    }
};

const loadBlogs = async () => {
    loading.value = true;
    try {
        const response = await adminService.getBlogs();
        if (response.success) {
            blogs.value = response.data;
        }
    } catch (error) {
        console.error('Bloglar yüklenemedi:', error);
    } finally {
        loading.value = false;
    }
};

const loadCategories = async () => {
    loading.value = true;
    try {
        const response = await adminService.getCategories();
        if (response.success) {
            categories.value = response.data;
        }
    } catch (error) {
        console.error('Kategoriler yüklenemedi:', error);
    } finally {
        loading.value = false;
    }
};

const approveWriter = async (userToken) => {
    alertify.confirm(
        'Yazar Onaylama',
        'Bu yazarı onaylamak istediğinizden emin misiniz?',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.approveWriter(userToken);
                if (response.success) {
                    await loadWriters();
                    await loadDashboardStats();
                    alertify.success('Yazar başarıyla onaylandı');
                } else {
                    alertify.error('Yazar onaylanamadı: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Yazar onaylanamadı:', error);
                alertify.error('Yazar onaylanamadı');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const deleteUser = async (userToken) => {
    alertify.confirm(
        'Kullanıcı Silme',
        'Bu kullanıcıyı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.deleteUser(userToken);
                if (response.success) {
                    await loadUsers();
                    await loadDashboardStats();
                    alertify.success('Kullanıcı başarıyla silindi');
                } else {
                    alertify.error('Kullanıcı silinemedi: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Kullanıcı silinemedi:', error);
                alertify.error('Kullanıcı silinemedi');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const deactivateWriter = async (userToken) => {
    alertify.confirm(
        'Yazar Pasif Yapma',
        'Bu yazarı pasif yapmak istediğinizden emin misiniz?',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.deactivateWriter(userToken);
                if (response.success) {
                    await loadWriters();
                    await loadDashboardStats();
                    alertify.success('Yazar başarıyla pasif yapıldı');
                } else {
                    alertify.error('Yazar pasif yapılamadı: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Yazar pasif yapılamadı:', error);
                alertify.error('Yazar pasif yapılamadı');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const deleteWriter = async (userToken) => {
    alertify.confirm(
        'Yazar Silme',
        'Bu yazarı silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.deleteWriter(userToken);
                if (response.success) {
                    await loadWriters();
                    await loadDashboardStats();
                    alertify.success('Yazar başarıyla silindi');
                } else {
                    alertify.error('Yazar silinemedi: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Yazar silinemedi:', error);
                alertify.error('Yazar silinemedi');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const rejectWriter = async (userToken) => {
    alertify.confirm(
        'Yazar Reddetme',
        'Bu yazarı reddetmek istediğinizden emin misiniz? Bu işlem geri alınamaz.',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.rejectWriter(userToken);
                if (response.success) {
                    await loadWriters();
                    await loadDashboardStats();
                    alertify.success('Yazar başarıyla reddedildi');
                } else {
                    alertify.error('Yazar reddedilemedi: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Yazar reddedilemedi:', error);
                alertify.error('Yazar reddedilemedi');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const editCategory = (category) => {
    editingCategory.value = category;
    categoryForm.value.name = category.categoryName;
    showCategoryModal.value = true;
};

const saveCategory = async () => {
    if (!categoryForm.value.name.trim()) {
        alertify.error('Kategori adı gereklidir');
        return;
    }

    processing.value = true;
    const isEditing = !!editingCategory.value;
    try {
        let response;
        if (isEditing) {
            response = await adminService.updateCategory(editingCategory.value.categoryToken, categoryForm.value.name);
        } else {
            response = await adminService.createCategory(categoryForm.value.name);
        }

        if (response.success) {
            await loadCategories();
            showCategoryModal.value = false;
            editingCategory.value = null;
            categoryForm.value.name = '';
            alertify.success(isEditing ? 'Kategori başarıyla güncellendi' : 'Kategori başarıyla oluşturuldu');
        } else {
            alertify.error('İşlem başarısız: ' + (response.message || 'Bilinmeyen hata'));
        }
    } catch (error) {
        console.error('Kategori kaydedilemedi:', error);
        const errorMessage = error.response?.data?.message || error.message || 'Bilinmeyen hata';
        alertify.error('Kategori kaydedilemedi: ' + errorMessage);
    } finally {
        processing.value = false;
    }
};

const deleteCategory = async (categoryToken) => {
    alertify.confirm(
        'Kategori Silme',
        'Bu kategoriyi silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.deleteCategory(categoryToken);
                if (response.success) {
                    await loadCategories();
                    alertify.success('Kategori başarıyla silindi');
                } else {
                    alertify.error('Kategori silinemedi: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Kategori silinemedi:', error);
                alertify.error('Kategori silinemedi');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const deactivateCategory = async (categoryToken) => {
    alertify.confirm(
        'Kategori Pasif Yapma',
        'Bu kategoriyi pasif yapmak istediğinizden emin misiniz?',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.deactivateCategory(categoryToken);
                if (response.success) {
                    await loadCategories();
                    alertify.success('Kategori başarıyla pasif yapıldı');
                } else {
                    alertify.error('Kategori pasif yapılamadı: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Kategori pasif yapılamadı:', error);
                alertify.error('Kategori pasif yapılamadı');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const activateCategory = async (categoryToken) => {
    alertify.confirm(
        'Kategori Aktif Yapma',
        'Bu kategoriyi aktif yapmak istediğinizden emin misiniz?',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.activateCategory(categoryToken);
                if (response.success) {
                    await loadCategories();
                    alertify.success('Kategori başarıyla aktif yapıldı');
                } else {
                    alertify.error('Kategori aktif yapılamadı: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Kategori aktif yapılamadı:', error);
                alertify.error('Kategori aktif yapılamadı');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const loadAllCategories = async () => {
    try {
        const response = await adminService.getCategories();
        if (response.success) {
            allCategories.value = response.data.filter(cat => cat.status === 1 && !cat.deleted_at);
        }
    } catch (error) {
        console.error('Kategoriler yüklenemedi:', error);
    }
};

const editBlog = async (blog) => {
    try {
        // Blog detayını çek
        const response = await adminService.getBlog(blog.blogToken);
        if (response.success) {
            const blogDetail = response.data;
            editingBlog.value = blogDetail; // Blog detayını set et ki mevcut görseli görebilelim
            blogForm.value = {
                blogTitle: blogDetail.blogTitle,
                blogContent: blogDetail.blogContent || '',
                blogSlug: blogDetail.blogSlug,
                blogImage: null,
                categories: blogDetail.categories || [],
            };
            
            // Kategorileri yükle
            if (allCategories.value.length === 0) {
                await loadAllCategories();
            }
            
            showBlogModal.value = true;
        }
    } catch (error) {
        console.error('Blog detayı yüklenemedi:', error);
        alertify.error('Blog detayı yüklenemedi');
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
};

const blogFileInput = ref(null);

const handleBlogImageChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        blogForm.value.blogImage = file;
    }
};

const removeBlogImage = () => {
    blogForm.value.blogImage = '';
    if (blogFileInput.value) {
        blogFileInput.value.value = '';
    }
};

const saveBlog = async () => {
    if (!blogForm.value.blogTitle.trim() || !blogForm.value.blogContent.trim() || blogForm.value.categories.length === 0) {
        alertify.error('Lütfen tüm gerekli alanları doldurun');
        return;
    }

    processing.value = true;
    try {
        const formData = {
            blogTitle: blogForm.value.blogTitle,
            blogContent: blogForm.value.blogContent,
            blogSlug: blogForm.value.blogSlug,
            categories: blogForm.value.categories,
        };

        // Yeni resim seçildiyse ekle (File instance ise)
        if (blogForm.value.blogImage && blogForm.value.blogImage instanceof File) {
            formData.blogImage = blogForm.value.blogImage;
        }

        const response = await adminService.updateBlog(editingBlog.value.blogToken, formData);
        
        if (response.success) {
            await loadBlogs();
            showBlogModal.value = false;
            editingBlog.value = null;
            resetBlogForm();
            alertify.success('Blog başarıyla güncellendi');
        } else {
            alertify.error('Blog güncellenemedi: ' + (response.message || 'Bilinmeyen hata'));
        }
    } catch (error) {
        console.error('Blog güncellenemedi:', error);
        const errorMessage = error.response?.data?.message || error.message || 'Bilinmeyen hata';
        alertify.error('Blog güncellenemedi: ' + errorMessage);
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
                const response = await adminService.deleteBlog(blogToken);
                if (response.success) {
                    await loadBlogs();
                    await loadDashboardStats();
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
        () => {
            // Kullanıcı iptal etti
        }
    );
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

const getStatusText = (status) => {
    switch(status) {
        case 1: return 'Aktif';
        case 0: return 'Pasif';
        case 2: return 'Silindi';
        default: return 'Bilinmeyen';
    }
};

const updateCommentStatus = async (commentToken, status) => {
    const statusText = status === 1 ? 'aktif' : 'pasif';
    alertify.confirm(
        'Yorum Durumu Değiştir',
        `Bu yorumu ${statusText} yapmak istediğinizden emin misiniz?`,
        async () => {
            processing.value = true;
            try {
                const response = await adminService.updateCommentStatus(commentToken, status);
                if (response.success) {
                    // Yorumları yeniden yükle
                    if (selectedBlog.value) {
                        const blogResponse = await adminService.getBlog(selectedBlog.value.blogToken);
                        if (blogResponse.success) {
                            blogComments.value = blogResponse.data.comments || [];
                        }
                    }
                    alertify.success(`Yorum başarıyla ${statusText} yapıldı`);
                } else {
                    alertify.error('Yorum durumu güncellenemedi: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Yorum durumu güncellenemedi:', error);
                alertify.error('Yorum durumu güncellenemedi');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

const openCommentsModal = async (blog) => {
    selectedBlog.value = blog;
    showCommentsModal.value = true;
    loadingComments.value = true;
    blogComments.value = [];
    
    try {
        const response = await adminService.getBlog(blog.blogToken);
        if (response.success) {
            blogComments.value = response.data.comments || [];
        } else {
            alertify.error('Yorumlar yüklenemedi');
        }
    } catch (error) {
        console.error('Yorumlar yüklenemedi:', error);
        alertify.error('Yorumlar yüklenemedi');
    } finally {
        loadingComments.value = false;
    }
};

const deleteComment = async (commentToken) => {
    alertify.confirm(
        'Yorum Silme',
        'Bu yorumu silmek istediğinizden emin misiniz? Bu işlem geri alınamaz.',
        async () => {
            processing.value = true;
            try {
                const response = await adminService.deleteComment(commentToken);
                if (response.success) {
                    // Yorumları yeniden yükle
                    if (selectedBlog.value) {
                        const blogResponse = await adminService.getBlog(selectedBlog.value.blogToken);
                        if (blogResponse.success) {
                            blogComments.value = blogResponse.data.comments || [];
                        }
                    }
                    alertify.success('Yorum başarıyla silindi');
                } else {
                    alertify.error('Yorum silinemedi: ' + (response.message || 'Bilinmeyen hata'));
                }
            } catch (error) {
                console.error('Yorum silinemedi:', error);
                alertify.error('Yorum silinemedi');
            } finally {
                processing.value = false;
            }
        },
        () => {
            // Kullanıcı iptal etti
        }
    );
};

onMounted(async () => {
    await loadDashboardStats();
    await loadWriters();
});

// Tab değiştiğinde ilgili veriyi yükle
const watchTab = () => {
    if (activeTab.value === 'users' && users.value.length === 0) {
        loadUsers();
    } else if (activeTab.value === 'blogs' && blogs.value.length === 0) {
        loadBlogs();
    } else if (activeTab.value === 'categories' && categories.value.length === 0) {
        loadCategories();
    }
};

// activeTab değişikliğini izle
watch(activeTab, watchTab);
</script>


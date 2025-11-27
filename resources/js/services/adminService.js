import api from './api';

export const adminService = {
    async getDashboardStats() {
        const response = await api.get('/admin/dashboard/stats');
        return response.data;
    },

    async getUsers() {
        const response = await api.get('/admin/users');
        return response.data;
    },

    async deleteUser(userToken) {
        const response = await api.delete(`/admin/users/${userToken}`);
        return response.data;
    },

    async getWriters() {
        const response = await api.get('/admin/writers');
        return response.data;
    },

    async approveWriter(userToken) {
        const response = await api.post(`/admin/writers/${userToken}/approve`);
        return response.data;
    },

    async deactivateWriter(userToken) {
        const response = await api.post(`/admin/writers/${userToken}/deactivate`);
        return response.data;
    },

    async deleteWriter(userToken) {
        const response = await api.delete(`/admin/writers/${userToken}`);
        return response.data;
    },

    async rejectWriter(userToken) {
        const response = await api.post(`/admin/writers/${userToken}/reject`);
        return response.data;
    },

    async getBlogs() {
        const response = await api.get('/admin/blogs');
        return response.data;
    },

    async getBlog(blogToken) {
        const response = await api.get(`/admin/blogs/${blogToken}`);
        return response.data;
    },

    async updateBlog(blogToken, data) {
        const formData = new FormData();
        if (data.blogTitle) formData.append('blogTitle', data.blogTitle);
        if (data.blogContent) formData.append('blogContent', data.blogContent);
        if (data.blogImage) formData.append('blogImage', data.blogImage);
        if (data.blogSlug) formData.append('blogSlug', data.blogSlug);
        if (data.categories) {
            data.categories.forEach((cat, index) => {
                formData.append(`categories[${index}]`, cat);
            });
        }
        const response = await api.put(`/admin/blogs/${blogToken}`, formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });
        return response.data;
    },

    async deleteBlog(blogToken) {
        const response = await api.delete(`/admin/blogs/${blogToken}`);
        return response.data;
    },

    async getCategories() {
        const response = await api.get('/admin/categories');
        return response.data;
    },

    async createCategory(categoryName) {
        const response = await api.post('/admin/categories', { categoryName });
        return response.data;
    },

    async updateCategory(categoryToken, categoryName) {
        const response = await api.put(`/admin/categories/${categoryToken}`, { categoryName });
        return response.data;
    },

    async deleteCategory(categoryToken) {
        const response = await api.delete(`/admin/categories/${categoryToken}`);
        return response.data;
    },

    async deactivateCategory(categoryToken) {
        const response = await api.post(`/admin/categories/${categoryToken}/deactivate`);
        return response.data;
    },

    async activateCategory(categoryToken) {
        const response = await api.post(`/admin/categories/${categoryToken}/activate`);
        return response.data;
    },

    async updateCommentStatus(commentToken, status) {
        const response = await api.put(`/admin/comments/${commentToken}/status`, { status });
        return response.data;
    },

    async deleteComment(commentToken) {
        const response = await api.delete(`/admin/comments/${commentToken}`);
        return response.data;
    },
};


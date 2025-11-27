import api from './api';

export const blogService = {
    async getPublishedBlogs() {
        const response = await api.get('/blogs');
        return response.data;
    },

    async getMyBlogs() {
        const response = await api.get('/blog/my-blogs');
        return response.data;
    },

    async getBlog(blogToken) {
        const response = await api.get(`/blog/${blogToken}`);
        return response.data;
    },

    async createBlog(data) {
        const formData = new FormData();
        formData.append('blogTitle', data.blogTitle);
        formData.append('blogContent', data.blogContent);
        formData.append('blogImage', data.blogImage);
        formData.append('blogSlug', data.blogSlug);
        data.categories.forEach((cat, index) => {
            formData.append(`categories[${index}]`, cat);
        });

        const response = await api.post('/blog/create', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });
        return response.data;
    },

    async updateBlog(blogToken, data) {
        const formData = new FormData();
        
        // TÜM alanları gönder - boş olsa bile
        if (data.blogTitle !== undefined && data.blogTitle !== null) {
            formData.append('blogTitle', String(data.blogTitle).trim());
        }
        if (data.blogContent !== undefined && data.blogContent !== null) {
            formData.append('blogContent', String(data.blogContent).trim());
        }
        if (data.blogSlug !== undefined && data.blogSlug !== null) {
            formData.append('blogSlug', String(data.blogSlug).trim());
        }
        
        // Resim varsa ekle
        if (data.blogImage && data.blogImage instanceof File) {
            formData.append('blogImage', data.blogImage);
        }
        
        // Kategorileri ekle - MUTLAKA gönder
        if (data.categories && Array.isArray(data.categories) && data.categories.length > 0) {
            data.categories.forEach((cat, index) => {
                formData.append(`categories[${index}]`, String(cat));
            });
        }
        
        // Laravel'de PUT request ile FormData sorun olabiliyor, POST kullan ve _method ekle
        formData.append('_method', 'PUT');
        
        // Debug: FormData içeriğini kontrol et
        console.log('FormData gönderiliyor:');
        for (let pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }
        
        // POST route kullan (routes/api.php'de tanımlı)
        const response = await api.post(`/blog/${blogToken}`, formData);
        return response.data;
    },

    async deleteBlog(blogToken) {
        const response = await api.delete(`/blog/${blogToken}`);
        return response.data;
    },

    async publishBlog(blogToken) {
        const response = await api.post(`/blog/${blogToken}/publish`);
        return response.data;
    },

    async unpublishBlog(blogToken) {
        const response = await api.post(`/blog/${blogToken}/unpublish`);
        return response.data;
    },

    async getCategories() {
        const response = await api.get('/blog/categories');
        return response.data;
    },

    async getBlogBySlug(blogSlug) {
        const response = await api.get(`/blog/slug/${blogSlug}`);
        return response.data;
    },

    async createComment(blogToken, commentContent) {
        const response = await api.post(`/blog-comments/${blogToken}`, {
            commentContent,
        });
        return response.data;
    },

    async getComments(blogToken) {
        const response = await api.get(`/blog-comments/${blogToken}`);
        return response.data;
    },

    async deleteComment(commentToken) {
        const response = await api.delete(`/blog-comments/${commentToken}`);
        return response.data;
    },
};


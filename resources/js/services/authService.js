import api from './api';

export const authService = {
    async login(emailOrPhone, password) {
        const response = await api.post('/auth/login', {
            emailOrPhone,
            password,
        });
        
        if (response.data.success) {
            localStorage.setItem('auth_token', response.data.data.token);
            localStorage.setItem('auth_user', JSON.stringify(response.data.data.user));
        }
        
        return response.data;
    },

    async register(userData) {
        const response = await api.post('/auth/register', userData);
        
        if (response.data.success) {
            localStorage.setItem('auth_token', response.data.data.token);
            localStorage.setItem('auth_user', JSON.stringify(response.data.data.user));
        }
        
        return response.data;
    },

    async logout() {
        try {
            await api.post('/auth/logout');
        } catch (error) {
            console.error('Logout error:', error);
        } finally {
            localStorage.removeItem('auth_token');
            localStorage.removeItem('auth_user');
        }
    },

    async me() {
        const response = await api.get('/auth/me');
        return response.data;
    },

    isAuthenticated() {
        return !!localStorage.getItem('auth_token');
    },

    getUser() {
        const user = localStorage.getItem('auth_user');
        return user ? JSON.parse(user) : null;
    },

    async sendVerificationCode(userToken) {
        const response = await api.post('/auth/send-verification-code', {
            userToken,
        });
        return response.data;
    },

    async verifyEmail(userToken, code) {
        const response = await api.post('/auth/verify-email', {
            userToken,
            code,
        });
        
        if (response.data.success) {
            localStorage.setItem('auth_token', response.data.data.token);
            localStorage.setItem('auth_user', JSON.stringify(response.data.data.user));
        }
        
        return response.data;
    },

    async updateProfile(profileData) {
        const response = await api.put('/auth/profile', profileData);
        
        if (response.data.success) {
            localStorage.setItem('auth_user', JSON.stringify(response.data.data));
        }
        
        return response.data;
    },

    async updateProfilePicture(file) {
        const formData = new FormData();
        formData.append('pp', file);
        
        const response = await api.post('/auth/profile/picture', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });
        
        if (response.data.success) {
            localStorage.setItem('auth_user', JSON.stringify(response.data.data));
        }
        
        return response.data;
    },

    isAdmin() {
        const user = this.getUser();
        return user && user.roleName === 'Admin';
    },

    isWriter() {
        const user = this.getUser();
        return user && user.roleName === 'Writer';
    },
};




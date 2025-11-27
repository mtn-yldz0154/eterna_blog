import api from './api';

export const notificationService = {
    async getNotifications() {
        const response = await api.get('/notifications');
        return response.data;
    },

    async getUnreadCount() {
        const response = await api.get('/notifications/unread-count');
        return response.data;
    },

    async markAsRead(notificationToken) {
        const response = await api.put(`/notifications/${notificationToken}/read`);
        return response.data;
    },

    async deleteNotification(notificationToken) {
        const response = await api.delete(`/notifications/${notificationToken}`);
        return response.data;
    },
};



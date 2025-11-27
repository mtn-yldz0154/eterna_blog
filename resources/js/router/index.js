import { createRouter, createWebHistory } from 'vue-router';
import Home from '../components/Home.vue';
import Login from '../components/auth/Login.vue';
import Register from '../components/auth/Register.vue';
import VerifyEmail from '../components/auth/VerifyEmail.vue';
import Profile from '../components/profile/Profile.vue';
import AdminPanel from '../components/admin/AdminPanel.vue';
import MyBlogs from '../components/blog/MyBlogs.vue';
import BlogDetail from '../components/blog/BlogDetail.vue';
import Notifications from '../components/Notifications.vue';
import { authService } from '../services/authService';
import alertify from 'alertifyjs';

const routes = [
    {
        path: '/',
        name: 'Home',
        component: Home,
    },
    {
        path: '/login',
        name: 'Login',
        component: Login,
        meta: { requiresGuest: true },
    },
    {
        path: '/register',
        name: 'Register',
        component: Register,
        meta: { requiresGuest: true },
    },
    {
        path: '/verify-email',
        name: 'VerifyEmail',
        component: VerifyEmail,
    },
    {
        path: '/profile',
        name: 'Profile',
        component: Profile,
        meta: { requiresAuth: true },
    },
    {
        path: '/panel',
        name: 'AdminPanel',
        component: AdminPanel,
        meta: { requiresAdmin: true },
    },
    {
        path: '/my-blogs',
        name: 'MyBlogs',
        component: MyBlogs,
        meta: { requiresAuth: true, requiresWriter: true },
    },
    {
        path: '/blog/:slug',
        name: 'BlogDetail',
        component: BlogDetail,
    },
    {
        path: '/notifications',
        name: 'Notifications',
        component: Notifications,
        meta: { requiresAuth: true },
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

// Navigation guard
router.beforeEach((to, from, next) => {
    const isAuthenticated = authService.isAuthenticated();
    const isAdmin = authService.isAdmin();
    const isWriter = authService.isWriter();

    if (to.meta.requiresGuest && isAuthenticated) {
        next('/');
    } else if (to.meta.requiresAuth && !isAuthenticated) {
        alertify.error('Bu sayfaya erişmek için giriş yapmalısınız');
        next('/login');
    } else if (to.meta.requiresAdmin && (!isAuthenticated || !isAdmin)) {
        alertify.error('Yetkisiz alana erişmeye çalıştınız');
        next('/');
    } else if (to.meta.requiresWriter && (!isAuthenticated || !isWriter)) {
        alertify.error('Bu sayfaya erişmek için yazar olmalısınız');
        next('/');
    } else {
        next();
    }
});

export default router;


import './bootstrap';
import { createApp } from 'vue';
import App from './App.vue';
import router from './router';
import alertify from 'alertifyjs';
import 'alertifyjs/build/css/alertify.min.css';
import 'alertifyjs/build/css/themes/default.min.css';

// Alertify.js yapılandırması
alertify.defaults.transition = 'slide';
alertify.defaults.theme.ok = 'btn btn-primary';
alertify.defaults.theme.cancel = 'btn btn-danger';
alertify.defaults.theme.input = 'form-control';

const app = createApp(App);
app.use(router);
app.mount('#app');

// Global olarak kullanılabilir hale getir
window.alertify = alertify;

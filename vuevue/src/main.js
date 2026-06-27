import { createApp } from 'vue';
import App from './App.vue'; // Assuming App.vue is your main component
import router from './router'; // Import the router configuration
import 'bootstrap/dist/css/bootstrap.css';
import 'bootstrap/dist/js/bootstrap.bundle.js';

const app = createApp(App);
app.use(router); // Use the router
app.mount('#myp');

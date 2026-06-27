import { createRouter, createWebHistory } from 'vue-router';
import Home from './views/home.vue';
import Destination from './views/destination.vue';
import About from './views/about.vue'
import Register from './views/register.vue';
import Login from './views/Login.vue';

const routes = [
  {
    path: '/',
    name: 'Home',
    component: Home
  },
  {
    path: '/destination',
    name: 'Destination',
    component: Destination
  },
  {
    path: '/about',
    name: 'About',
    component: About
  },
  {
    path: '/register',
    name: 'Register',
    component: Register
  },
  {
    path: '/Login',
    name: 'Login',
    component:Login
  }
 
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

export default router;

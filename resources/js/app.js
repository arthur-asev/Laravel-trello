
import './bootstrap';

import { createApp } from 'vue';
import { createRouter, createWebHistory } from 'vue-router';
import ExampleComponent from './components/ExampleComponent.vue';
import apolloClient from './apollo.js'
import MyComponent from './components/MyComponent.vue';


const routes = [
  // { path: '/', component: Home },
  { path: '/example', component: ExampleComponent },
  { path: '/test', component: MyComponent },
];

// Crie o roteador
const router = createRouter({
  history: createWebHistory(),
  routes,
});


const app = createApp({});
app.provide(apolloClient)
app.use(router);
app.mount('#app');

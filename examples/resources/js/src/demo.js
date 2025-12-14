import * as Vue from 'vue';
import axios from 'axios';
import {$request} from './functions.js';
import App from './App.vue';

window.Axios=axios;
window.$request=$request;

const app=Vue.createApp(App);
app.mount('#app');
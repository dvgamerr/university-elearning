import './bootstrap';
import '../sass/app.scss';
import * as Vue from 'vue';
import ExampleComponent from './components/ExampleComponent.vue';

window.Vue = Vue;

const example = document.querySelector('#app example-component');
if (example) {
    Vue.createApp(ExampleComponent).mount(example);
}

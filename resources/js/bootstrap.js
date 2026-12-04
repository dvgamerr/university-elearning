import axios from 'axios';
import jQuery from 'jquery';
import lodash from 'lodash';
import Popper from 'popper.js';
import 'bootstrap';

window._ = lodash;
window.Popper = Popper;
window.$ = window.jQuery = jQuery;
window.axios = axios;

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

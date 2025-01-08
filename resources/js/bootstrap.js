import axios from 'axios';
import _ from 'lodash';
import * as Popper from '@popperjs/core';
import $ from 'jquery';
import 'bootstrap';
import 'jquery.easing';


window._ = _;
window.Popper = Popper;
window.$ = window.jQuery = $;
window.bootstrap = bootstrap;
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

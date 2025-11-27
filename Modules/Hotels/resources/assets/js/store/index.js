import { createStore } from 'vuex';
import admin from './admin';
import client from './client';

export default createStore({
  modules: {
    admin,
    client,
  },
});

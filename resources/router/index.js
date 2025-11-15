import Vue from 'vue';
import Router from 'vue-router';
import MainMenu from '../views/MainMenu.vue';
import TableManagement from '../views/TableManagement.vue';

Vue.use(Router);

export default new Router({
  mode: 'history',
  routes: [
    {
      path: '/',
      name: 'MainMenu',
      component: MainMenu,
    },
    {
      path: '/table-management/:id',
      name: 'TableManagement',
      component: TableManagement,
      props: true,
    },
  ],
});

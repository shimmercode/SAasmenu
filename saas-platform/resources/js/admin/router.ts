import type { RouteRecordRaw } from 'vue-router'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'admin-dashboard',
    component: () => import('./pages/Dashboard.vue'),
  },
  {
    path: '/tenants',
    name: 'admin-tenants',
    component: () => import('./pages/Tenants.vue'),
  },
  {
    path: '/subscriptions',
    name: 'admin-subscriptions',
    component: () => import('./pages/Subscriptions.vue'),
  },
  {
    path: '/plans',
    name: 'admin-plans',
    component: () => import('./pages/Plans.vue'),
  },
  {
    path: '/payments',
    name: 'admin-payments',
    component: () => import('./pages/Payments.vue'),
  },
  {
    path: '/themes',
    name: 'admin-themes',
    component: () => import('./pages/Themes.vue'),
  },
]

export default routes

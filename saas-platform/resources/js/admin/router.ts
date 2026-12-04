import type { RouteRecordRaw } from 'vue-router'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'admin-dashboard',
    component: () => import('./pages/Dashboard.vue'),
    meta: { title: 'داشبورد کلان', breadcrumb: 'داشبورد' },
  },
  {
    path: '/dashboard',
    redirect: '/',
  },
  {
    path: '/themes',
    name: 'admin-themes',
    component: () => import('./pages/Themes.vue'),
    meta: { title: 'گالری قالب‌های منو', breadcrumb: 'گالری قالب‌ها' },
  },
  {
    path: '/tenants',
    name: 'admin-tenants',
    component: () => import('./pages/Tenants.vue'),
    meta: { title: 'مدیریت رستوران‌ها و مستاجران', breadcrumb: 'رستوران‌ها' },
  },
  {
    path: '/subscriptions',
    name: 'admin-subscriptions',
    component: () => import('./pages/Subscriptions.vue'),
    meta: { title: 'مدیریت اشتراک‌ها', breadcrumb: 'اشتراک‌ها' },
  },
  {
    path: '/plans',
    name: 'admin-plans',
    component: () => import('./pages/Plans.vue'),
    meta: { title: 'مدیریت پلن‌های اشتراک', breadcrumb: 'پلن‌ها' },
  },
  {
    path: '/payments',
    name: 'admin-payments',
    component: () => import('./pages/Payments.vue'),
    meta: { title: 'گزارش و تاریخچه پرداخت‌ها', breadcrumb: 'پرداخت‌ها' },
  },
  {
    path: '/users',
    name: 'admin-users',
    component: () => import('./pages/Users.vue'),
    meta: { title: 'مدیریت کاربران پلتفرم', breadcrumb: 'کاربران' },
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
]

export default routes

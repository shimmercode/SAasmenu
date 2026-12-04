import type { RouteRecordRaw } from 'vue-router'

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    name: 'home',
    component: () => import('./pages/Home.vue'),
  },
  {
    path: '/themes',
    name: 'public-themes',
    component: () => import('./pages/PublicThemes.vue'),
  },
  {
    path: '/demo/:slug',
    name: 'demo-view',
    component: () => import('./pages/DemoView.vue'),
  },
  {
    path: '/login',
    name: 'login',
    component: () => import('./pages/Login.vue'),
  },
  {
    path: '/register',
    name: 'register',
    component: () => import('./pages/Register.vue'),
  },
  {
    path: '/onboarding',
    name: 'onboarding',
    component: () => import('./pages/Onboarding.vue'),
    meta: { requiresAuth: true, breadcrumb: 'راه‌اندازی رستوران' },
  },
  {
    path: '/dashboard',
    name: 'dashboard',
    component: () => import('./pages/Dashboard.vue'),
    meta: { requiresAuth: true, breadcrumb: 'داشبورد رستوران' },
  },
  {
    path: '/categories',
    name: 'categories',
    component: () => import('./pages/Categories.vue'),
    meta: { requiresAuth: true, breadcrumb: 'دسته‌بندی‌ها' },
  },
  {
    path: '/products',
    name: 'products',
    component: () => import('./pages/Products.vue'),
    meta: { requiresAuth: true, breadcrumb: 'محصولات منو' },
  },
  {
    path: '/panel/themes',
    name: 'panel-themes',
    component: () => import('./pages/Themes.vue'),
    meta: { requiresAuth: true, breadcrumb: 'انتخاب قالب منو' },
  },
  {
    path: '/restaurant',
    name: 'restaurant',
    component: () => import('./pages/Restaurant.vue'),
    meta: { requiresAuth: true, breadcrumb: 'اطلاعات و انتشار رستوران' },
  },
  {
    path: '/domains',
    name: 'domains',
    component: () => import('./pages/Domains.vue'),
    meta: { requiresAuth: true, breadcrumb: 'دامنه‌ها' },
  },
  {
    path: '/qr',
    name: 'qr',
    component: () => import('./pages/QrCodes.vue'),
    meta: { requiresAuth: true, breadcrumb: 'کد QR منو' },
  },
  {
    path: '/media',
    name: 'media',
    component: () => import('./pages/Media.vue'),
    meta: { requiresAuth: true, breadcrumb: 'مدیریت فایل‌ها' },
  },
  {
    path: '/subscription',
    name: 'subscription',
    component: () => import('./pages/Subscription.vue'),
    meta: { requiresAuth: true, breadcrumb: 'اشتراک و پرداخت' },
  },
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
]

export default routes

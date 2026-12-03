import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'welcome', component: () => import('@/views/WelcomeView.vue'), meta: { guest: true } },
    { path: '/login', name: 'login', component: () => import('@/views/LoginView.vue'), meta: { guest: true } },
    { path: '/register', name: 'register', component: () => import('@/views/RegisterView.vue'), meta: { guest: true } },
    {
      path: '/app',
      component: () => import('@/layouts/AppLayout.vue'),
      meta: { requiresAuth: true },
      children: [
        { path: '', name: 'dashboard', component: () => import('@/views/DashboardView.vue') },
        { path: 'items', name: 'items', component: () => import('@/views/ItemsListView.vue') },
        { path: 'items/new', name: 'item-new', component: () => import('@/views/ItemFormView.vue') },
        { path: 'items/:id(\\d+)', name: 'item-show', component: () => import('@/views/ItemDetailView.vue') },
        { path: 'items/:id(\\d+)/edit', name: 'item-edit', component: () => import('@/views/ItemFormView.vue') },
        { path: 'history', name: 'history', component: () => import('@/views/HistoryView.vue') },
        { path: 'chat', name: 'chat', component: () => import('@/views/ChatView.vue'), meta: { fullscreen: true } },
        { path: 'chat/history', name: 'chat-history', component: () => import('@/views/ChatHistoryView.vue'), meta: { fullscreen: true } },
        { path: 'chat/:id(\\d+)', name: 'chat-show', component: () => import('@/views/ChatView.vue'), meta: { fullscreen: true } },
        { path: 'profile', name: 'profile', component: () => import('@/views/ProfileView.vue') },
      ],
    },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuth()

  if (to.meta.requiresAuth) {
    if (!auth.isLoggedIn.value) {
      return { name: 'login', query: { redirect: to.fullPath } }
    }
    if (!auth.user.value) {
      try {
        await auth.fetchUser()
      } catch {
        auth.clearSession()
        return { name: 'login' }
      }
    }
  }

  if (to.meta.guest && auth.isLoggedIn.value) {
    return { name: 'dashboard' }
  }
})

export default router

import { createRouter, createWebHistory } from 'vue-router'
import { useAuth } from '@/stores/auth'

const ComingSoon = () => import('@/views/ComingSoonView.vue')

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
        { path: 'items', name: 'items', component: ComingSoon, props: { title: 'My waiting list' } },
        { path: 'items/new', name: 'item-new', component: ComingSoon, props: { title: 'Add waiting item' } },
        { path: 'items/:id', name: 'item-show', component: ComingSoon, props: { title: 'Item details' } },
        { path: 'history', name: 'history', component: ComingSoon, props: { title: 'History' } },
        { path: 'profile', name: 'profile', component: ComingSoon, props: { title: 'My profile' } },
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

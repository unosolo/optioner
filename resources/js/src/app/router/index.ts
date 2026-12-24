import {
  createRouter,
  createWebHistory,
} from 'vue-router'

import LoginPage from '@/features/auth/presentation/LoginPage.vue'
import ComparisonPage from '@/features/comparisons/presentation/ComparisonPage.vue'
import CatalogPage from '@/features/comparisons/presentation/CatalogPage.vue'
import SetupPage from '@/features/comparisons/presentation/SetupPage.vue'
import ResultsPage from '@/features/comparisons/presentation/ResultsPage.vue'

const router = createRouter({
  history: createWebHistory(),

  routes: [
    {
      path: '/login',
      name: 'login',
      component: LoginPage,
      meta: {
        guestOnly: true,
      },
    },
    {
      path: '/comparison',
      component: ComparisonPage,
      meta: {
        requiresAuth: true,
      },
      children: [
        {
          path: '',
          redirect: '/comparison/catalog',
        },
        {
          path: 'catalog',
          name: 'comparison.catalog',
          component: CatalogPage,
        },
        {
          path: 'setup',
          name: 'comparison.setup',
          component: SetupPage,
        },
        {
          path: 'results',
          name: 'comparison.results',
          component: ResultsPage,
        },
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      redirect: '/comparison/catalog',
    },
  ],
})

export default router

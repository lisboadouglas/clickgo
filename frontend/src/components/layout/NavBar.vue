<template>
  <nav class="bg-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex justify-between h-16">
        <div class="flex items-center">
          <router-link to="/dashboard" class="flex items-center">
            <svg class="h-8 w-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="ml-2 text-xl font-bold text-secondary-900">Click&Go</span>
          </router-link>

          <div class="hidden md:flex md:ml-10 md:space-x-8">
            <router-link to="/dashboard"
              class="inline-flex items-center px-1 pt-1 text-sm font-medium transition-colors"
              :class="isActive('/dashboard') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-secondary-600 hover:text-secondary-900'">
              Dashboard
            </router-link>
            <router-link to="/travel/new"
              class="inline-flex items-center px-1 pt-1 text-sm font-medium transition-colors"
              :class="isActive('/travel/new') ? 'text-primary-600 border-b-2 border-primary-600' : 'text-secondary-600 hover:text-secondary-900'">
              Nova Viagem
            </router-link>
          </div>
        </div>

        <div class="flex items-center">
          <div class="hidden md:flex md:items-center md:space-x-4">
            <div class="text-sm text-secondary-700">
              Olá, <span class="font-medium text-secondary-900">{{ userName }}</span>
            </div>
            <button @click="handleLogout" class="btn btn-secondary text-sm">
              Sair
            </button>
          </div>

          <div class="flex items-center md:hidden">
            <button @click="mobileMenuOpen = !mobileMenuOpen"
              class="inline-flex items-center justify-center p-2 rounded-md text-secondary-400 hover:text-secondary-500 hover:bg-secondary-100">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 6h16M4 12h16M4 18h16" />
                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <Transition name="mobile-menu">
      <div v-if="mobileMenuOpen" class="md:hidden border-t border-secondary-200">
        <div class="pt-2 pb-3 space-y-1">
          <router-link to="/dashboard" class="block pl-3 pr-4 py-2 text-base font-medium transition-colors"
            :class="isActive('/dashboard') ? 'bg-primary-50 border-l-4 border-primary-600 text-primary-700' : 'text-secondary-600 hover:bg-secondary-50 hover:text-secondary-900'"
            @click="mobileMenuOpen = false">
            Dashboard
          </router-link>
          <router-link to="/travel/new" class="block pl-3 pr-4 py-2 text-base font-medium transition-colors"
            :class="isActive('/travel/new') ? 'bg-primary-50 border-l-4 border-primary-600 text-primary-700' : 'text-secondary-600 hover:bg-secondary-50 hover:text-secondary-900'"
            @click="mobileMenuOpen = false">
            Nova Viagem
          </router-link>
        </div>
        <div class="pt-4 pb-3 border-t border-secondary-200">
          <div class="px-4">
            <div class="text-base font-medium text-secondary-900">{{ userName }}</div>
            <div class="text-sm text-secondary-500">{{ userEmail }}</div>
          </div>
          <div class="mt-3 px-4">
            <button @click="handleLogout" class="btn btn-secondary w-full">
              Sair
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </nav>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

const mobileMenuOpen = ref(false)
const userName = computed(() => authStore.user?.name || 'Usuário')
const userEmail = computed(() => authStore.user?.email || '')

const isActive = (path) => {
  return route.path === path || route.path.startsWith(path)
}

const handleLogout = () => {
  authStore.logout()
  router.push('/login')
}
</script>

<style scoped>
.mobile-menu-enter-active,
.mobile-menu-leave-active {
  transition: all 0.3s ease;
  max-height: 500px;
  overflow: hidden;
}

.mobile-menu-enter-from,
.mobile-menu-leave-to {
  max-height: 0;
  opacity: 0;
}
</style>

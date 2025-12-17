<template>
  <MainLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 class="text-3xl font-bold text-secondary-900">Dashboard</h1>
          <p class="mt-2 text-sm text-secondary-600">
            Gerencie suas solicitações de viagem
          </p>
        </div>
        <div class="mt-4 sm:mt-0">
          <router-link to="/travel/new" class="btn btn-primary">
            <svg class="h-5 w-5 mr-2 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nova Viagem
          </router-link>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="card p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 bg-warning-100 rounded-lg p-3">
              <svg class="h-8 w-8 text-warning-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-secondary-500">Pendentes</p>
              <p class="text-2xl font-bold text-secondary-900">{{ stats.pending }}</p>
            </div>
          </div>
        </div>

        <div class="card p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 bg-success-100 rounded-lg p-3">
              <svg class="h-8 w-8 text-success-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-secondary-500">Aprovadas</p>
              <p class="text-2xl font-bold text-secondary-900">{{ stats.approved }}</p>
            </div>
          </div>
        </div>

        <div class="card p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 bg-danger-100 rounded-lg p-3">
              <svg class="h-8 w-8 text-danger-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-secondary-500">Canceladas</p>
              <p class="text-2xl font-bold text-secondary-900">{{ stats.cancelled }}</p>
            </div>
          </div>
        </div>

        <div class="card p-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 bg-secondary-100 rounded-lg p-3">
              <svg class="h-8 w-8 text-secondary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-secondary-500">Total</p>
              <p class="text-2xl font-bold text-secondary-900">{{ stats.total }}</p>
            </div>
          </div>
        </div>
      </div>

      <TravelFilters :filters="travelStore.filters" @update:filters="handleFilterUpdate" />

      <LoadingSpinner v-if="travelStore.loading" text="Carregando viagens..." />

      <TravelTable v-else :travels="travelStore.travels" />
    </div>
  </MainLayout>
</template>

<script setup>
import { computed, onMounted } from 'vue'
import { useTravelStore } from '@/stores/travelStore'
import { useAuthStore } from '@/stores/authStore'
import MainLayout from '@/components/layout/MainLayout.vue'
import TravelFilters from '@/components/travel/TravelFilters.vue'
import TravelTable from '@/components/travel/TravelTable.vue'
import LoadingSpinner from '@/components/common/LoadingSpinner.vue'
import { TRAVEL_STATUS } from '@/constants/travelStatus'

const travelStore = useTravelStore()
const authStore = useAuthStore()



const stats = computed(() => {
  const travels = travelStore.travels
  return {
    total: travels.length,
    pending: travels.filter(t => t.status === TRAVEL_STATUS.REQUESTED).length,
    approved: travels.filter(t => t.status === TRAVEL_STATUS.APPROVED).length,
    cancelled: travels.filter(t => t.status === TRAVEL_STATUS.CANCELLED).length,
  }
})

const handleFilterUpdate = (newFilters) => {
  travelStore.setFilters(newFilters)
  travelStore.fetchTravels()
}

onMounted(async () => {
  await authStore.loadUser()
  await travelStore.fetchTravels()
})


</script>

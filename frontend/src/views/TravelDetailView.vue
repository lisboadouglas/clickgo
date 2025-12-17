<template>
  <MainLayout>
    <div class="max-w-4xl mx-auto">
      <div class="mb-8">
        <router-link to="/dashboard" class="inline-flex items-center text-sm text-primary-600 hover:text-primary-700">
          <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Voltar ao Dashboard
        </router-link>
      </div>

      <LoadingSpinner v-if="travelStore.loading && !travelStore.currentTravel" text="Carregando detalhes..." />

      <div v-else-if="travelStore.currentTravel" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between">
          <div>
            <h1 class="text-3xl font-bold text-secondary-900">
              {{ travelStore.currentTravel.destination }}
            </h1>
            <p class="mt-2 text-sm text-secondary-600">
              Criada em {{ formatDateTime(travelStore.currentTravel.created_at) }}
            </p>
          </div>
          <div class="mt-4 sm:mt-0">
            <StatusBadge :status="travelStore.currentTravel.status" />
          </div>
        </div>

        <div class="card p-6">
          <h2 class="text-xl font-semibold text-secondary-900 mb-4">Informações da Viagem</h2>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <div class="flex items-start">
                <div class="flex-shrink-0 bg-primary-100 rounded-lg p-2">
                  <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-secondary-500">Destino</p>
                  <p class="mt-1 text-base text-secondary-900">{{ travelStore.currentTravel.destination }}</p>
                </div>
              </div>
            </div>

            <div>
              <div class="flex items-start">
                <div class="flex-shrink-0 bg-primary-100 rounded-lg p-2">
                  <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-secondary-500">Período</p>
                  <p class="mt-1 text-base text-secondary-900">
                    {{ formatDate(travelStore.currentTravel.departure_date) }} até {{
                      formatDate(travelStore.currentTravel.return_date) }}
                  </p>
                  <p class="text-sm text-secondary-600">
                    ({{ calculateDays(travelStore.currentTravel.departure_date, travelStore.currentTravel.return_date)
                    }} dias)
                  </p>
                </div>
              </div>
            </div>

            <div>
              <div class="flex items-start">
                <div class="flex-shrink-0 bg-primary-100 rounded-lg p-2">
                  <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-secondary-500">Solicitante</p>
                  <p class="mt-1 text-base text-secondary-900">{{ travelStore.currentTravel.user.name }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-if="travelStore.currentTravel.status === 'requested'" class="card p-6">
          <h3 class="text-lg font-semibold text-secondary-900 mb-4">Ações</h3>
          <div class="flex items-center gap-4">
            <button v-if="canApprove" @click="showApproveModal = true" class="btn btn-success"
              :disabled="travelStore.loading">
              Aprovar Viagem
            </button>
            <button @click="showCancelModal = true" class="btn btn-danger" :disabled="travelStore.loading">
              Cancelar Viagem
            </button>
          </div>
        </div>
      </div>

      <div v-else class="card p-8 text-center">
        <p class="text-secondary-600">Viagem não encontrada</p>
      </div>
    </div>

    <ModalDialog v-model="showApproveModal" title="Confirmar Aprovação" size="md">
      <div class="space-y-4">
        <p class="text-secondary-700">
          Tem certeza que deseja aprovar esta solicitação de viagem?
        </p>

        <div class="bg-success-50 border border-success-200 rounded-lg p-4">
          <p class="text-sm text-success-800">
            Após a aprovação, o solicitante não poderá mais cancelar esta viagem.
          </p>
        </div>
      </div>

      <template #footer>
        <button @click="showApproveModal = false" class="btn btn-secondary" :disabled="travelStore.loading">
          Não, voltar
        </button>

        <button @click="handleApprove" class="btn btn-success" :disabled="travelStore.loading">
          <span v-if="!travelStore.loading">Sim, aprovar</span>
          <span v-else>Aprovando...</span>
        </button>
      </template>
    </ModalDialog>


    <ModalDialog v-model="showCancelModal" title="Confirmar Cancelamento" size="md">
      <div class="space-y-4">
        <p class="text-secondary-700">
          Tem certeza que deseja cancelar esta solicitação de viagem?
        </p>
        <div class="bg-warning-50 border border-warning-200 rounded-lg p-4">
          <p class="text-sm text-warning-800">
            Esta ação não pode ser desfeita. A solicitação será marcada como cancelada.
          </p>
        </div>
      </div>

      <template #footer>
        <button @click="showCancelModal = false" class="btn btn-secondary" :disabled="travelStore.loading">
          Não, manter
        </button>
        <button @click="handleCancel" class="btn btn-danger" :disabled="travelStore.loading">
          <span v-if="!travelStore.loading">Sim, cancelar</span>
          <span v-else>Cancelando...</span>
        </button>
      </template>
    </ModalDialog>
  </MainLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { useTravelStore } from '@/stores/travelStore'
import { useToast } from '@/composables/useToast'
import { formatDate, formatDateTime, calculateDays } from '@/utils/formatters'

import MainLayout from '@/components/layout/MainLayout.vue'
import StatusBadge from '@/components/common/StatusBadge.vue'
import LoadingSpinner from '@/components/common/LoadingSpinner.vue'
import ModalDialog from '@/components/common/ModalDialog.vue'


const route = useRoute()
const router = useRouter()
const travelStore = useTravelStore()
const toast = useToast()
const authStore = useAuthStore()

const showApproveModal = ref(false)
const showCancelModal = ref(false)

const canApprove = computed(() => ['admin'].includes(authStore.user?.role));


const handleApprove = async () => {
  try {
    await travelStore.updateTravelStatus(route.params.id, 'approved')
    toast.success('Sucesso!', 'Viagem aprovada com sucesso')
    showApproveModal.value = false
    router.push('/travel/' + route.params.id)
  } catch (err) {
    toast.error('Erro', err.message || 'Erro ao aprovar viagem')
  }
}

const handleCancel = async () => {
  try {
    await travelStore.cancelTravel(route.params.id)
    toast.success('Sucesso!', 'Viagem cancelada com sucesso')
    showCancelModal.value = false
    router.push('/travel/' + route.params.id)
  } catch (err) {
    toast.error('Erro', err.message || 'Erro ao cancelar viagem')
  }
}



onMounted(async () => {
  await travelStore.fetchTravelById(route.params.id)
})
</script>

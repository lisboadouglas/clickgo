<template>
  <MainLayout>
    <div class="max-w-3xl mx-auto">
      <div class="mb-8">
        <router-link to="/dashboard" class="inline-flex items-center text-sm text-primary-600 hover:text-primary-700">
          <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          Voltar ao Dashboard
        </router-link>
        <h1 class="mt-4 text-3xl font-bold text-secondary-900">Nova Solicitação de Viagem</h1>
        <p class="mt-2 text-sm text-secondary-600">
          Preencha os detalhes da sua viagem para solicitar aprovação
        </p>
      </div>

      <div class="card p-8">
        <form @submit.prevent="handleSubmit" class="space-y-6">
          <div>
            <label for="destination" class="block text-sm font-medium text-secondary-700 mb-2">
              Destino *
            </label>
            <input id="destination" type="text" v-model="form.destination" required class="input"
              placeholder="Ex: São Paulo, SP" />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label for="departureDate" class="block text-sm font-medium text-secondary-700 mb-2">
                Data de Início *
              </label>
              <input id="departureDate" type="date" v-model="form.departureDate" required :min="minDate"
                class="input" />
            </div>

            <div>
              <label for="returnDate" class="block text-sm font-medium text-secondary-700 mb-2">
                Data de Término *
              </label>
              <input id="returnDate" type="date" v-model="form.returnDate" required :min="form.departureDate || minDate"
                class="input" />
            </div>
          </div>

          <div class="flex items-center justify-end gap-4 pt-4 border-t border-secondary-200">
            <router-link to="/dashboard" class="btn btn-secondary">
              Cancelar
            </router-link>
            <button type="submit" :disabled="travelStore.loading" class="btn btn-primary">
              <span v-if="!travelStore.loading">Enviar Solicitação</span>
              <span v-else class="flex items-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                  </path>
                </svg>
                Enviando...
              </span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useTravelStore } from '@/stores/travelStore'
import { useToast } from '@/composables/useToast'
import MainLayout from '@/components/layout/MainLayout.vue'

const router = useRouter()
const travelStore = useTravelStore()
const toast = useToast()

const form = ref({
  destination: '',
  departureDate: '',
  returnDate: '',
})


const minDate = computed(() => {
  const today = new Date()
  return today.toISOString().split('T')[0]
})

const handleSubmit = async () => {

  if (new Date(form.value.returnDate) < new Date(form.value.departureDate)) {
    toast.error('Erro ao criar viagem', 'A data de término deve ser posterior à data de início')
    return
  }

  try {
    await travelStore.createTravel({
      destination: form.value.destination,
      departure_date: form.value.departureDate,
      return_date: form.value.returnDate,
    })
    toast.success('Sucesso!', 'Solicitação de viagem criada com sucesso')
    router.push('/dashboard')
  } catch (err) {
    toast.error(
      'Erro ao criar viagem',
      err.response?.data?.message || 'Erro inesperado'
    )
  }
}
</script>

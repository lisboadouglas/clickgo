<template>
  <div class="card">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-secondary-200">
        <thead class="bg-secondary-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">
              Destino
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">
              Período
            </th>

            <th v-if="userRole === 'admin'"
              class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">
              Solicitante
            </th>

            <th class="px-6 py-3 text-left text-xs font-medium text-secondary-500 uppercase tracking-wider">
              Status
            </th>
            <th class="px-6 py-3 text-right text-xs font-medium text-secondary-500 uppercase tracking-wider">
              Ações
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-secondary-200">
          <tr v-for="travel in travels" :key="travel.id" class="hover:bg-secondary-50 transition-colors">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10 flex items-center justify-center bg-primary-100 rounded-lg">
                  <svg class="h-6 w-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
                <div class="ml-4">
                  <div class="text-sm font-medium text-secondary-900">
                    {{ travel.destination }}
                  </div>
                  <div class="text-sm text-secondary-500">
                    {{ travel.userName }}
                  </div>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm text-secondary-900">
                {{ formatDate(travel.departure_date) }}
              </div>
              <div class="text-sm text-secondary-500">
                até {{ formatDate(travel.return_date) }}
              </div>
            </td>

            <td v-if="userRole === 'admin'" class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm text-secondary-900">
                {{ travel.user.name }}
              </div>
              <div class="text-sm text-secondary-500">
                {{ travel.user.email }}
              </div>
            </td>

            <td class="px-6 py-4 whitespace-nowrap">
              <StatusBadge :status="travel.status" />
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <router-link :to="`/travel/${travel.id}`"
                class="text-primary-600 hover:text-primary-900 transition-colors">
                Ver detalhes
              </router-link>
            </td>
          </tr>
          <tr v-if="travels.length === 0">
            <td colspan="6" class="px-6 py-8 text-center text-secondary-500">
              Nenhuma viagem encontrada
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import StatusBadge from '@/components/common/StatusBadge.vue'
import { formatDate, formatCurrency } from '@/utils/formatters'
import { useAuthStore } from '@/stores/authStore';
import { computed } from 'vue';

const authStore = useAuthStore();

const userRole = computed(() => authStore.user?.role || 'guest');
defineProps({
  travels: {
    type: Array,
    required: true
  }
})
</script>

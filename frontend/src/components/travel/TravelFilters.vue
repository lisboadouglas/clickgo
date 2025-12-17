<template>
  <div class="card p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium text-secondary-700 mb-2">
          Buscar
        </label>
        <input type="text" v-model="localFilters.search" @input="handleFilterChange"
          placeholder="Destino, objetivo ou usuário..." class="input" />
      </div>

      <div>
        <label class="block text-sm font-medium text-secondary-700 mb-2">
          Status
        </label>
        <select v-model="localFilters.status" @change="handleFilterChange" class="input">
          <option value="">Todos</option>
          <option value="requested">Pendente</option>
          <option value="approved">Aprovada</option>
          <option value="cancelled">Cancelada</option>
        </select>
      </div>

      <div class="flex items-end">
        <button @click="clearFilters" class="btn btn-secondary w-full">
          Limpar Filtros
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  filters: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['update:filters'])

const localFilters = ref({ ...props.filters })

watch(() => props.filters, (newFilters) => {
  localFilters.value = { ...newFilters }
}, { deep: true })

const handleFilterChange = () => {
  emit('update:filters', { ...localFilters.value })
}

const clearFilters = () => {
  localFilters.value = {
    search: '',
    status: ''
  }
  handleFilterChange()
}
</script>

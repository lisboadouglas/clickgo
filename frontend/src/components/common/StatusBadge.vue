<template>
  <span class="badge" :class="badgeClass">
    {{ statusText }}
  </span>
</template>

<script setup>
import { computed } from 'vue'
import { TRAVEL_STATUS_META } from '@/constants/travelStatusMeta'

const props = defineProps({
  status: {
    type: String,
    required: true,
    validator: (value) => ['requested', 'approved', 'cancelled'].includes(value)
  }
})

const meta = computed(() => {
  return (
    TRAVEL_STATUS_META[props.status] ?? {
      label: props.status,
      class: 'badge-unknown',
    }
  )
})

const statusText = computed(() => {
  const texts = {
    requested: 'Solicitada',
    approved: 'Aprovada',
    cancelled: 'Cancelada'
  }
  return texts[props.status]
})
</script>

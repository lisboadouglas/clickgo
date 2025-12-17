<template>
  <span class="badge" :class="badgeClass">
    {{ statusText }}
  </span>
</template>

<script setup>
import { computed } from 'vue'
import { TRAVEL_STATUS_META } from '@/constants/travelStatusMeta'
import { TRAVEL_STATUS } from '@/constants/travelStatus'

const props = defineProps({
  status: {
    type: String,
    required: true,
    validator: (value) =>
      Object.values(TRAVEL_STATUS).includes(value),
  },
})

const meta = computed(() => {
  return (
    TRAVEL_STATUS_META[props.status] ?? {
      label: props.status,
      class: 'badge-unknown',
    }
  )
})

const badgeClass = computed(() => meta.value.class)
const statusText = computed(() => meta.value.label)
</script>

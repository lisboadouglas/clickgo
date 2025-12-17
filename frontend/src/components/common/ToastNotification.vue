<template>
  <Transition name="toast">
    <div
      v-if="visible"
      class="fixed top-4 right-4 z-50 max-w-md w-full shadow-lg rounded-lg pointer-events-auto"
      :class="bgColorClass"
    >
      <div class="p-4">
        <div class="flex items-start">
          <div class="flex-shrink-0">
            <component :is="iconComponent" :class="iconColorClass" class="h-6 w-6" />
          </div>
          <div class="ml-3 w-0 flex-1">
            <p class="text-sm font-medium" :class="titleColorClass">
              {{ title }}
            </p>
            <p v-if="message" class="mt-1 text-sm" :class="messageColorClass">
              {{ message }}
            </p>
          </div>
          <div class="ml-4 flex-shrink-0 flex">
            <button
              @click="close"
              class="inline-flex rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2"
              :class="closeButtonClass"
            >
              <span class="sr-only">Fechar</span>
              <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, computed, watch, onMounted, h } from 'vue'

const props = defineProps({
  type: {
    type: String,
    default: 'success',
    validator: (value) => ['success', 'error', 'warning', 'info'].includes(value)
  },
  title: {
    type: String,
    required: true
  },
  message: {
    type: String,
    default: ''
  },
  duration: {
    type: Number,
    default: 5000
  }
})

const emit = defineEmits(['close'])

const visible = ref(false)
let timer = null

const bgColorClass = computed(() => {
  const colors = {
    success: 'bg-success-50 border border-success-200',
    error: 'bg-danger-50 border border-danger-200',
    warning: 'bg-warning-50 border border-warning-200',
    info: 'bg-primary-50 border border-primary-200'
  }
  return colors[props.type]
})

const iconColorClass = computed(() => {
  const colors = {
    success: 'text-success-600',
    error: 'text-danger-600',
    warning: 'text-warning-600',
    info: 'text-primary-600'
  }
  return colors[props.type]
})

const titleColorClass = computed(() => {
  const colors = {
    success: 'text-success-900',
    error: 'text-danger-900',
    warning: 'text-warning-900',
    info: 'text-primary-900'
  }
  return colors[props.type]
})

const messageColorClass = computed(() => {
  const colors = {
    success: 'text-success-700',
    error: 'text-danger-700',
    warning: 'text-warning-700',
    info: 'text-primary-700'
  }
  return colors[props.type]
})

const closeButtonClass = computed(() => {
  const colors = {
    success: 'text-success-500 hover:text-success-600 focus:ring-success-500',
    error: 'text-danger-500 hover:text-danger-600 focus:ring-danger-500',
    warning: 'text-warning-500 hover:text-warning-600 focus:ring-warning-500',
    info: 'text-primary-500 hover:text-primary-600 focus:ring-primary-500'
  }
  return colors[props.type]
})

const iconComponent = computed(() => {
  const icons = {
    success: () => h('svg', { class: 'h-6 w-6', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M5 13l4 4L19 7' })
    ]),
    error: () => h('svg', { class: 'h-6 w-6', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M6 18L18 6M6 6l12 12' })
    ]),
    warning: () => h('svg', { class: 'h-6 w-6', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' })
    ]),
    info: () => h('svg', { class: 'h-6 w-6', fill: 'none', viewBox: '0 0 24 24', stroke: 'currentColor' }, [
      h('path', { 'stroke-linecap': 'round', 'stroke-linejoin': 'round', 'stroke-width': '2', d: 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' })
    ])
  }
  return icons[props.type]
})

const close = () => {
  visible.value = false
  if (timer) {
    clearTimeout(timer)
  }
  emit('close')
}

onMounted(() => {
  visible.value = true
  if (props.duration > 0) {
    timer = setTimeout(() => {
      close()
    }, props.duration)
  }
})
</script>

<style scoped>
.toast-enter-active,
.toast-leave-active {
  transition: all 0.3s ease;
}

.toast-enter-from {
  transform: translateX(100%);
  opacity: 0;
}

.toast-leave-to {
  transform: translateX(100%);
  opacity: 0;
}
</style>

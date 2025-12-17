<template>
  <Teleport to="body">
    <Transition name="modal">
      <div
        v-if="modelValue"
        class="fixed inset-0 z-50 overflow-y-auto"
        @click.self="closeOnBackdrop && close()"
      >
        <div class="flex min-h-screen items-center justify-center p-4">
          <Transition name="modal-backdrop">
            <div
              v-if="modelValue"
              class="fixed inset-0 bg-secondary-900 bg-opacity-50 transition-opacity"
              @click="closeOnBackdrop && close()"
            ></div>
          </Transition>

          <Transition name="modal-content">
            <div
              v-if="modelValue"
              class="relative bg-white rounded-lg shadow-xl max-w-lg w-full z-10"
              :class="sizeClass"
            >
              <div class="flex items-center justify-between p-6 border-b border-secondary-200">
                <h3 class="text-xl font-semibold text-secondary-900">
                  {{ title }}
                </h3>
                <button
                  v-if="showClose"
                  @click="close"
                  class="text-secondary-400 hover:text-secondary-600 transition-colors"
                >
                  <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>

              <div class="p-6">
                <slot></slot>
              </div>

              <div v-if="$slots.footer" class="flex items-center justify-end gap-3 p-6 border-t border-secondary-200">
                <slot name="footer"></slot>
              </div>
            </div>
          </Transition>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  modelValue: {
    type: Boolean,
    required: true
  },
  title: {
    type: String,
    required: true
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['sm', 'md', 'lg', 'xl'].includes(value)
  },
  closeOnBackdrop: {
    type: Boolean,
    default: true
  },
  showClose: {
    type: Boolean,
    default: true
  }
})

const emit = defineEmits(['update:modelValue', 'close'])

const sizeClass = computed(() => {
  const sizes = {
    sm: 'max-w-sm',
    md: 'max-w-lg',
    lg: 'max-w-2xl',
    xl: 'max-w-4xl'
  }
  return sizes[props.size]
})

const close = () => {
  emit('update:modelValue', false)
  emit('close')
}
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-backdrop-enter-active,
.modal-backdrop-leave-active {
  transition: opacity 0.3s ease;
}

.modal-backdrop-enter-from,
.modal-backdrop-leave-to {
  opacity: 0;
}

.modal-content-enter-active,
.modal-content-leave-active {
  transition: all 0.3s ease;
}

.modal-content-enter-from {
  opacity: 0;
  transform: scale(0.9);
}

.modal-content-leave-to {
  opacity: 0;
  transform: scale(0.9);
}
</style>

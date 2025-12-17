<template>
  <div id="app">
    <router-view />

    <div class="fixed top-0 right-0 z-50 p-4 space-y-4">
      <ToastNotification v-for="toast in toasts" :key="toast.id" :type="toast.type" :title="toast.title"
        :message="toast.message" :duration="toast.duration" @close="removeToast(toast.id)" />
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';
import { useAuthStore } from '@/stores/authStore';
import { useToast } from '@/composables/useToast'
import ToastNotification from '@/components/common/ToastNotification.vue'

const { toasts, removeToast } = useToast()
const authStore = useAuthStore();
onMounted(async () => {
  await authStore.loadUser();
});
</script>

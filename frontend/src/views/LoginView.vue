<template>
  <div
    class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-50 to-secondary-100 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
      <div class="text-center">
        <div class="flex justify-center">
          <div class="bg-primary-600 rounded-full p-3">
            <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
        </div>
        <h2 class="mt-6 text-3xl font-bold text-secondary-900">
          Click & Go
        </h2>
        <p class="mt-2 text-sm text-secondary-600">
          Faça login para acessar sua conta
        </p>
      </div>

      <div class="card p-8">
        <form @submit.prevent="handleLogin" class="space-y-6">
          <div>
            <label for="email" class="block text-sm font-medium text-secondary-700 mb-2">
              Email
            </label>
            <input id="email" type="email" v-model="form.email" required class="input" placeholder="seu@email.com" />
          </div>

          <div>
            <label for="password" class="block text-sm font-medium text-secondary-700 mb-2">
              Senha
            </label>
            <input id="password" type="password" v-model="form.password" required class="input"
              placeholder="••••••••" />
          </div>



          <button type="submit" :disabled="authStore.loading" class="btn btn-primary w-full">
            <span v-if="!authStore.loading">Entrar</span>
            <span v-else class="flex items-center justify-center">
              <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
              </svg>
              Entrando...
            </span>
          </button>
        </form>

        <div class="mt-6 text-center">
          <p class="text-sm text-secondary-600">
            Não tem uma conta?
            <router-link to="/register" class="font-medium text-primary-600 hover:text-primary-500">
              Cadastre-se
            </router-link>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import { useToast } from 'vue-toastification'

const router = useRouter()
const authStore = useAuthStore()
const toast = useToast()

const form = ref({
  email: '',
  password: ''
})

const handleLogin = async () => {
  const success = await authStore.login(form.value)
  if (success) {
    toast.success('Login realizado com sucesso')
    router.push('/dashboard')
  } else {
    toast.error(authStore.error || 'Erro ao realizar login')
  }
}
</script>

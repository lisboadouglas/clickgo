<template>
  <div
    class="min-h-screen flex items-center justify-center bg-gradient-to-br from-primary-50 to-secondary-100 px-4 sm:px-6 lg:px-8 py-12">
    <div class="max-w-md w-full space-y-8">
      <div class="text-center">
        <div class="flex justify-center">
          <div class="bg-primary-600 rounded-full p-3">
            <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
          </div>
        </div>
        <h2 class="mt-6 text-3xl font-bold text-secondary-900">
          Criar Conta
        </h2>
        <p class="mt-2 text-sm text-secondary-600">
          Cadastre-se para começar a usar o sistema
        </p>
      </div>

      <div class="card p-8">
        <form @submit.prevent="handleRegister" class="space-y-5">
          <div>
            <label for="name" class="block text-sm font-medium text-secondary-700 mb-2">
              Nome Completo
            </label>
            <input id="name" type="text" v-model="form.name" required class="input" placeholder="João Silva" />
          </div>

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
            <input id="password" type="password" v-model="form.password" required minlength="6" class="input"
              placeholder="Mínimo 6 caracteres" />
          </div>

          <div>
            <label for="confirmPassword" class="block text-sm font-medium text-secondary-700 mb-2">
              Confirmar Senha
            </label>
            <input id="confirmPassword" type="password" v-model="form.confirmPassword" required class="input"
              placeholder="Digite a senha novamente" />
          </div>

          <div v-if="error" class="bg-danger-50 border border-danger-200 rounded-lg p-3">
            <p class="text-sm text-danger-700">{{ error }}</p>
          </div>

          <div v-if="authStore.error" class="bg-danger-50 border border-danger-200 rounded-lg p-3">
            <p class="text-sm text-danger-700">{{ authStore.error }}</p>
          </div>

          <button type="submit" :disabled="authStore.loading" class="btn btn-primary w-full">
            <span v-if="!authStore.loading">Cadastrar</span>
            <span v-else class="flex items-center justify-center">
              <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
              </svg>
              Cadastrando...
            </span>
          </button>
        </form>

        <div class="mt-6 text-center">
          <p class="text-sm text-secondary-600">
            Já tem uma conta?
            <router-link to="/login" class="font-medium text-primary-600 hover:text-primary-500">
              Faça login
            </router-link>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/stores/authStore";
import { useToast } from "vue-toastification";

const router = useRouter();
const authStore = useAuthStore();
const toast = useToast();

const form = ref({
  name: "",
  email: "",
  password: "",
  confirmPassword: "",
});

const handleRegister = async () => {
  if (form.value.password !== form.value.confirmPassword) {
    toast.error("As senhas não coincidem");
    return;
  }

  if (form.value.password.length < 6) {
    toast.error("A senha deve ter no mínimo 6 caracteres");
    return;
  }

  const success = await authStore.register({
    name: form.value.name,
    email: form.value.email,
    password: form.value.password,
    password_confirmation: form.value.confirmPassword,
  });

  if (success) {
    toast.success("Conta criada com sucesso");
    router.push("/dashboard");
  } else {
    toast.error(authStore.error || "Erro ao criar conta");
  }
};
</script>

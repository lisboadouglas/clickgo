import { defineStore } from "pinia";
import { ref, computed } from "vue";
import { authService } from "@/services/authService";

export const useAuthStore = defineStore("auth", () => {
  const user = ref(null);
  const token = ref(localStorage.getItem("token") || null);
  const loading = ref(false);
  const error = ref(null);

  const isAuthenticated = computed(() => !!token.value);

  const login = async (credentials) => {
    loading.value = true;
    error.value = null;
    try {
      const { token: accessToken } = await authService.login(credentials);
      token.value = accessToken;
      localStorage.setItem("token", accessToken);

      await loadUser();
      return true;
    } catch (err) {
      error.value = err.response?.data?.message || "Erro ao fazer login";
      return false;
    } finally {
      loading.value = false;
    }
  };

  const register = async (userData) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await authService.register(userData);
      token.value = response.token;
      user.value = response.user;
      localStorage.setItem("token", response.token);
      return true;
    } catch (err) {
      error.value = err.message;
      return false;
    } finally {
      loading.value = false;
    }
  };

  const logout = () => {
    user.value = null;
    token.value = null;
    localStorage.removeItem("token");
  };

  const loadUser = async () => {
    if (!token.value) return;

    loading.value = true;
    try {
      const response = await authService.getUser();
      user.value = response.data;
    } catch (err) {
      logout();
    } finally {
      loading.value = false;
    }
  };

  return {
    user,
    token,
    loading,
    error,
    isAuthenticated,
    login,
    register,
    logout,
    loadUser,
  };
});

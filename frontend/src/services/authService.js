import api from "./api";

export const authService = {
  async login(credentials) {
    const { data } = await api.post("/auth/login", credentials);
    return {
      token: data.access_token,
      user: null,
    };
  },
  async register(payload) {
    const { data } = await api.post("/auth/register", payload);
    return {
      token: data.access_token,
    };
  },

  async getUser() {
    const { data } = await api.get("/auth/user");
    return data;
  },

  async logout() {
    await api.post("/auth/logout");
  },
};

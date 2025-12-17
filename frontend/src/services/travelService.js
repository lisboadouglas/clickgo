import api from "./api";

export const travelService = {
  async getTravels(filters = {}) {
    const { data } = await api.get("/travels", { params: filters });
    return data;
  },

  async getTravelById(id) {
    const { data } = await api.get(`/travels/${id}`);
    return data.data;
  },

  async createTravel(payload) {
    const { data } = await api.post("/travels", payload);
    return data;
  },

  async updateTravelStatus(id, status) {
    const { data } = await api.patch(`/travels/${id}/status`, { status });
    return data;
  },
  async cancelTravel(id) {
    const { data } = await api.post(`/travels/${id}/cancel`);
    return data;
  },
};

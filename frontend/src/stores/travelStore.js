import { defineStore } from "pinia";
import { ref } from "vue";
import { travelService } from "@/services/travelService";

export const useTravelStore = defineStore("travel", () => {
  const travels = ref([]);
  const currentTravel = ref(null);
  const loading = ref(false);
  const error = ref(null);
  const filters = ref({
    status: "",
    search: "",
  });

  const fetchTravels = async () => {
    loading.value = true;
    error.value = null;
    try {
      const response = await travelService.getTravels(filters.value);
      travels.value = response.data;
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  const fetchTravelById = async (id) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await travelService.getTravelById(id);
      console.log(response);
      currentTravel.value = response;
    } catch (err) {
      error.value = err.message;
    } finally {
      loading.value = false;
    }
  };

  const createTravel = async (travelData) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await travelService.createTravel(travelData);
      travels.value.unshift(response);
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const updateTravelStatus = async (id, status) => {
    loading.value = true;
    error.value = null;
    try {
      const response = await travelService.updateTravelStatus(id, status);
      const index = travels.value.findIndex((t) => t.id === id);
      if (index !== -1) {
        travels.value[index] = response.data;
      }
      if (currentTravel.value?.id === id) {
        currentTravel.value = response.data;
      }
      return response.data;
    } catch (err) {
      error.value = err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const cancelTravel = async (id) => {
    loading.value = true;
    error.value = null;

    try {
      const response = await travelService.cancelTravel(id);

      if (currentTravel.value?.id === id) {
        currentTravel.value = response;
      }

      const index = travels.value.findIndex((t) => t.id === id);
      if (index !== -1) {
        travels.value[index] = response;
      }

      return response;
    } catch (err) {
      error.value = err.message;
      throw err;
    } finally {
      loading.value = false;
    }
  };

  const setFilters = (newFilters) => {
    filters.value = { ...filters.value, ...newFilters };
  };

  return {
    travels,
    currentTravel,
    loading,
    error,
    filters,
    fetchTravels,
    fetchTravelById,
    createTravel,
    updateTravelStatus,
    cancelTravel,
    setFilters,
  };
});

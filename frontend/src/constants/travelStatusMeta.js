import { TRAVEL_STATUS } from "./travelStatus";

export const TRAVEL_STATUS_META = {
  [TRAVEL_STATUS.REQUESTED]: {
    label: "Pendente",
    class: "bg-yellow-100 text-yellow-800",
  },
  [TRAVEL_STATUS.APPROVED]: {
    label: "Aprovada",
    class: "bg-green-100 text-green-800",
  },
  [TRAVEL_STATUS.CANCELLED]: {
    label: "Cancelada",
    class: "bg-red-100 text-red-800",
  },
};

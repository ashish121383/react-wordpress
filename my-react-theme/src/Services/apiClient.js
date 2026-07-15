import axios from "axios";
import { appConfig } from "../Utils/env";

const apiClient = axios.create({
  baseURL: appConfig.restBase,
  headers: {
    "Content-Type": "application/json",
    "X-WP-Nonce": appConfig.nonce
  },
  timeout: 12000
});

apiClient.interceptors.response.use(
  (response) => response,
  (error) => {
    const message =
      error?.response?.data?.message ||
      error?.message ||
      "Request failed unexpectedly.";
    return Promise.reject(new Error(message));
  }
);

export default apiClient;

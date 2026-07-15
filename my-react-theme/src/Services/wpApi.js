import apiClient from "./apiClient";
import axios from "axios";
import { appConfig } from "../Utils/env";

const wpClient = axios.create({
  baseURL: appConfig.wpRestBase,
  headers: {
    "Content-Type": "application/json",
    "X-WP-Nonce": appConfig.nonce
  },
  timeout: 12000
});

export const wpApi = {
  getMenu: async (location = "primary") => {
    const { data } = await apiClient.get(`menu/${location}`);
    return data;
  },
  getHeroBanner: async () => {
    const { data } = await apiClient.get("hero");
    return data;
  },
  getFooter: async () => {
    const { data } = await apiClient.get("footer");
    return data;
  },
  getShows: async (params) => {
    const { data } = await apiClient.get("shows", { params });
    return data;
  },
  getSingleShow: async (id) => {
    const { data } = await apiClient.get(`shows/${id}`);
    return data;
  },
  getRelatedShows: async (id) => {
    const { data } = await apiClient.get(`shows/${id}/related`);
    return data;
  },
  getPages: async () => {
    const { data } = await wpClient.get("pages");
    return data;
  },
  getPosts: async () => {
    const { data } = await wpClient.get("posts");
    return data;
  },
  getCategories: async () => {
    const { data } = await wpClient.get("categories");
    return data;
  },
  getSearchResults: async (query) => {
    const { data } = await apiClient.get("shows", {
      params: { search: query, page: 1, per_page: 20 }
    });
    return data;
  }
};

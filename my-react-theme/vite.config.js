import { defineConfig } from "vite";
import react from "@vitejs/plugin-react";

export default defineConfig({
  plugins: [react()],
  base: "/wp-content/themes/my-react-theme/dist/",
  build: {
    outDir: "dist",
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: "src/main.jsx",
      output: {
        manualChunks: {
          reactVendor: ["react", "react-dom", "react-router-dom"],
          network: ["axios"]
        }
      }
    }
  }
});

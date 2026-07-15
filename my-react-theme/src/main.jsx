import React from "react";
import { createRoot } from "react-dom/client";
import { BrowserRouter } from "react-router-dom";
import App from "./App";
import "./SCSS/main.scss";

const rootNode = document.getElementById("my-react-theme-root");

if (rootNode) {
  createRoot(rootNode).render(
    <React.StrictMode>
      <BrowserRouter>
        <App />
      </BrowserRouter>
    </React.StrictMode>
  );
}

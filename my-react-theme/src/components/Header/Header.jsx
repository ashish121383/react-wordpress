import React from "react";
import { Link } from "react-router-dom";
import Navbar from "../Navbar/Navbar";

export default function Header({ menuItems = [], logo, siteName }) {
  return (
    <header className="app-header" role="banner">
      <div className="app-header__inner">
        <Link to="/" className="app-header__logo" aria-label="Homepage">
          <img
            src={logo || `${window.MyReactTheme?.themeUrl}/src/Assets/logo.svg`}
            alt={siteName || "Site logo"}
            loading="lazy"
          />
        </Link>
        <Navbar menuItems={menuItems} />
        <div className="app-header__icons">
          <Link to="/search" aria-label="Search">
            🔎
          </Link>
          <Link to="/about" aria-label="User account">
            👤
          </Link>
        </div>
      </div>
    </header>
  );
}

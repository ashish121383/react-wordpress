import React, { useMemo, useState } from "react";
import { NavLink } from "react-router-dom";

function buildTree(items) {
  const byId = new Map();
  const roots = [];
  items.forEach((item) => byId.set(item.id, { ...item, children: [] }));
  byId.forEach((item) => {
    if (item.parent && byId.has(item.parent)) {
      byId.get(item.parent).children.push(item);
    } else {
      roots.push(item);
    }
  });
  return roots.sort((a, b) => a.order - b.order);
}

export default function Navbar({ menuItems = [] }) {
  const [mobileOpen, setMobileOpen] = useState(false);
  const tree = useMemo(() => buildTree(menuItems), [menuItems]);
  const toPath = (url) => {
    if (!url) return "/";
    try {
      return new URL(url, window.location.origin).pathname || "/";
    } catch (error) {
      return "/";
    }
  };

  return (
    <nav className={`navbar ${mobileOpen ? "is-open" : ""}`} aria-label="Site navigation">
      <button
        type="button"
        className="navbar__hamburger"
        aria-expanded={mobileOpen}
        aria-label="Toggle menu"
        onClick={() => setMobileOpen((prev) => !prev)}
      >
        <span />
        <span />
        <span />
      </button>
      <ul className="navbar__list">
        {tree.map((item) => (
          <li key={item.id} className={`navbar__item ${item.megaMenu ? "is-mega" : ""}`}>
            <NavLink to={toPath(item.url)}>{item.title}</NavLink>
            {item.children.length ? (
              <ul className="navbar__dropdown">
                {item.children.map((child) => (
                  <li key={child.id}>
                    <NavLink to={toPath(child.url)}>{child.title}</NavLink>
                  </li>
                ))}
              </ul>
            ) : null}
          </li>
        ))}
      </ul>
    </nav>
  );
}

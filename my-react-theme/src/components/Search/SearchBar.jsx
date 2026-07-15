import React from "react";

export default function SearchBar({ value, onChange, onSubmit, placeholder }) {
  return (
    <form className="search-form" onSubmit={onSubmit} role="search">
      <input
        type="search"
        value={value}
        onChange={(event) => onChange(event.target.value)}
        placeholder={placeholder}
        aria-label={placeholder || "Search"}
      />
      <button type="submit" aria-label="Search">
        Search
      </button>
    </form>
  );
}

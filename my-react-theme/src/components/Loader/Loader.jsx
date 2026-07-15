import React from "react";

export default function Loader({ label = "Loading..." }) {
  return (
    <div className="loader" role="status" aria-live="polite" aria-label={label}>
      <span className="loader__dot" />
      <span className="loader__dot" />
      <span className="loader__dot" />
      <span className="loader__label">{label}</span>
    </div>
  );
}

import React from "react";
import Loader from "../Loader/Loader";
import ShowCard from "../ShowCard/ShowCard";

export default function ShowsGrid({ items, loading, error, observerRef }) {
  if (loading && items.length === 0) {
    return <Loader label="Loading shows..." />;
  }

  if (error) {
    return <p className="message message--error">{error}</p>;
  }

  return (
    <section className="shows-grid" aria-live="polite">
      {items.map((show) => (
        <ShowCard key={show.id} show={show} />
      ))}
      <div ref={observerRef} className="shows-grid__sentinel" aria-hidden="true" />
    </section>
  );
}

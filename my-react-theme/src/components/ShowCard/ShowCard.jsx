import React, { memo } from "react";
import { Link } from "react-router-dom";

function ShowCard({ show }) {
  return (
    <article className="show-card">
      <Link to={`/show/${show.id}`} className="show-card__media">
        <img
          src={show.poster || show.thumbnail}
          alt={show.title}
          loading="lazy"
          width="420"
          height="630"
        />
      </Link>
      <div className="show-card__content">
        <h3>{show.title}</h3>
        <p>{show.description}</p>
        <ul className="show-card__meta">
          <li>Genre: {(show.genre || []).join(", ") || "N/A"}</li>
          <li>Duration: {show.duration || "N/A"}</li>
          <li>Language: {show.language || "N/A"}</li>
          <li>Rating: {show.rating || "N/A"}</li>
        </ul>
        <div className="show-card__actions">
          <Link to={`/show/${show.id}`} className="button">
            Watch
          </Link>
          <button type="button" aria-label={`Add ${show.title} to wishlist`}>
            Wishlist
          </button>
        </div>
      </div>
    </article>
  );
}

export default memo(ShowCard);

import React from "react";

export default function HeroBanner({ hero }) {
  if (!hero) return null;

  const style = {
    backgroundImage: hero.backgroundVideo
      ? undefined
      : `${hero.gradient || ""}, url(${hero.backgroundImage || ""})`
  };

  return (
    <section className="hero-banner" style={style} aria-label="Hero banner">
      {hero.backgroundVideo ? (
        <video className="hero-banner__video" autoPlay muted loop playsInline>
          <source src={hero.backgroundVideo} type="video/mp4" />
        </video>
      ) : null}
      <div className="hero-banner__overlay" style={{ backgroundColor: hero.overlay || "#000000" }} />
      <div className="hero-banner__content">
        <p className="hero-banner__subtitle">{hero.subtitle}</p>
        <h1>{hero.title}</h1>
        <p>{hero.description}</p>
        <div className="hero-banner__actions">
          <a href={hero.watchNowUrl || "#"} className="button">
            Watch Now
          </a>
          {hero.trailerUrl ? (
            <a href={hero.trailerUrl} className="button button--secondary">
              Play Trailer
            </a>
          ) : null}
        </div>
      </div>
    </section>
  );
}

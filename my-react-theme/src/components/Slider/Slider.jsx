import React, { useEffect, useState } from "react";

export default function Slider({ slides = [], autoPlayMs = 5000 }) {
  const [active, setActive] = useState(0);

  useEffect(() => {
    if (!slides.length) return undefined;
    const timer = window.setInterval(() => {
      setActive((prev) => (prev + 1) % slides.length);
    }, autoPlayMs);
    return () => window.clearInterval(timer);
  }, [slides.length, autoPlayMs]);

  if (!slides.length) return null;

  return (
    <section className="slider">
      {slides.map((slide, index) => (
        <article
          key={slide.id || index}
          className={`slider__slide ${index === active ? "is-active" : ""}`}
          aria-hidden={index !== active}
        >
          {slide.content}
        </article>
      ))}
      <div className="slider__controls">
        <button type="button" onClick={() => setActive((active - 1 + slides.length) % slides.length)}>
          Prev
        </button>
        <button type="button" onClick={() => setActive((active + 1) % slides.length)}>
          Next
        </button>
      </div>
    </section>
  );
}

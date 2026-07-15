import React from "react";
import HeroBanner from "../../components/Hero/HeroBanner";
import ShowsGrid from "../../components/ShowsGrid/ShowsGrid";
import Loader from "../../components/Loader/Loader";
import SEO from "../../components/Utils/SEO";
import useFetch from "../../Hooks/useFetch";
import { wpApi } from "../../Services/wpApi";

const sections = [
  "Featured Shows",
  "Trending Shows",
  "Latest Shows",
  "Popular Shows",
  "Recently Added",
  "Continue Watching",
  "Recommended",
  "Top Rated"
];

export default function HomePage() {
  const heroState = useFetch(() => wpApi.getHeroBanner(), { deps: [] });
  const showState = useFetch(() => wpApi.getShows({ page: 1, per_page: 12 }), { deps: [] });

  return (
    <div className="page page-home">
      <SEO title="Home | My React Theme" description="Watch trending movies, shows and series." />
      {heroState.loading ? <Loader label="Loading hero..." /> : <HeroBanner hero={heroState.data} />}
      {sections.map((section) => (
        <section key={section} className="content-section">
          <h2>{section}</h2>
          <ShowsGrid items={showState.data?.items || []} loading={showState.loading} error={showState.error} />
        </section>
      ))}
      <section className="ad-section" aria-label="Advertisement section">
        <h2>Advertisement</h2>
        <p>Manage ad widgets from WordPress footer/widget areas.</p>
      </section>
    </div>
  );
}

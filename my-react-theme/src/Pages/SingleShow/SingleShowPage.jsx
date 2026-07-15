import React from "react";
import { useParams } from "react-router-dom";
import HeroBanner from "../../components/Hero/HeroBanner";
import ShowsGrid from "../../components/ShowsGrid/ShowsGrid";
import Loader from "../../components/Loader/Loader";
import SEO from "../../components/Utils/SEO";
import useFetch from "../../Hooks/useFetch";
import { wpApi } from "../../Services/wpApi";

export default function SingleShowPage() {
  const { id } = useParams();
  const showState = useFetch(() => wpApi.getSingleShow(id), { deps: [id] });
  const relatedState = useFetch(() => wpApi.getRelatedShows(id), { deps: [id] });

  if (showState.loading) {
    return <Loader label="Loading show..." />;
  }

  if (showState.error) {
    return <p>{showState.error}</p>;
  }

  const show = showState.data;
  return (
    <article className="page page-single-show">
      <SEO title={`${show.seoTitle || show.title} | My React Theme`} description={show.seoDescription || show.description} />
      <HeroBanner
        hero={{
          title: show.title,
          subtitle: show.genre?.join(", "),
          description: show.description,
          watchNowUrl: "#",
          trailerUrl: show.trailerUrl,
          backgroundImage: show.poster
        }}
      />
      <section className="single-show__details">
        <h2>{show.title}</h2>
        {show.content ? (
          <div dangerouslySetInnerHTML={{ __html: show.content }} />
        ) : (
          <p>{show.description}</p>
        )}
        <ul>
          <li>Director: {show.director || "N/A"}</li>
          <li>Duration: {show.duration || "N/A"}</li>
          <li>Release Date: {show.releaseDate || "N/A"}</li>
          <li>OTT Platform: {show.ottPlatform || "N/A"}</li>
        </ul>
      </section>
      <section className="single-show__gallery">
        <h3>Gallery</h3>
        <div className="gallery-grid">
          {(show.gallery || []).map((src) => (
            <img key={src} src={src} alt={show.title} loading="lazy" />
          ))}
        </div>
      </section>
      <section className="single-show__related">
        <h3>Related Shows</h3>
        <ShowsGrid items={relatedState.data?.items || []} loading={relatedState.loading} error={relatedState.error} />
      </section>
    </article>
  );
}

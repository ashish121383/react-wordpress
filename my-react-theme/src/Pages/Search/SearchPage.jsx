import React, { useMemo } from "react";
import { useSearchParams } from "react-router-dom";
import ShowsGrid from "../../components/ShowsGrid/ShowsGrid";
import SEO from "../../components/Utils/SEO";
import useFetch from "../../Hooks/useFetch";
import { wpApi } from "../../Services/wpApi";

export default function SearchPage() {
  const [params] = useSearchParams();
  const q = useMemo(() => params.get("q") || "", [params]);
  const state = useFetch(() => wpApi.getSearchResults(q), { deps: [q] });

  return (
    <section className="page page-search">
      <SEO title={`Search: ${q} | My React Theme`} description={`Search results for ${q}`} />
      <h1>Search Results</h1>
      <p>
        Showing results for: <strong>{q || "All titles"}</strong>
      </p>
      <ShowsGrid items={state.data?.items || []} loading={state.loading} error={state.error} />
    </section>
  );
}

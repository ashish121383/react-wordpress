import React, { useMemo, useState } from "react";
import { useNavigate } from "react-router-dom";
import ShowsGrid from "../../components/ShowsGrid/ShowsGrid";
import SearchBar from "../../components/Search/SearchBar";
import Loader from "../../components/Loader/Loader";
import SEO from "../../components/Utils/SEO";
import useDebounce from "../../Hooks/useDebounce";
import useInfiniteShows from "../../Hooks/useInfiniteShows";

export default function ShowsPage({ type }) {
  const navigate = useNavigate();
  const [query, setQuery] = useState("");
  const [sort, setSort] = useState("date");
  const debouncedQuery = useDebounce(query);
  const params = useMemo(
    () => ({ search: debouncedQuery, orderby: sort, type }),
    [debouncedQuery, sort, type]
  );
  const { items, loading, error, hasMore, observe } = useInfiniteShows(params);

  return (
    <section className="page page-shows">
      <SEO title={`${type} | My React Theme`} description={`Browse ${type} catalog.`} />
      <header className="page-shows__header">
        <h1>{type[0].toUpperCase() + type.slice(1)}</h1>
        <SearchBar
          value={query}
          onChange={setQuery}
          onSubmit={(event) => {
            event.preventDefault();
            navigate(`/search?q=${encodeURIComponent(query)}`);
          }}
          placeholder="Search shows..."
        />
        <label>
          Sort
          <select value={sort} onChange={(event) => setSort(event.target.value)}>
            <option value="date">Latest</option>
            <option value="title">Title</option>
          </select>
        </label>
      </header>
      <ShowsGrid items={items} loading={loading} error={error} observerRef={observe} />
      {loading ? <Loader label="Loading more..." /> : null}
      {!hasMore && <p>No more results.</p>}
    </section>
  );
}

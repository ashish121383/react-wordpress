import { useCallback, useEffect, useRef, useState } from "react";
import { wpApi } from "../Services/wpApi";

export default function useInfiniteShows(initialParams = {}) {
  const [items, setItems] = useState([]);
  const [page, setPage] = useState(1);
  const [hasMore, setHasMore] = useState(true);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const observerRef = useRef(null);

  const fetchPage = useCallback(
    async (targetPage, replace = false) => {
      setLoading(true);
      setError("");
      try {
        const response = await wpApi.getShows({
          ...initialParams,
          page: targetPage,
          per_page: 12
        });
        const newItems = response.items || [];
        setItems((prev) => (replace ? newItems : [...prev, ...newItems]));
        setHasMore(targetPage < (response.pagination?.totalPage || 1));
      } catch (err) {
        setError(err.message || "Unable to load shows.");
      } finally {
        setLoading(false);
      }
    },
    [initialParams]
  );

  useEffect(() => {
    setItems([]);
    setPage(1);
    fetchPage(1, true);
  }, [fetchPage]);

  const loadMore = useCallback(() => {
    if (loading || !hasMore) return;
    const nextPage = page + 1;
    setPage(nextPage);
    fetchPage(nextPage);
  }, [page, loading, hasMore, fetchPage]);

  const observe = useCallback(
    (node) => {
      if (loading) return;
      if (observerRef.current) observerRef.current.disconnect();
      observerRef.current = new IntersectionObserver((entries) => {
        if (entries[0]?.isIntersecting && hasMore) {
          loadMore();
        }
      });
      if (node) observerRef.current.observe(node);
    },
    [loadMore, loading, hasMore]
  );

  return { items, loading, error, hasMore, observe };
}

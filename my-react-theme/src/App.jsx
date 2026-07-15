import React, { Suspense, lazy } from "react";
import { Navigate, Route, Routes } from "react-router-dom";
import Layout from "./components/Layouts/Layout";
import Loader from "./components/Loader/Loader";
import ErrorBoundary from "./components/Utils/ErrorBoundary";
import SEO from "./components/Utils/SEO";

const HomePage = lazy(() => import("./Pages/Home/HomePage"));
const ShowsPage = lazy(() => import("./Pages/Shows/ShowsPage"));
const SingleShowPage = lazy(() => import("./Pages/SingleShow/SingleShowPage"));
const AboutPage = lazy(() => import("./Pages/About/AboutPage"));
const ContactPage = lazy(() => import("./Pages/Contact/ContactPage"));
const SearchPage = lazy(() => import("./Pages/Search/SearchPage"));
const NotFoundPage = lazy(() => import("./Pages/NotFound/NotFoundPage"));

export default function App() {
  return (
    <ErrorBoundary>
      <SEO />
      <Suspense fallback={<Loader label="Loading route..." />}>
        <Routes>
          <Route element={<Layout />}>
            <Route path="/" element={<HomePage />} />
            <Route path="/shows" element={<ShowsPage type="show" />} />
            <Route path="/movies" element={<ShowsPage type="movie" />} />
            <Route path="/series" element={<ShowsPage type="series" />} />
            <Route path="/show/:id" element={<SingleShowPage />} />
            <Route path="/about" element={<AboutPage />} />
            <Route path="/contact" element={<ContactPage />} />
            <Route path="/search" element={<SearchPage />} />
            <Route path="/404" element={<NotFoundPage />} />
            <Route path="*" element={<Navigate to="/404" replace />} />
          </Route>
        </Routes>
      </Suspense>
    </ErrorBoundary>
  );
}

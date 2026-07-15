import React from "react";
import { Link } from "react-router-dom";
import SEO from "../../components/Utils/SEO";

export default function NotFoundPage() {
  return (
    <section className="page page-not-found">
      <SEO title="404 | My React Theme" description="Requested page was not found." />
      <h1>404</h1>
      <p>The page you requested could not be found.</p>
      <Link to="/">Go back home</Link>
    </section>
  );
}

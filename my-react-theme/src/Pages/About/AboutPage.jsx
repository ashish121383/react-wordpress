import React from "react";
import SEO from "../../components/Utils/SEO";

export default function AboutPage() {
  return (
    <section className="page page-about">
      <SEO title="About | My React Theme" description="About this WordPress + React OTT platform theme." />
      <h1>About</h1>
      <p>
        This modular theme combines WordPress CMS capabilities with a high-performance
        React frontend, built for scalable OTT-style experiences.
      </p>
    </section>
  );
}

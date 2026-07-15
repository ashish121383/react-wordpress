import React from "react";
import { useEffect } from "react";
import { appConfig } from "../../Utils/env";

export default function SEO({
  title = "My React Theme",
  description = "OTT-style streaming theme powered by WordPress + React.",
  image = `${appConfig.themeUrl}/src/Assets/logo.svg`,
  type = "website",
  canonical = appConfig.currentRoute
}) {
  useEffect(() => {
    document.title = title;

    const upsertMeta = (selector, attr, value) => {
      let node = document.head.querySelector(selector);
      if (!node) {
        node = document.createElement("meta");
        document.head.appendChild(node);
      }
      node.setAttribute(attr, value);
      return node;
    };

    upsertMeta('meta[name="description"]', "name", "description").setAttribute("content", description);
    upsertMeta('meta[property="og:type"]', "property", "og:type").setAttribute("content", type);
    upsertMeta('meta[property="og:title"]', "property", "og:title").setAttribute("content", title);
    upsertMeta('meta[property="og:description"]', "property", "og:description").setAttribute("content", description);
    upsertMeta('meta[property="og:image"]', "property", "og:image").setAttribute("content", image);
    upsertMeta('meta[name="twitter:card"]', "name", "twitter:card").setAttribute("content", "summary_large_image");
    upsertMeta('meta[name="twitter:title"]', "name", "twitter:title").setAttribute("content", title);
    upsertMeta('meta[name="twitter:description"]', "name", "twitter:description").setAttribute("content", description);

    let canonicalNode = document.head.querySelector('link[rel="canonical"]');
    if (!canonicalNode) {
      canonicalNode = document.createElement("link");
      canonicalNode.setAttribute("rel", "canonical");
      document.head.appendChild(canonicalNode);
    }
    canonicalNode.setAttribute("href", canonical);

    let schemaNode = document.head.querySelector('script[data-schema="site"]');
    if (!schemaNode) {
      schemaNode = document.createElement("script");
      schemaNode.type = "application/ld+json";
      schemaNode.setAttribute("data-schema", "site");
      document.head.appendChild(schemaNode);
    }
    schemaNode.textContent = JSON.stringify({
      "@context": "https://schema.org",
      "@type": "WebSite",
      name: title,
      url: appConfig.siteUrl
    });
  }, [title, description, image, type, canonical]);

  return null;
}

import React from "react";
import { Link } from "react-router-dom";

export default function Footer({ footer }) {
  return (
    <footer className="app-footer">
      <div className="app-footer__newsletter">
        <h3>{footer?.newsletter?.title || "Newsletter"}</h3>
        <p>{footer?.newsletter?.description}</p>
        <form className="newsletter-form">
          <input type="email" placeholder="Enter your email" aria-label="Email address" />
          <button type="submit">Subscribe</button>
        </form>
      </div>
      <div className="app-footer__cols">
        <div>
          {footer?.logo ? <img src={footer.logo} alt="Footer logo" loading="lazy" /> : null}
          <p>{footer?.copyright}</p>
          <p>{footer?.contact?.email}</p>
          <p>{footer?.contact?.phone}</p>
        </div>
        <div>
          <h4>Quick links</h4>
          <ul>
            <li>
              <Link to="/shows">Shows</Link>
            </li>
            <li>
              <Link to="/movies">Movies</Link>
            </li>
            <li>
              <Link to="/series">Series</Link>
            </li>
          </ul>
        </div>
        <div>
          <h4>Social</h4>
          <ul>
            {(footer?.social || []).map((item) => (
              <li key={item.url}>
                <a href={item.url} target="_blank" rel="noreferrer">
                  {item.label}
                </a>
              </li>
            ))}
          </ul>
        </div>
      </div>
    </footer>
  );
}

import React from "react";
import { Outlet } from "react-router-dom";
import Header from "../Header/Header";
import Footer from "../Footer/Footer";
import Loader from "../Loader/Loader";
import useFetch from "../../Hooks/useFetch";
import { wpApi } from "../../Services/wpApi";

export default function Layout() {
  const menuState = useFetch(() => wpApi.getMenu("primary"), { deps: [] });
  const footerState = useFetch(() => wpApi.getFooter(), { deps: [] });

  if (menuState.loading && footerState.loading) {
    return <Loader label="Loading layout..." />;
  }

  return (
    <>
      <Header
        menuItems={menuState.data?.items || []}
        logo={menuState.data?.logo}
        siteName={menuState.data?.siteName}
      />
      <main className="app-main">
        <Outlet />
      </main>
      <Footer footer={footerState.data || {}} />
    </>
  );
}

export const appConfig = {
  restBase: window.MyReactTheme?.restUrl ?? "/wp-json/my-react-theme/v1/",
  wpRestBase: window.MyReactTheme?.wpRestUrl ?? "/wp-json/wp/v2/",
  nonce: window.MyReactTheme?.nonce ?? "",
  siteUrl: window.MyReactTheme?.siteUrl ?? "",
  themeUrl: window.MyReactTheme?.themeUrl ?? "",
  currentRoute: window.MyReactTheme?.route ?? window.location.href
};

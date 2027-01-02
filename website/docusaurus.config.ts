import { themes as prismThemes } from "prism-react-renderer";
import type { Config } from "@docusaurus/types";
import type * as Preset from "@docusaurus/preset-classic";

const repositoryUrl = "https://github.com/danie1net0/filament-captcha";
const packagistUrl = "https://packagist.org/packages/ddr/filament-captcha";

const config: Config = {
  title: "Filament Captcha",
  tagline:
    "hCaptcha, reCAPTCHA v2 and v3, and Cloudflare Turnstile in one Filament form field.",
  favicon: "img/logo.svg",

  future: {
    v4: true,
    faster: true,
  },

  url: "https://danie1net0.github.io",
  baseUrl: "/filament-captcha/",
  organizationName: "danie1net0",
  projectName: "filament-captcha",
  trailingSlash: false,

  onBrokenLinks: "throw",
  onBrokenAnchors: "throw",

  i18n: {
    defaultLocale: "en",
    locales: ["en", "es", "pt-BR"],
    localeConfigs: {
      en: { label: "English" },
      es: { label: "Español" },
      "pt-BR": { label: "Português" },
    },
  },

  presets: [
    [
      "classic",
      {
        docs: {
          sidebarPath: "./sidebars.ts",
          editUrl: ({ locale, docPath }) => {
            const folder =
              locale === "en"
                ? "docs"
                : `i18n/${locale}/docusaurus-plugin-content-docs/current`;

            return `${repositoryUrl}/tree/master/website/${folder}/${docPath}`;
          },
        },
        blog: false,
        theme: {
          customCss: "./src/css/custom.css",
        },
      } satisfies Preset.Options,
    ],
  ],

  themes: [
    [
      "@easyops-cn/docusaurus-search-local",
      {
        hashed: true,
        indexBlog: false,
        language: ["en", "es", "pt"],
        highlightSearchTermsOnTargetPage: true,
      },
    ],
  ],

  themeConfig: {
    image: "img/social-card.png",
    colorMode: {
      respectPrefersColorScheme: true,
    },
    docs: {
      sidebar: { hideable: true },
    },
    navbar: {
      title: "Filament Captcha",
      logo: { alt: "", src: "img/logo.svg" },
      items: [
        {
          type: "docSidebar",
          sidebarId: "docs",
          position: "left",
          label: "Docs",
        },
        {
          to: "/docs/providers/choosing",
          label: "Providers",
          position: "left",
        },
        { to: "/docs/upgrading", label: "Upgrading", position: "left" },
        { type: "localeDropdown", position: "right" },
        {
          href: packagistUrl,
          label: "Packagist",
          position: "right",
          className: "navbar-packagist",
        },
        { href: repositoryUrl, label: "GitHub", position: "right" },
      ],
    },
    footer: {
      links: [
        {
          title: "Docs",
          items: [
            { label: "Getting started", to: "/docs/getting-started" },
            { label: "Configuration", to: "/docs/reference/configuration" },
            { label: "Testing", to: "/docs/usage/testing" },
            { label: "Troubleshooting", to: "/docs/troubleshooting" },
          ],
        },
        {
          title: "Project",
          items: [
            { label: "GitHub", href: repositoryUrl },
            { label: "Packagist", href: packagistUrl },
            {
              label: "Changelog",
              href: `${repositoryUrl}/blob/master/CHANGELOG.md`,
            },
            { label: "Issues", href: `${repositoryUrl}/issues` },
          ],
        },
      ],
      copyright: "MIT License. Created by Daniel Neto.",
    },
    prism: {
      theme: prismThemes.github,
      darkTheme: prismThemes.palenight,
      additionalLanguages: ["php", "bash", "ini", "diff"],
    },
    tableOfContents: { minHeadingLevel: 2, maxHeadingLevel: 3 },
  } satisfies Preset.ThemeConfig,
};

export default config;

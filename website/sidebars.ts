import type { SidebarsConfig } from "@docusaurus/plugin-content-docs";

const sidebars: SidebarsConfig = {
  docs: [
    "introduction",
    "getting-started",
    {
      type: "category",
      label: "Providers",
      collapsed: false,
      items: [
        "providers/choosing",
        "providers/hcaptcha",
        "providers/recaptcha-v2",
        "providers/recaptcha-v3",
        "providers/turnstile",
      ],
    },
    {
      type: "category",
      label: "Usage",
      collapsed: false,
      items: [
        "usage/form-field",
        "usage/login-and-registration",
        "usage/appearance",
        "usage/validation-rule",
        "usage/testing",
      ],
    },
    {
      type: "category",
      label: "Customization",
      collapsed: false,
      items: [
        "customization/views-and-translations",
        "customization/custom-drivers",
      ],
    },
    {
      type: "category",
      label: "Reference",
      collapsed: false,
      items: ["reference/configuration", "reference/how-it-works"],
    },
    "troubleshooting",
    "upgrading",
  ],
};

export default sidebars;

export type ProviderId =
  "hcaptcha" | "recaptcha_v2" | "recaptcha_v3" | "turnstile";

/** How the visitor gets a token: ticking a box, or without doing anything. */
type Interaction = "checkbox" | "automatic" | "invisible";

export type Provider = {
  id: ProviderId;
  name: string;
  logo: string;
  interaction: Interaction;
  environmentPrefix: string;
};

export const providers: Provider[] = [
  {
    id: "hcaptcha",
    name: "hCaptcha",
    logo: "hcaptcha.webp",
    interaction: "checkbox",
    environmentPrefix: "HCAPTCHA",
  },
  {
    id: "recaptcha_v2",
    name: "reCAPTCHA v2",
    logo: "recaptcha.webp",
    interaction: "checkbox",
    environmentPrefix: "RECAPTCHA_V2",
  },
  {
    id: "recaptcha_v3",
    name: "reCAPTCHA v3",
    logo: "recaptcha.webp",
    interaction: "invisible",
    environmentPrefix: "RECAPTCHA_V3",
  },
  {
    id: "turnstile",
    name: "Turnstile",
    logo: "turnstile.webp",
    interaction: "automatic",
    environmentPrefix: "TURNSTILE",
  },
];

export function environmentOf(provider: Provider): string {
  return [
    `CAPTCHA_DRIVER=${provider.id}`,
    `${provider.environmentPrefix}_SITEKEY=your-site-key`,
    `${provider.environmentPrefix}_SECRET=your-secret-key`,
  ].join("\n");
}

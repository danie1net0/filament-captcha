import type { ReactNode } from "react";
import { useState } from "react";
import clsx from "clsx";
import Link from "@docusaurus/Link";
import Translate, { translate } from "@docusaurus/Translate";
import Layout from "@theme/Layout";
import CodeBlock from "@theme/CodeBlock";
import Heading from "@theme/Heading";

import LoginDemo from "../components/LoginDemo";
import type { Provider } from "../components/providers";
import { environmentOf, providers } from "../components/providers";
import styles from "./index.module.css";

const INSTALL_COMMAND = "composer require ddr/filament-captcha";

const FIELD_CODE = "Captcha::make('captcha')";

type ProviderPickerProps = {
  selected: Provider;
  onSelect: (provider: Provider) => void;
};

function ProviderPicker({ selected, onSelect }: ProviderPickerProps) {
  return (
    <fieldset className={styles.picker}>
      <legend>
        <Translate id="home.picker.legend">Try a provider</Translate>
      </legend>
      {providers.map((provider) => (
        <label
          key={provider.id}
          className={clsx(provider.id === selected.id && styles.selected)}
        >
          <input
            type="radio"
            name="provider"
            checked={provider.id === selected.id}
            onChange={() => onSelect(provider)}
          />
          {provider.name}
        </label>
      ))}
    </fieldset>
  );
}

function Hero({
  provider,
  onSelect,
}: {
  provider: Provider;
  onSelect: (provider: Provider) => void;
}) {
  return (
    <header className={styles.hero}>
      <div className={clsx("container", styles.heroColumns)}>
        <div>
          <Heading as="h1" className={styles.title}>
            <Translate id="home.title">
              One captcha field for every Filament form
            </Translate>
          </Heading>
          <p className={styles.lead}>
            <Translate id="home.lead">
              hCaptcha, reCAPTCHA v2 and v3, and Cloudflare Turnstile. Change
              the provider in your .env file and leave the form as it is.
            </Translate>
          </p>
          <ProviderPicker selected={provider} onSelect={onSelect} />
          <div className={styles.actions}>
            <Link className={styles.primaryAction} to="/docs/getting-started">
              <Translate id="home.action.install">
                Install the package
              </Translate>
            </Link>
            <Link
              className={styles.secondaryAction}
              to="/docs/providers/choosing"
            >
              <Translate id="home.action.compare">
                Compare the providers
              </Translate>
            </Link>
          </div>
        </div>
        <LoginDemo key={provider.id} provider={provider} />
      </div>
    </header>
  );
}

function Installation({ provider }: { provider: Provider }) {
  return (
    <section className={styles.section}>
      <div className="container">
        <Heading as="h2">
          <Translate id="home.install.title">
            Three steps to a protected form
          </Translate>
        </Heading>
        <ol className={styles.steps}>
          <li>
            <Heading as="h3">
              <Translate id="home.install.require">
                Require the package
              </Translate>
            </Heading>
            <CodeBlock language="bash">{INSTALL_COMMAND}</CodeBlock>
          </li>
          <li>
            <Heading as="h3">
              <Translate
                id="home.install.keys"
                values={{ provider: provider.name }}
              >
                {"Add your {provider} keys"}
              </Translate>
            </Heading>
            <CodeBlock language="ini" title=".env">
              {environmentOf(provider)}
            </CodeBlock>
          </li>
          <li>
            <Heading as="h3">
              <Translate id="home.install.field">
                Add the field to the form
              </Translate>
            </Heading>
            <CodeBlock language="php">{FIELD_CODE}</CodeBlock>
          </li>
        </ol>
      </div>
    </section>
  );
}

function KeyBehavior() {
  return (
    <section className={styles.section}>
      <div className="container">
        <Heading as="h2">
          <Translate id="home.keys.title">
            The keys decide what the field does
          </Translate>
        </Heading>
        <p className={styles.sectionLead}>
          <Translate id="home.keys.lead">
            Your team can work without captcha accounts, and no form needs a
            condition for the local environment.
          </Translate>
        </p>
        <dl className={styles.keys}>
          <div>
            <dt>
              <Translate id="home.keys.none">No keys</Translate>
            </dt>
            <dd>
              <Translate id="home.keys.none.result">
                The field is hidden and the form works without it.
              </Translate>
            </dd>
          </div>
          <div>
            <dt>
              <Translate id="home.keys.site">Site key only</Translate>
            </dt>
            <dd>
              <Translate id="home.keys.site.result">
                The widget appears, but the server does not check the token. In
                production, this logs a warning.
              </Translate>
            </dd>
          </div>
          <div>
            <dt>
              <Translate id="home.keys.both">Both keys</Translate>
            </dt>
            <dd>
              <Translate id="home.keys.both.result">
                The server checks every token, and rejects it if the provider
                does not answer.
              </Translate>
            </dd>
          </div>
        </dl>
      </div>
    </section>
  );
}

function Guides() {
  const guides = [
    {
      to: "/docs/usage/login-and-registration",
      title: translate({
        id: "home.guides.login",
        message: "Protect login and registration",
      }),
      description: translate({
        id: "home.guides.login.description",
        message:
          "Complete pages for Filament 3, 4 and 5, multi-factor authentication included.",
      }),
    },
    {
      to: "/docs/usage/testing",
      title: translate({
        id: "home.guides.testing",
        message: "Test without calling the provider",
      }),
      description: translate({
        id: "home.guides.testing.description",
        message:
          "Captcha::fake() approves or rejects any token in your test suite.",
      }),
    },
    {
      to: "/docs/usage/appearance",
      title: translate({
        id: "home.guides.appearance",
        message: "Match your panel",
      }),
      description: translate({
        id: "home.guides.appearance.description",
        message:
          "Set the theme, the size and the language of the widget on the field.",
      }),
    },
    {
      to: "/docs/customization/custom-drivers",
      title: translate({
        id: "home.guides.drivers",
        message: "Add another provider",
      }),
      description: translate({
        id: "home.guides.drivers.description",
        message:
          "Write a driver with three methods and use it like the built-in ones.",
      }),
    },
  ];

  return (
    <section className={styles.section}>
      <div className="container">
        <Heading as="h2">
          <Translate id="home.guides.title">Go further</Translate>
        </Heading>
        <ul className={styles.guides}>
          {guides.map((guide) => (
            <li key={guide.to}>
              <Link to={guide.to}>{guide.title}</Link>
              <p>{guide.description}</p>
            </li>
          ))}
        </ul>
        <p className={styles.requirements}>
          <Translate id="home.requirements">
            Works with PHP 8.3 or later, Laravel 12.21 or later, and Filament 3,
            4 and 5.
          </Translate>
        </p>
      </div>
    </section>
  );
}

export default function Home(): ReactNode {
  const [provider, setProvider] = useState<Provider>(providers[0]);

  return (
    <Layout
      description={translate({
        id: "home.description",
        message:
          "hCaptcha, reCAPTCHA v2 and v3, and Cloudflare Turnstile in one form field for Laravel Filament.",
      })}
    >
      <Hero provider={provider} onSelect={setProvider} />
      <main>
        <Installation provider={provider} />
        <KeyBehavior />
        <Guides />
      </main>
    </Layout>
  );
}

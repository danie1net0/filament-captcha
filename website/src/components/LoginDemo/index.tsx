import type { Dispatch, FormEvent, ReactNode } from "react";
import { useReducer } from "react";
import clsx from "clsx";
import Translate, { translate } from "@docusaurus/Translate";
import useBaseUrl from "@docusaurus/useBaseUrl";

import type { Provider } from "../providers";
import type { DemoAction, DemoState } from "./attempts";
import { advance, start } from "./attempts";
import styles from "./styles.module.css";

const TOKENS = ["P1_eyJ0eXAi", "P1_kZ8vQm2x", "P1_w4TgLr9c"];

type DemoProps = { state: DemoState; dispatch: Dispatch<DemoAction> };

function ProviderLogo({ provider }: { provider: Provider }) {
  return (
    <img
      className={styles.logo}
      src={useBaseUrl(`/img/providers/${provider.logo}`)}
      alt=""
      width="32"
      height="32"
    />
  );
}

function CheckboxWidget({ state, dispatch }: DemoProps) {
  return (
    <label className={styles.widget}>
      <input
        type="checkbox"
        checked={state.hasToken}
        disabled={state.hasToken}
        onChange={() => dispatch({ type: "solve" })}
      />
      <span>
        <Translate id="demo.widget.checkbox">I am human</Translate>
      </span>
      <ProviderLogo provider={state.provider} />
    </label>
  );
}

function AutomaticWidget({ provider }: { provider: Provider }) {
  return (
    <div className={styles.widget}>
      <span className={styles.success} aria-hidden="true" />
      <span>
        <Translate id="demo.widget.automatic">Success!</Translate>
      </span>
      <ProviderLogo provider={provider} />
    </div>
  );
}

function InvisibleWidget() {
  return (
    <p className={styles.invisible}>
      <Translate id="demo.widget.invisible">
        Nothing to click: reCAPTCHA v3 scores the visit in the background.
      </Translate>
    </p>
  );
}

function Widget({ state, dispatch }: DemoProps) {
  switch (state.provider.interaction) {
    case "checkbox":
      return <CheckboxWidget state={state} dispatch={dispatch} />;
    case "automatic":
      return <AutomaticWidget provider={state.provider} />;
    case "invisible":
      return <InvisibleWidget />;
  }
}

function messageOf(state: DemoState): string {
  switch (state.outcome) {
    case "idle":
      return "";
    case "captcha-required":
      return translate({
        id: "demo.message.required",
        message: "Please complete the captcha.",
      });
    case "wrong-password":
      return translate({
        id: "demo.message.wrongPassword",
        message:
          "Wrong password. That attempt used the token, so the field asked for another one. Sign in again.",
      });
    case "signed-in":
      return translate({
        id: "demo.message.signedIn",
        message: "Signed in on the second attempt, with the second token.",
      });
  }
}

function currentTokenLabel(state: DemoState): string {
  if (state.hasToken) {
    return translate({ id: "demo.token.ready", message: "ready" });
  }

  return translate({
    id: "demo.token.waiting",
    message: "waiting for the checkbox",
  });
}

function TokenHistory({ state }: { state: DemoState }) {
  const spentTokens = TOKENS.slice(0, state.spentTokens);
  const currentToken = state.hasToken ? TOKENS[state.spentTokens] : "…";

  return (
    <div className={styles.history}>
      <p className={styles.historyTitle}>
        <Translate id="demo.token.title">Tokens in this session</Translate>
      </p>
      <ol>
        {spentTokens.map((token) => (
          <li key={token} className={styles.spent}>
            <code>{token}</code>
            <span>
              <Translate id="demo.token.used">used</Translate>
            </span>
          </li>
        ))}
        {state.outcome !== "signed-in" && (
          <li className={clsx(state.hasToken && styles.ready)}>
            <code>{currentToken}</code>
            <span>{currentTokenLabel(state)}</span>
          </li>
        )}
      </ol>
    </div>
  );
}

function LoginFields({ state, dispatch }: DemoProps) {
  return (
    <>
      <div className={styles.field}>
        <span>
          <Translate id="demo.field.email">Email address</Translate>
        </span>
        <span className={styles.input}>ana@example.com</span>
      </div>
      <div className={styles.field}>
        <span>
          <Translate id="demo.field.password">Password</Translate>
        </span>
        <span className={styles.input}>••••••••</span>
      </div>
      <Widget state={state} dispatch={dispatch} />
      <button type="submit" className={styles.submit}>
        <Translate id="demo.submit">Sign in</Translate>
      </button>
    </>
  );
}

export default function LoginDemo({
  provider,
}: {
  provider: Provider;
}): ReactNode {
  const [state, dispatch] = useReducer(advance, provider, start);
  const isSignedIn = state.outcome === "signed-in";

  const submit = (event: FormEvent) => {
    event.preventDefault();
    dispatch({ type: "submit" });
  };

  return (
    <form
      className={styles.card}
      onSubmit={submit}
      aria-label={translate({
        id: "demo.label",
        message: "Simulated login form",
      })}
    >
      {!isSignedIn && <LoginFields state={state} dispatch={dispatch} />}
      <p
        className={clsx(styles.message, isSignedIn && styles.messageSuccess)}
        role="status"
      >
        {messageOf(state)}
      </p>
      {isSignedIn && (
        <button
          type="button"
          className={styles.submit}
          onClick={() => dispatch({ type: "restart", provider })}
        >
          <Translate id="demo.restart">Start again</Translate>
        </button>
      )}
      <TokenHistory state={state} />
      <p className={styles.caption}>
        <Translate id="demo.caption">
          Simulation. This page contacts no captcha provider.
        </Translate>
      </p>
    </form>
  );
}

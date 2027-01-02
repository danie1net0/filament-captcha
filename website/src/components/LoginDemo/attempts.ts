import type { Provider } from "../providers";

type Outcome = "idle" | "captcha-required" | "wrong-password" | "signed-in";

export type DemoState = {
  provider: Provider;
  outcome: Outcome;
  spentTokens: number;
  hasToken: boolean;
};

export type DemoAction =
  | { type: "solve" }
  | { type: "submit" }
  | { type: "restart"; provider: Provider };

function renewsAlone(provider: Provider): boolean {
  return provider.interaction !== "checkbox";
}

export function start(provider: Provider): DemoState {
  return {
    provider,
    outcome: "idle",
    spentTokens: 0,
    hasToken: renewsAlone(provider),
  };
}

/** The first password is always wrong, so that the second attempt shows the renewed token. */
function submit(state: DemoState): DemoState {
  if (!state.hasToken) {
    return { ...state, outcome: "captcha-required" };
  }

  if (state.spentTokens === 0) {
    return {
      ...state,
      outcome: "wrong-password",
      spentTokens: 1,
      hasToken: renewsAlone(state.provider),
    };
  }

  return {
    ...state,
    outcome: "signed-in",
    spentTokens: state.spentTokens + 1,
    hasToken: false,
  };
}

export function advance(state: DemoState, action: DemoAction): DemoState {
  switch (action.type) {
    case "solve":
      return { ...state, hasToken: true };
    case "submit":
      return submit(state);
    case "restart":
      return start(action.provider);
  }
}

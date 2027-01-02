# Documentation site

Built with [Docusaurus](https://docusaurus.io) and published to GitHub Pages by `.github/workflows/docs.yml` on every push to `master` that changes this folder.

```bash
npm ci
npm start                    # English, with live reload
npm start -- --locale pt-BR  # Portuguese (es for Spanish)
npm run build                # Every language; fails on a broken link or anchor
```

English pages are in `docs/`. The Portuguese and Spanish ones are in `i18n/{pt-BR,es}/docusaurus-plugin-content-docs/current/`. Change the three in the same commit. After adding text to the home page, run `npm run write-translations -- --locale pt-BR` (and `es`) and translate the new keys in the `code.json` of each language.

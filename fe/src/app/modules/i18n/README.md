# i18n (`modules/i18n/`)

This is template code built on `@ngx-translate/core`.

- `translation.service.ts` (`TranslationService`) has these methods:
  - `loadTranslations(...locales)` registers the vocabularies.
  - `setLanguage(lang)` sets the language and stores it in localStorage `language`.
  - `getSelectedLanguage()` returns the stored language.
- `translation.module.ts` and `index.ts` provide the module and barrel export.
- `vocabs/` contains `en`, `ch`, `es`, `jp`, `de` and `fr`. They are loaded in `app.component.ts`, and the language switcher sits in the user dropdown.

The vocabularies hold Metronic menu and auth strings. Business screens use hard-coded English text, not translation keys.

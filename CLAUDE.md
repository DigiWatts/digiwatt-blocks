# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

DigiWatt Blocks is a WordPress plugin that adds custom Gutenberg blocks (text domain/prefix `dwb`). It lives inside a Local by Flywheel site (`~/LocalSites/bike`), so changes can be checked in that site's block editor and front end.

## Commands

```
npm ci
npm run build             # bundles blocks/index.js -> assets/build/blocks.js + blocks.asset.php
npm run start             # watch mode
npm run lint:js           # also lint:css, format (all @wordpress/scripts)

composer install
composer phpcs            # WordPress coding standards via phpcs.ruleset.xml (phpcbf to fix)
composer phpstan
```

`webpack.config.js` overrides the wp-scripts entry/output, so the bundle goes to `assets/build/`, not `build/`. The built files are committed, so rebuild and commit them along with any JS change. There are no tests.

## Releases

Commits and PR titles use [Conventional Commits](https://www.conventionalcommits.org/) (`feat:`, `fix:`, `chore:`, ...). PRs are squash-merged, so the PR title becomes the commit on `main`; `.github/workflows/pr-title.yml` checks it.

Releases are automated by release-please (`.github/workflows/release.yml`). Each push to `main` opens a release PR, the workflow merges it straight away, then tags the release (no `v` prefix, e.g. `0.4.0`) and attaches `digiwatt-blocks.zip`. Only `feat`, `fix`, and breaking changes trigger a release; while below 1.0, `feat` and breaking changes bump the minor version. Don't bump versions or edit `CHANGELOG.md` by hand: release-please updates `package.json`/`package-lock.json` and the lines marked `x-release-please-version` in `digiwatt-blocks.php`, `includes/class-dwb.php`, and `README.md`. The zip is `git archive` of the tag plus a `composer install --no-dev` `vendor/` (needed for plugin-update-checker, which updates installs from the release zip). Files left out of it are listed as `export-ignore` in `.gitattributes`.

## Architecture

- `digiwatt-blocks.php` defines `DWB_PLUGIN_FILE` and loads `includes/class-dwb.php`, a singleton (`dwb()`, also `$GLOBALS['dwb']`) that defines the `DWB_*` path/URL constants and `include_once`s every `blocks/<slug>.php`. **New blocks must be added to `includes()` there, and imported in `blocks/index.js`.**
- Each block is a `blocks/<slug>/` folder plus a `blocks/<slug>.php` file:
  - `blocks/<slug>/block.json` is the single source for name, attributes and supports (`apiVersion` 3, so blocks work in the iframed editor). Its `editorScript` is the shared `dwb-block-script` handle; `style`/`editorStyle` point at the folder's `style.css`/`editor.css`.
  - `blocks/<slug>.php` calls `register_block_type( DWB_ABSPATH . 'blocks/<slug>' )` on `init` (adding a `render_callback` for dynamic blocks).
  - `blocks/<slug>/index.js` calls `registerBlockType( metadata, { edit, save } )` with the imported block.json.
- `includes/functions.php` registers `dwb-block-script` (the single `assets/build/blocks.js` bundle) on `init` priority 5, and versions every `dwb/*` block's assets with `DWB_VERSION` through `block_type_metadata`.
- Block styles use the active theme's presets with fallbacks (`var(--wp--preset--color--muted, #5e626a)`), so they follow the theme, including its dark mode.
- **Dynamic blocks** (`dwb/post-header`, `dwb/read-time`) have no `save`; PHP `render_callback`s (`render_block_digiwatt_*`) render the front end. The editor preview in `edit.js` copies the PHP markup by hand, so markup changes have to be made in both places.
- **Static blocks** (`dwb/about-block`, `dwb/tagline-block`; note the `-block` suffix) use a JS `save`. Changing `save` output invalidates existing content unless you add a `deprecated` entry (see `blocks/about/index.js`). Deprecations without an `apiVersion` behave as API v1, which is how the pre-0.5.0 saves (without `useBlockProps.save()`) still validate.
- **Legacy blocks:** `dwb/post-header` and `dwb/tagline-block` are hidden from the inserter (`supports.inserter: false`) and kept only so old content renders.
- `dwb/read-time` reads `postId` from block context, so it works in Query Loops and templates. Reading time (words / 200, rounded up, at least 1) is computed in both `blocks/read-time/edit.js` (editor) and `dwb_reading_minutes()` in `includes/functions.php` (front end).

# wp-plugin-starter

A minimal WordPress plugin skeleton with a dependency-free build that produces an installable zip. Use it as a GitHub template repository.

## Start a new plugin

```bash
gh repo create your-github-user/your-plugin-name --template quietcactus/wp-plugin-starter --public --clone
cd your-plugin-name
```

Then rename the placeholders. Every name below must change together, or the build refuses to run:

| Placeholder          | Rename to             | Where                                                        |
| -------------------- | --------------------- | ------------------------------------------------------------ |
| `my-plugin`          | `your-plugin-name`    | `package.json` `name` and `files`, the main file name, readme.txt install step |
| `My Plugin`          | `Your Plugin Name`    | Plugin header, readme.txt title, `package.json` description  |
| `MY_PLUGIN_`         | `YOUR_PLUGIN_NAME_`   | Constants in the main file                                   |
| `My_Plugin`          | `Your_Plugin_Name`    | Class name and the `init` hook                               |
| `class-my-plugin.php`| `class-your-plugin-name.php` | `includes/` and the `require_once`                        |
| `Your Name`, `your-github-user`, `your-wporg-username` | yours | Plugin header (including `Update URI`), `MY_PLUGIN_UPDATE_URI`, readme.txt `Contributors` |

Finally, replace this README with the plugin's own.

## Build

```bash
npm run build
```

Only Node is needed, there is nothing to `npm install`. The build:

- reads the slug from `package.json` `name` and ships exactly what `package.json` `files` lists, leaving out `tests/`, `node_modules/` and dotfiles inside those directories;
- refuses to build if the plugin header `Version`, any `*_VERSION` constant in the main file and the readme.txt `Stable tag` disagree;
- warns when building from anything but a clean `main` with every branch merged;
- reads the zip back and fails unless every file is there under a single top-level `my-plugin/` directory with forward-slash paths. A flat zip, or one with backslash paths from Windows tooling, will not install correctly.

Add a directory to `files` when you create one, such as `assets`. Ship `README.md` too if you want it in the zip.

## Release

1. Bump `Version`, `MY_PLUGIN_VERSION` and the readme.txt `Stable tag`, and merge to `main`.
2. On an up-to-date `main`, run `npm run release`. Add `-- --dry-run` to build and check without publishing.

The script builds the zip and creates the GitHub release with it attached, in the repo the `Update URI` header names. It runs on your machine with the `gh` CLI, logged in, so it needs no GitHub Actions. It refuses to publish from anything but a clean `main` that matches `origin/main`, to a repo that is not public, or a version that is already released.

Sites with auto-updates on install a new release by themselves, so test the zip first.

## Updates

Installed copies update from this repo's GitHub releases, through the normal Plugins screen and the per-site auto-update toggle. `includes/class-my-plugin-updater.php` reads the tag that `releases/latest` redirects to (no GitHub API, so no rate limit), caches it for 12 hours, and offers `releases/download/<tag>/my-plugin.zip`. The "View details" links are hidden, so sites show no changelog or repo links.

For that to work:

- the repo is public;
- the `Update URI` header and `MY_PLUGIN_UPDATE_URI` both hold the repo URL, exactly;
- each release is tagged `vX.Y.Z` matching the header `Version` and has `my-plugin.zip` attached, which `npm run release` does;
- drafts and pre-releases are skipped, since `releases/latest` ignores them.

Check: `php includes/tests/test-updater.php`.

If the plugin goes to wordpress.org instead, delete the `Update URI` header, the constant, the updater file and its `require_once`.

## Keeping the build in sync

`scripts/build-dist.js` and `scripts/release.js` hold nothing plugin-specific, so they are the same files in every plugin made from this template. Fix bugs here, then copy the files over the plugin's copies. Do not edit a plugin's copy in place.

## Listing media

`.wordpress-org/` holds the wordpress.org screenshots, banners and icons. It never ships in the zip. See the README in that directory.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

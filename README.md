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
| `Your Name`, `your-github-user`, `your-wporg-username` | yours | Plugin header, readme.txt `Contributors` |

Finally, replace this README with the plugin's own.

## Build

```bash
npm run build
gh release create "v$(npm run -s build -- --version)" dist/my-plugin.zip
```

Only Node is needed, there is nothing to `npm install`. The build:

- reads the slug from `package.json` `name` and ships exactly what `package.json` `files` lists, leaving out `tests/`, `node_modules/` and dotfiles inside those directories;
- refuses to build if the plugin header `Version`, any `*_VERSION` constant in the main file and the readme.txt `Stable tag` disagree;
- warns when building from anything but a clean `main` with every branch merged;
- reads the zip back and fails unless every file is there under a single top-level `my-plugin/` directory with forward-slash paths. A flat zip, or one with backslash paths from Windows tooling, will not install correctly.

Add a directory to `files` when you create one, such as `assets`. Ship `README.md` too if you want it in the zip.

## Keeping the build in sync

`scripts/build-dist.js` holds nothing plugin-specific, so it is the same file in every plugin made from this template. Fix bugs here, then copy the file over the plugin's copy. Do not edit a plugin's copy in place.

## Listing media

`.wordpress-org/` holds the wordpress.org screenshots, banners and icons. It never ships in the zip. See the README in that directory.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

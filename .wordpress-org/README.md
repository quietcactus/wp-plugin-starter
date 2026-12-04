# wordpress.org listing media

Nothing in this directory ships in the plugin zip. It maps to the `assets/`
directory at the **root** of the wordpress.org SVN repository - a sibling of
`trunk/`, not the plugin's own `assets/` folder.

| File                  | Size        | Notes                          |
| --------------------- | ----------- | ------------------------------ |
| `screenshot-1.png`    | any, ~1280w | One per `== Screenshots ==` entry. |
| `banner-772x250.png`  | 772x250     | Listing header.                |
| `banner-1544x500.png` | 1544x500    | Retina listing header.         |
| `icon-128x128.png`    | 128x128     | Search results icon.           |
| `icon-256x256.png`    | 256x256     | Retina search results icon.    |

Screenshot order and captions are driven by the `== Screenshots ==` section of
`readme.txt`. Renumbering the files without editing that section silently
mislabels them.

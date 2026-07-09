# DCG Landing Page

Landing page for Dioguardi Consultation Group, Inc. (DCG), an independent IT advisory serving small businesses since 2000.

## What's here

```
index.html          The site. Open it directly or serve it — no build step.
assets/             Logo, favicon, and the hero background video.
wordpress-theme/    The same site as an installable WordPress theme (PHP).
docs/WIREFRAME.md   The conversion wireframe the layout was built from.
.nojekyll           Tells GitHub Pages to serve assets/ verbatim.
```

## View it locally

Open `index.html` in a browser. For the fonts and video to load reliably, serve it over HTTP instead of the `file://` protocol:

```bash
# Python 3
python -m http.server 8000
# then visit http://localhost:8000
```

## Host it on GitHub Pages

1. Push this folder to a GitHub repository (see below).
2. In the repo, go to **Settings > Pages**.
3. Under **Build and deployment**, set **Source** to *Deploy from a branch*, pick the `main` branch and the `/ (root)` folder, and save.
4. Your site goes live at `https://<your-username>.github.io/<repo-name>/` within a minute or two.

`index.html` is at the repo root, so Pages serves it as the home page with no extra config.

## The WordPress theme

The `wordpress-theme/` folder is a self-contained theme (`style.css`, `front-page.php`, `functions.php`, `header.php`, `footer.php`). GitHub Pages ignores it because Pages does not run PHP. To use it, copy the folder into a WordPress install under `wp-content/themes/`, activate it, and set a static front page.

## Notes

- The hero background video (`assets/video/hero-bg.mp4`) is about 34 MB. That is within GitHub limits but is the largest file in the repo.
- Fonts (Fraunces and Public Sans) load from Google Fonts, so the live site needs an internet connection to render the intended typography.
- Motion respects `prefers-reduced-motion`, and the custom cursor is disabled on touch devices.

# bdnetzone.com

Website for **M/s. Net Zone**, a BTRC-licensed internet service provider (ISP)
serving Sreenagar and Sirajdikhan upazilas in Munshiganj, Bangladesh.

Live site: https://bdnetzone.com (WordPress) · Static mirror: `preview/`

## What is in here

| Folder | Contents |
|---|---|
| `theme/netzone/` | The WordPress theme that runs the live site. Generated from `src/`. |
| `src/` | Build pipeline: page bodies plus the two Python scripts that assemble everything. |
| `preview/` | Static build of all 22 pages. Open `preview/index.html` to view the site offline. |
| `content/blog-posts/` | 12 ready-to-paste blog posts for wp-admin. |
| `docs/` | Install guide and the WordPress owner's manual. |

## Building

Requires Python 3. No dependencies to install.

```bash
cd src
python3 build.py      # rebuild the static pages in preview/
python3 wp_build.py   # rebuild the WordPress theme in theme/netzone/
```

Edit the sources, never `theme/netzone/` directly. See `CLAUDE.md` for the full
map of which file controls what.

## Deploying

Push to `main`. The GitHub Action in `.github/workflows/deploy.yml` uploads
`theme/netzone/` to the live server over FTPS, then purge SpeedyCache in wp-admin.

The Action needs four repository secrets: `FTP_SERVER`, `FTP_USERNAME`,
`FTP_PASSWORD` and `FTP_SERVER_DIR`.

Blog posts, pages and contact details are managed in WordPress, not here.

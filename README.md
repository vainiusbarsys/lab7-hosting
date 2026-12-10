# Lab 7 – Hosting platforms

Test files for comparing hosting environments.

| File | Purpose |
|---|---|
| `index.html` | Static page (HTML, CSS, JavaScript) – works on GitHub Pages |
| `diag.php` | Diagnostic page: PHP version, HTTPS, database and file-storage tests |
| `start.sh` | Starts MariaDB and the PHP built-in server in a GitHub Codespace |
| `compose.yaml` | PHP + MariaDB stack for the university hosting (Dockge) |

## GitHub Codespaces (cloud "localhost")

1. Code → Codespaces → Create codespace on main.
2. In the terminal run `bash start.sh`.
3. Open the forwarded port 8000 and go to `/diag.php`.

## GitHub Pages (static hosting)

Settings → Pages → Deploy from a branch → `main` / root.
`index.html` works; `diag.php` is not executed because Pages serves static files only.

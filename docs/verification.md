# Release verification — 2026-11-29

- WordPress 7.1.5; PHP 8.5.3; isolated SQLite test installation.
- Installed exact release ZIP with WP-CLI, activated it, and ran WordPress Plugin Check: no errors or warnings reported. See [check output](plugin-check.txt).
- PHP syntax and JavaScript syntax passed.
- Isolated headless Google Chrome 158.0.8127.37: default and invalid inputs, two independent shortcode instances, default-off and explicit opt-in attribution, exact downloaded output, Enter-key submission, and reset-on-reload passed.
- Desktop light mode (1200px viewport) and mobile dark mode (390px viewport) screenshots inspected: readable labels/results and no horizontal overflow. [Browser evidence](browser-results.json).
- No external HTTP requests were made by these widgets. Download uses a local Blob URL, not an upload.
- No persistent data or options are created. Uninstall handler contains only the WordPress execution guard; no shared data is deleted.
- Browser fallback used because managed OpenClaw browser tool was unavailable in the worker. **Not** reported as managed-browser or cross-browser testing.
- GitHub release is separate from WordPress.org directory review. No directory submission/approval claimed here.

Release ZIP SHA256: `80f15fdd81a8a08d8d29cee99de41a4d11c157662a49ad703e9cd11800e45824`.

Tournament property checks for 2–13 teams: each pair exactly once, each team exactly once per round including byes; reversed double leg tested. Duplicate names rejected, HTML-like names displayed as text.

Uninstall/deactivation and reinstall of the same ZIP succeeded; Plugin Check was rerun after reinstall and again reported no errors.

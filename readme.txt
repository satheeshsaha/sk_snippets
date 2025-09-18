=== SK Snippets ===
Contributors: Satheesh Kumar M
Tags: snippets, code, sync, import, export, git, developer
Requires at least: 5.0
Tested up to: 6.x
Stable tag: 1.1.0
License: GPLv2 or later

SK Snippets provides a snippet manager that stores snippets in both a database table and mirrored PHP files (in wp-content/sk-snippets). This enables version control with Git and 2-way synchronization between files and DB.

== Description ==
SK Snippets is a minimal, developer-focused plugin that:
* Stores code snippets in a custom DB table (wp_{prefix}_sk_snippets).
* Mirrors each snippet as a PHP file in wp-content/sk-snippets/ so you can manage snippets with Git on your local/staging/production environments.
* Two-way sync:
  - If a PHP file on disk is newer, the DB will be updated from file.
  - If the DB entry is newer, the file will be written from the DB.
* Manage snippets in WP Admin: create, edit, activate/deactivate, delete.
* Import/Export: JSON export/import, ZIP export/import (PHP files).
* Code editor (CodeMirror via WP code editor).

== Installation ==
1. Upload the `sk-snippets` directory to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Use the SK Snippets admin page to add snippets or import/export.

== Usage ==
- Add snippets from Dashboard -> SK Snippets -> Add New.
- Snippets are saved in DB and mirrored to files in wp-content/sk-snippets/.
- You can commit that folder to Git for version control.
- If you edit files directly (in Git), admin UI will pick up the file changes on next admin page load (2-way sync).

== Changelog ==
2.1.3
* Split code into includes for maintainability.
* Keep same behaviour and compatibility.

== Future ideas ==
* Per-environment flags
* Git integration helpers (pull/push from WP)
* Web-based diff view
* Role-based access

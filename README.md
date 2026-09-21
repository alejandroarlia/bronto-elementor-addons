# Bronto Elementor Addons

Private ZIP distribution of Elementor widgets for Bronto websites.

## Requirements

- WordPress 6.5 or later.
- PHP 8.0 or later.
- Elementor installed, active, and version 3.20.0 or later. The plugin does not register its category or widgets with an unsupported Elementor version.

## Install or update

1. Download the approved versioned ZIP from the private distribution channel.
2. In WordPress, open **Plugins → Add New → Upload Plugin**, select the ZIP, and install it.
3. Activate **Bronto Elementor Addons**. Elementor must already be active.
4. For an update, upload the newer ZIP and approve the replacement when WordPress prompts you. Back up the current ZIP first if you may need to roll back.

## Configure and use

Open **Settings → Bronto Elementor Addons** to enable or disable each widget site-wide. Enabled widgets are available in the **Bronto** Elementor category:

- **Animated Brands Grid** for animated logo or brand grids.
- **Text Strip Marquee** for continuously scrolling text strips.
- **Linear Image Carousel** for linear image and logo carousels.

The plugin keeps its settings when it is uninstalled, so a later reinstall can reuse the existing widget availability choices.

The widgets respect the operating system's reduced-motion preference. Animated Brands Grid does not rotate items while reduced motion is preferred, and its fade transitions are disabled. Text Strip Marquee and Linear Image Carousel also disable their continuous motion.

## Build and quality checks

Install the development tools from the plugin root:

```bash
composer install
```

Run all PHP quality gates (runtime PHP syntax, WordPress coding standards, PHP 8.0 compatibility, and isolated unit tests):

```bash
composer check
```

Individual commands are also available when investigating a failure:

```bash
composer run lint
composer run phpcs
composer test
node --check assets/js/animated-brands-grid.js
bash -n bump.sh
bash -n build-zip.sh
```

The PHPUnit suite contains isolated unit tests only. It uses deterministic stubs instead of WordPress, Elementor, or a database, and covers settings normalization plus inactive, outdated, supported, and unavailable-version Elementor compatibility behavior. WordPress and Elementor runtime smoke testing remains a manual release check on a representative site.

Create a production package with:

```bash
./build-zip.sh --production
```

`./bump.sh major|minor|patch|MAJOR.MINOR.PATCH` synchronizes the plugin header and internal version before a new release build. The production build validates the synchronized version, lints runtime PHP when PHP is available, creates `dist/bronto-elementor-addons-VERSION.zip`, and prints its SHA-256 digest. It refuses to overwrite an existing artifact; use a clean checkout or a clean temporary copy to make a fresh package.

## Roll back

Keep prior approved ZIPs in the private release archive. To roll back, deactivate the current plugin, upload the selected prior ZIP through **Plugins → Add New → Upload Plugin**, approve its replacement, and reactivate it. Verify the affected Elementor pages after the rollback. The plugin settings are retained.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).

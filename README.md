# Zabbix Dashboard Header

Static Zabbix dashboard widget for section headers, subtitles, and dividers.

This module restores a simple presentation capability that is missing from modern Zabbix 7.x dashboards: a lightweight header block you can place between graphs, tables, and status widgets. It is intended for both interactive dashboards and scheduled report PDFs.

## Features

- Static section header with no item, host, or API dependency
- Optional subtitle
- Optional divider line
- Left, center, or right alignment
- Small, medium, or large title sizing
- Transparent background that inherits the active Zabbix theme

## Repository Layout

This repository is the module root. Clone or copy it directly into the Zabbix frontend `ui/modules` directory using the directory name `zabbix_dashboard_header`.

```text
zabbix_dashboard_header/
├── manifest.json
├── Widget.php
├── actions/
├── assets/
├── includes/
└── views/
```

## Requirements

- Zabbix frontend with filesystem access to the `ui/modules` directory
- Super admin access in Zabbix to scan and enable frontend modules
- Zabbix 7.x frontend module support

The implementation follows the current Zabbix frontend widget/module structure documented for Zabbix `7.4 (current)` and the same module pattern used by Zabbix `7.0` widget development docs.

## Installation

### Option 1: Clone from GitHub

Clone the repository into the Zabbix frontend modules directory and keep the folder name as `zabbix_dashboard_header`.

```bash
cd /usr/share/zabbix/ui/modules
git clone https://github.com/<your-user>/zabbix-dashboard-header.git zabbix_dashboard_header
```

If your installation uses a different frontend root, clone into that installation's `ui/modules` directory instead.

### Option 2: Copy a release archive

1. Download the repository ZIP from GitHub.
2. Extract it.
3. Copy the extracted module directory to:

```text
/usr/share/zabbix/ui/modules/zabbix_dashboard_header
```

### Enable the module in Zabbix

Zabbix frontend modules are registered from the UI:

1. Sign in as a user with the `Super admin` role.
2. Open `Administration -> General -> Modules`.
3. Click `Scan directory`.
4. Find `Dashboard Header`.
5. Click the `Disabled` status link to enable it.

Once enabled, the widget becomes available immediately in the dashboard widget picker.

## Usage

1. Open a dashboard in edit mode.
2. Click `Add widget`.
3. Select `Dashboard Header`.
4. Configure:
   - `Title`
   - `Subtitle` (optional)
   - `Divider`
   - `Alignment`
   - `Size`
5. Save the widget and then save the dashboard.

For the cleanest section-break look, set the built-in widget `Name` to something minimal or hide the widget header in your dashboard layout if that matches your reporting style.

## Example

```text
SQL SERVERS
Production cluster - availability and performance
-----------------------------------------------
```

## Development Notes

- No backend processing
- No API calls
- No JavaScript runtime dependency
- Rendering is handled by standard Zabbix widget PHP views and CSS assets

## Public GitHub Release Checklist

Before publishing this repository publicly, update:

1. The clone URL in the installation section.
2. The `author` field in `manifest.json` if you want your preferred public name shown in Zabbix.
3. Your preferred open-source license file, if you want the repository to be reusable by others.

## References

- Zabbix Developer Center: Module file structure
  https://www.zabbix.com/documentation/current/en/devel/modules/file_structure
- Zabbix Developer Center: Register a new module
  https://www.zabbix.com/documentation/current/en/devel/modules/file_structure/register
- Zabbix Developer Center: Create a widget tutorial
  https://www.zabbix.com/documentation/current/en/devel/modules/tutorials/widget

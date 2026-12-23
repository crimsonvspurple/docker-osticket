# github.com/crimsonvspurple/docker-osticket

Fork of [tiredofit/docker-osticket](https://github.com/tiredofit/docker-osticket), which was archived on 7 October 2025.

* * *
## About

This builds a Docker image for [osTicket](https://www.osticket.com), an open source helpdesk.

* osTicket v1.18.5
* PHP 8.4.29 (the newest PHP release osTicket v1.18.5 supports; PHP 8.5 is not supported upstream)
* Debian Trixie, Nginx, and PHP-FPM
* Installs and configures itself on first start

## Maintainer

- [CvP](https://github.com/crimsonvspurple)
- Original image by [Dave Conroy](https://github.com/tiredofit)

## Table of Contents


- [About](#about)
- [Maintainer](#maintainer)
- [Table of Contents](#table-of-contents)
- [Prerequisites and Assumptions](#prerequisites-and-assumptions)
- [Installation](#installation)
  - [Build from Source](#build-from-source)
  - [Prebuilt Images](#prebuilt-images)
- [Configuration](#configuration)
  - [Quick Start](#quick-start)
  - [Persistent Storage](#persistent-storage)
  - [Environment Variables](#environment-variables)
    - [Base Images used](#base-images-used)
  - [Support Note Plugin](#support-note-plugin)
  - [Networking](#networking)
- [Maintenance](#maintenance)
  - [Shell Access](#shell-access)
- [Support](#support)
  - [Usage](#usage)
  - [Bugfixes](#bugfixes)
  - [Feature Requests](#feature-requests)
  - [Updates](#updates)
- [License](#license)
- [References](#references)

## Prerequisites and Assumptions
*  Assumes you are using some sort of SSL terminating reverse proxy such as:
   *  [Traefik](https://github.com/tiredofit/docker-traefik)
   *  [Nginx](https://github.com/jc21/nginx-proxy-manager)
   *  [Caddy](https://github.com/caddyserver/caddy)
*  Requires access to a MySQL/MariaDB Server

## Installation

### Build from Source
Clone this repository and build the image with `docker build -t (imagename) .`

### Prebuilt Images

The image is published as a private package on GitHub Container Registry:

- `ghcr.io/crimsonvspurple/docker-osticket:1.18.5`
- `ghcr.io/crimsonvspurple/docker-osticket:4.2.0`
- `ghcr.io/crimsonvspurple/docker-osticket:latest`

A private package needs a GitHub token with `read:packages` to pull. Anonymous pulls work only after the package is made public, and GitHub does not allow changing a public package back to private.

## Configuration

### Quick Start

- The quickest way to get started is using [docker-compose](https://docs.docker.com/compose/). See the examples folder for a working [docker-compose.yml](examples/docker-compose.yml) that can be modified for development or production use.

- Set various [environment variables](#environment-variables) to understand the capabilities of this image.
- Map [persistent storage](#data-volumes) for access to configuration and data files for backup.
- Make [networking ports](#networking) available for public access if necessary

**The first boot can take from 2 minutes - 5 minutes depending on your CPU to setup the proper schemas.**

- Login to the web server and enter in your admin email address, admin password and start configuring the system!

### Persistent Storage
The following directories are used for configuration and can be mapped for persistent storage.

| Directory       | Description                                                                                 |
| --------------- | ------------------------------------------------------------------------------------------- |
| `/www/osticket` | (Not needed as we want to keep base clean, move to a custom/assets approach) Root Directory |
| `/www/logs`     | Nginx and php-fpm logfiles                                                                  |

### Environment Variables

#### Base Images used

The image is `php:8.4.29-fpm-trixie` plus Nginx from Debian Trixie. Outgoing mail uses `msmtp`. osTicket v1.18.5 supports PHP 8.2 through 8.4 and recommends 8.4, so this image stays on the latest 8.4 patch rather than PHP 8.5.

PHP's IMAP extension was removed in PHP 8.4. Mail fetching uses osTicket's laminas-mail stack, which needs the ctype extension shipped with PHP.


| Parameter         | Description                                                                 | default                 |
| ----------------- | --------------------------------------------------------------------------- | ----------------------- |
| `INSTALL_SECRET`  | Required random installation secret. The container exits if this is empty    |                         |
| `INSTALL_EMAIL`   | Installer Email (Use different email then ADMIN_EMAIL)                      | `helpdesk@example.com`  |
| `INSTALL_NAME`    | Site Name                                                                   | `My Helpdesk`           |
| `INSTALL_URL`     | Full http or https address of the helpdesk, used for links in mails. Only read when the database is empty; change it later in the Admin Panel (Settings > System) | `http://localhost`      |
| `ADMIN_FIRSTNAME` | First name of Admin User                                                    |                         |
| `ADMIN_LASTNAME`  | Last name of Admin User                                                     |                         |
| `ADMIN_EMAIL`     | Admin Email address (Make sure it is different than INSTALL_EMAIL)          |                         |
| `ADMIN_USER`      | Admin Username. At least 5 characters                                       |                         |
| `ADMIN_PASS`      | Admin Password                                                              |                         |
| `CRON_INTERVAL`   | Amount of time in Minutes to Check Incoming Mail                            | `10`                    |
| `DB_HOST`         | Host or container name of MariaDB Server e.g. `osticket-db`                 |                         |
| `DB_PORT`         | MariaDB Port                                                                | `3306`                  |
| `DB_NAME`         | MariaDB Database name e.g. `osticket`                                       |                         |
| `DB_USER`         | MariaDB Username for above Database e.g. `osticket`                         |                         |
| `DB_PASS`         | MariaDB Password for above Database e.g. `password`                         |                         |
| `DB_PREFIX`       | Prefix for Tables                                                           | `ost_`                  |
| `SMTP_HOST`       | SMTP Host                                                                   | `postfix`               |
| `SMTP_PORT`       | SMTP Host Port                                                              | `25`                    |
| `SMTP_FROM`       | SMTP From Address                                                           | `osticket@hostname.com` |
| `SMTP_TLS`        | Should TLS be used (`0`=no `1`=yes)                                         | `1`                     |
| `SMTP_USER`       | SMTP Authentication user                                                    |                         |
| `SMTP_PASS`       | SMTP Authentication password                                                |                         |
| `TRUSTED_PROXIES` | Comma separated IPs or CIDRs of reverse proxies whose `X-Forwarded-For` is trusted, e.g. the proxy's Docker network plus the Cloudflare ranges. Without it, `VIRTUAL_HOST` trusts every proxy (`*`) |                         |
| `SUPPORT_NOTE_URL` | Service URL of the [Support Note plugin](#support-note-plugin). Set together with `SUPPORT_NOTE_KEY`, it adds and enables the plugin on every start |                         |
| `SUPPORT_NOTE_KEY` | Key that the Support Note plugin sends to the service                      |                         |


Nginx access logs independently trust the Docker/Traefik private ranges `10.0.0.0/8` and `172.16.0.0/12` on `X-Forwarded-For`, so `$remote_addr` is the real client even when `TRUSTED_PROXIES` is unset. Spoofed addresses further left in the header are ignored.

### Upgrading

The webroot volume keeps the code it was installed with until the image ships a different osTicket build. On start the entrypoint compares `include/.docker-osticket-version` in the volume with the image, and when they differ it saves the old code to `include/.code-backups/` (newest 3 kept), copies the new code in, keeps `include/ost-config.php` and installed plugins, and runs `php manage.php upgrade` for any schema changes. Back up the database before pulling a new image.

### Support Note Plugin

`support-note` adds an internal note to a new ticket with what your own service knows about the customer, for example their orders. Agents see internal notes; the customer does not, neither in the portal nor by mail.

1. Your site mails the helpdesk with an `X-Support-Reference` header that says who the customer is. Sign it: anybody can mail the helpdesk with a header of their own. It may hold up to 1000 letters, digits and `. _ ~ + / = -`.
2. When that mail opens a ticket, the plugin sends `GET` to the service URL with the headers `X-Support-Reference` (as it came) and `X-Support-Note-Key` (the saved key).
3. The service checks both and answers `200` with `{"title": "...", "html": "..."}`, also accepted inside `data`. It escapes its own values. osTicket stores at most 65,535 bytes per note and cuts the rest without a warning.

Tickets without the header are left alone. When the service fails or takes longer than 30 seconds, the ticket is still created and the note says what went wrong.

To set it up, set `SUPPORT_NOTE_URL` and `SUPPORT_NOTE_KEY` and restart the container. Every start saves these values and enables the plugin again, so change it there and not in the Admin Panel. Without the two variables, open **Admin Panel > Manage > Plugins**, add **Support Note**, add an instance with the URL and the key, and enable both the instance and the plugin. The key is stored encrypted either way. The entrypoint copies this plugin from the image on every start, so a new image also updates it on an existing install.

### Networking

The following ports are exposed.

| Port | Description |
| ---- | ----------- |
| `80` | HTTP        |

* * *
## Maintenance

### Shell Access

For debugging and maintenance purposes you may want access the containers shell.

``bash
docker exec -it (whatever your container name is) bash
``
## Support

This fork tracks current osTicket and PHP releases. Third-party plugins are pinned to commit SHAs via Dockerfile ARGs. Issues for this image belong on this repository. The original project is archived.

## License
MIT. See [LICENSE](LICENSE) for more details.

## References

* https://osticket.com


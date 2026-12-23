## 4.2.0 2026-12-23 <github.com/crimsonvspurple>

   ### Added
      - `support-note` plugin: when the mail that opens a ticket has a signed `X-Support-Reference` header, it asks your own service about that customer and stores the answer as an internal note, which the customer cannot see. It does nothing until it is enabled, with `SUPPORT_NOTE_URL` and `SUPPORT_NOTE_KEY` or in the Admin Panel
      - The entrypoint copies the plugins of this repository into the webroot on every start, so existing installs get them, and later versions of them, without an osTicket update

   ### Fixed
      - A new installation stopped with `Helpdesk URL required`: osTicket v1.18.5 asks for the URL under another name than the install script used. `INSTALL_URL` is now passed on as `helpdesk_url`, and is in the README. Existing installs were not affected


## 4.1.4 2026-12-17 <github.com/crimsonvspurple>

   ### Security
      - Base image is now `php:8.4.29-fpm-trixie` (PHP 8.4.29, fixes CVE-2026-128988, shell escaping bypass that can lead to command injection)


## 4.1.3 2026-12-14 <github.com/crimsonvspurple>

   ### Changed
      - osTicket is now v1.18.5 (was v1.18.4); image tag `1.18.5`
      - PHP stays on 8.4.28 (newest 8.4 release)


## 4.1.2 2026-11-30 <github.com/crimsonvspurple>

   ### Fixed
      - Nginx now trusts Docker/Traefik private ranges (`10.0.0.0/8`, `172.16.0.0/12`) on `X-Forwarded-For` and logs the real client IP in `$remote_addr`. Spoofed addresses further left in the header are ignored.


## 4.1.1 2026-11-27 <github.com/crimsonvspurple>

   ### Changed
      - Base image is now `php:8.4.28-fpm-trixie` (PHP 8.4.28 security release)


## 4.1.0 2026-11-25 <github.com/crimsonvspurple>

   ### Added
      - Existing installs are upgraded to the osTicket code in the image. The image writes its version to `include/.docker-osticket-version`; when the volume holds a different version, the entrypoint saves the current code to `include/.code-backups/` (newest 3 kept), copies the new code over it and runs `php manage.php upgrade`. `include/ost-config.php` and installed plugins are left as they are; plugins the image adds are copied in only when missing
      - `TRUSTED_PROXIES` sets the reverse proxies whose `X-Forwarded-For` osTicket trusts (IPs or CIDRs, comma separated), so logs and login lockouts see the real client IP

   ### Fixed
      - Existing installs never received new osTicket code: the entrypoint only copied code when `index.php` was missing, so a volume installed with an older image kept running that older osTicket


## 4.0.1 2026-11-05 <github.com/crimsonvspurple>

   ### Changed
      - Base image is now `php:8.4.27-fpm-trixie` (Debian Trixie)
      - Official osTicket-plugins and all third-party plugins are pinned to commit SHAs (ARGs) so rebuilds are reproducible; bump the ARGs deliberately on updates


## 4.0.0 2026-10-22 <github.com/crimsonvspurple>

   ### Added
      - osTicket v1.18.4
      - PHP 8.4.27 on Debian Trixie, the latest PHP release osTicket v1.18.4 supports (PHP 8.2 through 8.4, 8.4 recommended)

   ### Changed
      - Base image is now the official `php:8.4.27-fpm-trixie` image with Nginx, because `tiredofit/nginx-php-fpm` is no longer published
      - A git checkout of the v1.18.4 tag is labeled `v1.18.4` instead of `1.18-git`
      - Existing installs keep their files and database. PHP 8.4 return types are applied in place so deprecations are not printed into the page
      - Cron calls `/usr/local/bin/php`. Cron's PATH does not include `/usr/local/bin`, so `php` was not found and scheduled mail checks never ran
      - `INSTALL_SECRET` is required. The installer no longer generates a secret or writes `secret.txt` into the web root
      - PHP 8.5 is not used: osTicket v1.18.4 does not support it
      - PHP IMAP is omitted. PHP 8.4 removed the extension, and osTicket fetches mail through laminas-mail
      - Dropped the field-radiobuttons plugin. Its GitHub repository no longer exists
      - Point multi-ldap and Microsoft Teams plugins at their current repositories
      - Accept `SMTP_PASS`, which is the documented variable name
      - Example compose file uses MariaDB 11.4


## 3.6.2 2023-07-30 <dave at tiredofit dot ca>

   ### Changed
      - Resolve issues with nginx configuration


## 3.6.1 2023-07-29 <jaydio@github>

   ### Changed
      - Fix spelling mistake in Dockerfile when enabling Zip extension


## 3.6.0 2023-07-28 <dave at tiredofit dot ca>

   ### Added
      - PHP 8.2 base

   ### Changed
      - Fix upstream issue with mysql command not being found due to changes in MariaDB client library
      - Rework writing cron scheduler


## 3.5.7 2023-07-27 <dave at tiredofit dot ca>

   ### Added
      - OS Ticket 1.18


## 3.5.6 2023-07-27 <dave at tiredofit dot ca>

   ### Added
      - Os Ticket 1.17.4


## 3.5.5 2023-06-05 <dekat@github>

   ### Changed
      - Fix for Admin name size check
      - Show errors on installation


## 3.5.4 2023-05-27 <dave at tiredofit dot ca>

   ### Changed
      - Fix for unterminated sed command


## 3.5.3 2023-04-14 <dave at tiredofit dot ca>

   ### Changed
      - Revert 3.5.2 and start doing 5 character checks on ADMIN_USER
      - Fix a problem with CRON_INTERVAL not being used


## 3.5.2 2023-04-14 <dave at tiredofit dot ca>

   ### Added
      - Add check for ADMIN_PASS size. Fail if <5 characters


## 3.5.1 2023-04-06 <dave at tiredofit dot ca>

   ### Added
      - Switch to PHP 8.1


## 3.5.0 2023-03-17 <dave at tiredofit dot ca>

   ### Added
      - Modernize Image
      - OsTicket 1.17.3


## 3.4.1 2022-06-23 <dave at tiredofit dot ca>

   ### Added
      - Support tiredofit/nginx:6.0.0 and tiredofit/nginx-php-fpm:7.0.0 changes


## 3.4.0 2021-11-23 <dave at tiredofit dot ca>

   ### Added
      - OSTIcket 1.15.4
      - Debian Bullseye base


## 3.3.3 2021-09-06 <eflukx@github>

   ### Fixed
      - Fix spelling mistake in Dockerfile for archiver plugin

## 3.3.2 2021-08-11 <cdhowie@github>

   ### Fixed
      - Clean NGINX_WEBROOT extra /www/ prefix from crontab

## 3.3.1 2021-08-11 <cdhowie@github>

   ### Changed
      - Cleanup composer cache
      - Cleanup Debian package cache to reduce image size 


## 3.3.0 2021-08-11 <dave at tiredofit dot ca>

   ### Added
      - Switch from Alpine to Debian base due to musl not supporting some functions OSTicket requires
      - Upgrade OSTicket to 1.15.3
      - PHP 7.4


## 3.2.1 2021-02-16 <leMail at github>

   ### Fixed
      - Removed erroneous argument in cron job


## 3.2.0 2020-06-15 <dave at tiredofit dot ca>

   ### Added
      - Update to support tiredofit/alpine 5.x.x base images


## 3.1.2 2020-01-02 <dave at tiredofit dot ca>

   ### Changed
      - Switch to php7-pecl-memcached


## 3.1.1 2020-01-02 <dave at tiredofit dot ca>

   ### Changed
      - Additional Changes to support new tiredofit/alpine base image


## 3.1.0 2019-12-29 <dave at tiredofit dot ca>

   ### Added
      - Support new tiredofit/nginx and tireofit/alpine base images


## 3.0.2 2019-12-17 <dave at tiredofit dot ca>

   ### Added
      - OSTicket 1.14.1
      - Refactored to support new tiredofit/nginx-php-fpm base image


## 3.0.1 2019-11-12 <dave at tiredofit dot ca>

* OSTicket 1.14-rc2

## 3.0 2019-09-12 <dave at tiredofit dot ca>

* Modernize Image
* Added many plugins
* OSTicket 1.14rc1
* PHP 7.3
* Alpine 3.10

## 2.8 2018-02-01 <dave at tiredofit dot ca>

* Pull sources from Github instead of mainwebsite
* Compile auth-ldap plugin

## 2.7 2018-02-01 <dave at tiredofit dot ca>

* Rebase

## 2.6 2017-10-05 <dave at tiredofit dot ca>

* Fix Broken Detection of new install

## 2.5 2017-08-29 <dave at tiredofit dot ca>

* Image Cleanup

## 2.4 2017-07-06 <dave at tiredofit dot ca>

* Added PHP_TIMEOUT

## 2.3 2017-07-03 <dave at tiredofit dot ca>

* Added PHP7-IMAP

## 2.2 2017-07-02 <dave at tiredofit dot ca>

* Build PHP7 Memcached Extension

## 2.1 2017-07-02 <dave at tiredofit dot ca>

* Sanity Checks in init scripts

## 2017-06-17 2.0 <dave at tiredofit dot ca>

* Rebase with nginx-php-fpm:7.0 with s6

## 2017-05-27 1.0 <dave at tiredofit dot ca>

* Production Stable
* Memcached Capable for Sessions
* Reset Admin Password if ENV Set upon Bootup


## 2017-05-27 0.9 <dave at tiredofit dot ca>

* Initial Release
* OSTicket 1.10
* Alpine:3.5
* PHP7
* Zabbix


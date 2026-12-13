# SimCity Websites

This repo has recreations of the official websites of Maxis' SimCity games. We rebuild each site from Internet Archive (Wayback Machine) captures. Each page shows its latest real capture from the time when the site was official. A PAGE HISTORY bar on each text page gives the older captures.

These sites are unofficial fan recreations. Electronic Arts and Maxis own SimCity. They do not host or endorse these sites.

## Sites

Each site is in its own folder in `sites/`. Each site has its own Cloudflare Pages project and its own host.

| Site | Folder | Host | Original host | Official dates |
| --- | --- | --- | --- | --- |
| SimCity 3000 | `sites/simcity3000/` | `simcity3000.pilzbros.com` | `simcity.com`, `simcity3000.com` | December 1998 to 2000 |
| SimCity 3000 Unlimited | `sites/simcity3000unlimited/` | `simcity3000unlimited.pilzbros.com` | `simcity.com`, `simcity3000unlimited.com`, `simcity.ea.com`, `simcity3000unlimited.ea.com` | August 2000 to 2004 |
| SimCity 3000 Unlimited SimExchange | `sites/simexchange/` | `simexchange.pilzbros.com` | `simcity.com`, `simcity3000unlimited.com`, `simcity.ea.com`, `simcity3000unlimited.ea.com` | August 2000 to 2004 (the OBE, MySimPage and the exchange to 2011) |
| SimCity 3000 Unlimited SimExchange search of 2001 | `sites/simexchange2001/` | `simexchange2001.pilzbros.com` | `simcity.com`, `simcity.ea.com`, `simcity3000unlimited.ea.com` | August 2000 to 2004 (captures of 2000 and 2001) |
| SimCity 4 and SimCity 4 Rush Hour | `sites/simcity4/` | `simcity4.pilzbros.com` | `simcity.ea.com` | May 2002 to June 2007 |
| SimCity Societies | `sites/simcitysocieties/` | `simcitysocieties.pilzbros.com` | `simcitysocieties.ea.com` | December 2007 to 2011 |
| SimCity hub, SimCity Classic and SimCity 2000 | `sites/hub/` | `simcity.pilzbros.com` | `maxis.com/games/simcity/`, `maxis.com/games/simcity2000/` | 1997 to 2000 |

The SimExchange of SimCity 3000 Unlimited (the player exchange of cities, buildings and scenarios, the Online Building Exchange and MySimPage) has more files than one Cloudflare Pages site can have. Thus it is on two sites. `simexchange2001.pilzbros.com` has the search results of 2001 (`/us/simexchange/results/`). `simexchange.pilzbros.com` has all other SimExchange pages and the player files (`/userdata/`). The links of each site go directly to the site that has the page or the file. An old address on the wrong site opens on the other site. The guide and the official downloads are on `simcity3000unlimited.pilzbros.com`.

The hub site at `simcity.pilzbros.com` links to all SimCity sites in this table. It also has the SimCity Classic, SimCity 2000 and SCURK pages of the Maxis website. In `/forums/`, it has the Maxis Forum of 1996 and the message indexes of the Maxis bulletin boards of 1998 to 2000. We wrote the hub page for this archive. It is not an original page.

## Repo layout

```
SimCityWebsite/
  README.md
  kit/                      pinned copy of WaybackSiteKit (do not edit)
  sites/
    <site>/
      site.toml             settings: host, official dates, rights holder, colours, SEO text
      hugo.toml             Hugo settings
      layouts/              the 404 page
      static/               the recovered images and files, at their original paths
      captures/             each distinct capture of each text page, unchanged
      versions.json         the version list of each page
      manifest.json         the original URL, capture time and SHA-256 of each recovered file in static/
      cdx/                  saved capture index (CDX) of the site
      known_missing.txt     links that the link check accepts as known gaps
      MISSING.md            content that we could not recover, and the reason
      media/                files larger than 25 MiB (not deployed)
```

The kit README in `kit/README.md` tells how each tool works.

## Build a site

You must have Python 3.11 or later and Hugo 0.131.0 or later.

1. Go to the root of this repo.
2. Do this command:

   ```bash
   bash kit/build.sh simcity3000
   ```

3. Find the output in `sites/simcity3000/public/`.

The build adds the archive notice, the PAGE HISTORY bar, the SEO tags and the sitemap. Then it does the link check, the SEO check, the file count check and the issue-reference check. When a check fails, the build stops.

> **WARNING:** Do not deploy the output of Hugo alone. That output does not have the archive notice or the PAGE HISTORY bar.

## Cloudflare Pages

Each site has one Pages project. Use these settings. Replace `<site>` with the folder name of the site.

| Setting | Value |
| --- | --- |
| Build command | `bash kit/build.sh <site>` |
| Build output directory | `sites/<site>/public` |
| Environment variables | `HUGO_VERSION=0.131.0`, `PYTHON_VERSION=3.11` |
| Build watch paths (include) | `sites/<site>/*`, `kit/*` |

The free plan allows 20,000 files for each site and 25 MiB for each file. The build fails when a site has more than 19,000 files.

## Kit

The `kit/` folder is a pinned copy of WaybackSiteKit. `kit/KIT_VERSION` gives its version. Do not change files in `kit/`. To get a new version, do this command:

```bash
bash kit/sync_kit.sh <version>
```

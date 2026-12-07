# SimCity Websites

This repo has recreations of the official websites of Maxis' SimCity games. We rebuild each site from Internet Archive (Wayback Machine) captures. Each page shows its latest real capture from the time when the site was official. A PAGE HISTORY bar on each text page gives the older captures.

These sites are unofficial fan recreations. Electronic Arts and Maxis own SimCity. They do not host or endorse these sites.

## Sites

Each site is in its own folder in `sites/`. Each site has its own Cloudflare Pages project and its own host.

| Site | Folder | Host | Original host | Official dates |
| --- | --- | --- | --- | --- |
| SimCity 3000 | `sites/simcity3000/` | `simcity3000.pilzbros.com` | `simcity.com`, `simcity3000.com` | December 1998 to 2000 |

We will add more SimCity sites to this table. The hub site at `simcity.pilzbros.com` will link to all of them.

## Repo layout

```
SimCityWebsite/
  README.md
  .commit-identity          the allowed commit author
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

## Update the capture data

The kit tools download from the Internet Archive into a raw store outside this repo. The raw store keeps each response unchanged. Then the tools copy the data that a site uses into the site folder.

1. Get the capture index:

   ```bash
   bash kit/wsk.sh cdx <site>
   ```

2. Download the text pages and the files:

   ```bash
   bash kit/wsk.sh download <site>
   bash kit/wsk.sh download <site> --mime any
   ```

3. Make the version list and the site files:

   ```bash
   bash kit/wsk.sh make_versions <site>
   bash kit/wsk.sh place <site>
   ```

4. Build the site. Then write the list of missing addresses, and build the site again:

   ```bash
   bash kit/build.sh <site>
   bash kit/wsk.sh gaps <site> --write
   bash kit/build.sh <site>
   ```

Set `WSK_RAW_STORE` to the raw store folder before steps 1 to 4.

## Kit

The `kit/` folder is a pinned copy of WaybackSiteKit. `kit/KIT_VERSION` gives its version. Do not change files in `kit/`. To get a new version, do this command:

```bash
bash kit/sync_kit.sh <version>
```

## Commit rules

The commit hook refuses a commit when the author or the committer is not the identity in `.commit-identity`. It also refuses a commit message that has a `Co-Authored-By` line or a task tracker issue name. Install the hook one time in each clone:

```bash
bash kit/install_hooks.sh
```

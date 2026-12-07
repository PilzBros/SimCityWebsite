# Missing content

This file lists the content of the original site that we could not recover, and the reason.

| Content | Reason |
| --- | --- |
| Images (85 files) | The Internet Archive did not capture them. See "Images that were not archived". |
| Other SimCity addresses in the capture index (31) | The Internet Archive has only redirect or error captures of them. |
| City pictures and city files on `ftp.maxis.com` (216 pictures) | The Internet Archive did not capture files from this FTP server. |

## Images that were not archived

The crawls from 1997 to 2000 kept the text of the pages, but they kept almost no images. Each of these images shows as a box with its alt text. The build makes the boxes (`[placeholders]` in `site.toml`). The page files do not change.

### Images on www.maxis.com

The Internet Archive did not capture these 85 images. The list shows each folder and the file names in it.

- `/games/scurk/`: `box.gif`, `screen.gif`, `screen1.gif`, `screen2.gif`, `screen3.gif`, `screen4.gif`, `screen5.gif`, `title.gif`
- `/games/simant/`: `screen.gif`
- `/games/simcity/`: `banner.jpg`, `box.gif`, `screen.gif`, `title.gif`
- `/games/simcity2000/`: `box.gif`, `icon_ka.gif`, `screen.gif`, `screen2.gif`, `screen3.gif`, `screen4.gif`, `title.gif`, `ufo.jpg`
- `/games/simcity2000/future_city/`: `2000.gif`
- `/games/simcity2000_network_/`: `box.gif`, `screen.gif`, `screen1.gif`, `screen2.gif`, `screen3.gif`, `screen4.gif`, `title.gif`
- `/games/simcity2000_scenario/`: `box.gif`, `title.gif`
- `/games/simcity2000_spec_edi/`: `box.gif`, `screen1.gif`, `screen2.gif`, `screen3.gif`, `title.gif`
- `/games/simcity_classic_delu/`: `box.gif`, `title.gif`
- `/games/simcity_classic_grap/`: `box.gif`, `screen.gif`, `title.gif`
- `/games/simclassics/`: `box.gif`, `screen.gif`, `title.gif`
- `/games/simclassics_2/`: `box.gif`, `screen.gif`, `title.gif`
- `/games/simclassics_3/`: `box.gif`, `screen.gif`, `title.gif`
- `/games/simclassics_3in1/`: `box.gif`, `screen.gif`, `title.gif`
- `/images/`: `2000.gif`, `cities.gif`, `esrb-ka.gif`, `icon-creations.gif`, `icon-demo.gif`, `icon-hints.gif`, `icon-patches.gif`, `icon-support.gif`, `icon-talk.gif`, `menu-games.gif`, `new_icon.gif`, `rateship.gif`, `rateship.gifALT=COOL!`, `title-games.gif`, `ufo2.gif`
- `/products/simcity/`: `box_shot.gif`, `product_title.gif`
- `/products/simcity2000_network_edition/`: `box_shot.gif`, `product_title.gif`, `title.gif`
- `/shared/`: `download.gif`, `jump.jpg`, `new_icon.gif`, `productsbp.jpg`, `rateship.gif`, `the_storebp.jpg`, `tips_and_hintsbp.jpg`
- `/tips_and_hints/`: `colorbar.gif`, `logo.gif`
- `/tips_and_hints/techsupport/`: `15070.gif`, `no.gif`, `yes.gif`

### City pictures on the FTP server

The SimCity and SimCity 2000 creations pages show a picture of each player city. These 216 pictures were on the FTP server `ftp.maxis.com`, in `/pub/maxis/simcity2000/creations-pc/caps/` and `/pub/maxis/simcity/creations-pc/`. The Internet Archive did not capture files from this FTP server. Also, browsers do not show images from FTP servers. Thus each picture shows as a box. The links to the city files go to the Wayback Machine, but it does not have these files.

## Addresses in the capture index that have no real page

The capture index has these SimCity addresses, but no capture of them is a real page. The pages of this site do not link to them. Some of these addresses are typing errors in links of the old pages.

### Only "forbidden" captures (status 403)

For each capture of these addresses, the server gave the status 403. Thus the Internet Archive did not get the page.

- `/games/simcity/flash@televar.com`
- `/games/simcity2000/box.gif%22align=middle`
- `/games/simcity2000/links.html`
- `/games/simcity2000/support/sc2k_dos_home.htm`
- `/games/simcity2000/support/sc2k_mac_home.htm`
- `/games/simcity2000/support/sc2k_os2_home.htm`
- `/games/simcity2000/support/sc2k_win95_home.htm`
- `/games/simcity2000/support/sc2k_win_home.htm`
- `/games/simcity4000`
- `/products/sim_classics`
- `/products/simcity`
- `/products/simcity2000/screen_shots/psx_screen_shots.html`
- `/products/simcity2000/simdiary.html`
- `/products/simcity2000_network_editon/demo.html`
- `/products/simcity2000_spec_edition/screen_shots/screen_shots.html`

### Only redirect or error captures

These addresses only send the browser to a different page (status 301 or 302) or give an error (status 403 or 404). From 2001, maxis.com sent the old addresses to new pages.

- `/games/simcity2000.html`
- `/games/simcity2000/patches.html`
- `/games/simcity2000/support.html`
- `/games/simcity2000/talk.html`
- `/products/scurk/system_requirements.html`
- `/products/simcity2000`
- `/products/simcity2000/goodies.html`
- `/products/simcity2000/goodies/cheats.html`
- `/products/scurk/index.html`
- `/products/sim_classics/`
- `/products/simcity/index.html`
- `/products/simcity2000/demos.html`
- `/products/simcity2000/goodies/goodies.html`
- `/products/simcity2000/index.html.`
- `/products/simcity2000/`
- `/products/simcity2000/index.html`

<!-- gaps:start -->
## Addresses that the pages link to, but that we do not have

The `gaps` tool of the kit makes this section from the link check and the capture index. Do not edit this section. To make it again after a build, do this command: `bash kit/wsk.sh gaps hub --write`.

| Reason | Pages | Images | Flash | Other files | Links |
| --- | ---: | ---: | ---: | ---: | ---: |
| The Internet Archive did not capture this address. | 5 | 11 | 0 | 32 | 63 |
| The Internet Archive has only redirect captures of this address. | 0 | 4 | 0 | 0 | 4 |
| The Internet Archive has only error captures (for example "not found") of this address. | 1 | 0 | 0 | 1 | 8 |
| The capture of the page does not have this anchor. | | | | | 2 |

### The Internet Archive did not capture this address.

- `/games/scurk/` (5): `screen1.gif`, `screen2.gif`, `screen3.gif`, `screen4.gif`, `screen5.gif`
- `/games/simcity2000/` (34): `BgBdBubba@aol.com`, `J71384@aol.com`, `ModemMan@Prodigy.net`, `Ocanto@ibm.net`, `TTurnquist@AOL.com`, `adrian_horodeckyj@magic.ca`, `arthur130@hotmail.com` (5 links), `barneyb@prefferred.com`, `barry.leigh@ukonline.co.uk`, `benedictmail@juno.com` (3 links), `catullus@bestweb.net` (3 links), `creations-ip.html` (2 links), `creations-qz.html` (2 links), `creations-sc2k-r_s.html`, `daniel@plugnet.plugnet.com.br`, `davidjstevens@juno.com` (3 links), `eric_shepperd@hotmail.com`, `lerichsen@geocities.com`, `mpetryni@pacificrim.net`, `mtet@directcon.net`, `mustaffam@juno.com`, `nickpeihl@juno.com`, `nshaf@intur.net`, `ocanto@ibm.net`, `paulson@sunrisenet.com` (3 links), `paws@rust.net`, `peekaboo@inx.net`, `platypus@frugal.com`, `presto@ftc-i.net`, `rgraessle@dot-net.net`, `simonl@iponline.com`, `stimmel@preferred.com`, `toasted@tiac.net` (2 links), `westleyc@hotmail.com`
- `/games/simcity2000_network_/` (3): `screen1.gif`, `screen2.gif`, `screen4.gif`
- `/games/simcity2000_spec_edi/` (3): `screen1.gif`, `screen2.gif`, `screen3.gif`
- `/tips_and_hints/techsupport/` (3): `sc2k4win.ini`, `scurk_dos_err_start_video_yes.htm`, `scurk_win95_other`

### The Internet Archive has only redirect captures of this address.

- `/games/simcity2000/` (3): `screen2.gif`, `screen3.gif`, `screen4.gif`
- `/games/simcity2000_network_/` (1): `screen3.gif`

### The Internet Archive has only error captures (for example "not found") of this address.

- `/games/simcity/` (1): `flash@televar.com` (6 links)
- `/games/simcity2000/` (1): `links.html` (2 links)

### The capture of the page does not have this anchor.

- `/games/simcity2000/index.html#top`
- `/history/games-simcity2000/19981202185649.html#top`

<!-- gaps:end -->

# Missing content

This file lists the content of the SimCity 3000 Unlimited website (`simcity.com`, `simcity3000unlimited.com`, `simcity.ea.com` and `simcity3000unlimited.ea.com`, August 2000 to 2004) that we could not recover, and the reason.

## Summary

- The site has 169 recovered pages with 568 page versions. The pages are the game guide (`/us/guide/`), the site map, the store page and the official downloads (`/us/simexchange/downloads/`).
- We recovered 52 download files (`.exe`, `.bin`, `.sct`, `.bmp`, `.doc` and `.zip`, 42 MiB) and 669 images.
- The pages link to 16 addresses that we do not have. The last section gives the reason for each address.
- 26 images were not archived. The pages show a box with the alt text of the image in their place. The list is below.

## Content that is not static

| Content | Reason |
| --- | --- |
| Chat rooms and message boards (`/us/guide/chat/bbs/`, `/chat/`, `/bbs/`) | These were server programs. The help pages are recovered, but the chat rooms and the message boards do not operate. |
| SimCity Classic Live (`/us/guide/classic/simcityx/`) | This was a Java applet with a game server. The pages are recovered, but the game does not operate. |
| Registration and login (`/us/register/`, `/registration/`, `/login/`) | These were server programs. A static copy cannot do their work. |
| Polls (`/us/guide/home/`) | The poll was a server program. The page is recovered, but the poll does not operate. |
| Advertisements (`ads.web.aol.com`) | The advertisements came from a different server. We did not recover them. |

## Downloads from `/downloads/getfile_pri.php`

The SimExchange pages sent the downloads of the players through `/downloads/getfile_pri.php?filename=...`. The Internet Archive has about 2,700 captures of this address for 175 file names (`.exe`, `.bld`, `.sjs`, `.snr`, `.dat` and others). Each capture is the page "Log In to the Site", not the file. Thus the Internet Archive does not have these files. The raw store keeps one capture of each address as proof. The site does not show these captures.

## Images that were not archived

The pages show a box with the alt text in place of each of these images. The spacer image `onepixel.gif` gets a transparent box.

- `/us/guide/chat/fansites/images/global/blue%20ribbon.gif`
- `/us/guide/chat/tour/images/global/02.jpg`
- `/us/guide/chat/tour/images/global/10.jpg`
- `/us/guide/classic/images/local/historyheader.gif`
- `/us/guide/classic/simcityx/help/step1.gif`
- `/us/guide/classic/simcityx/scgfx/classiclogo.gif`
- `/us/guide/home/images/local/pollheader.jpg`
- `/us/guide/tips/sc3khelp/images/global/sc3k_help.jpg`
- `/us/guide/tips/sc3khelp/images/local/sc3khelpheader.gif`
- `/us/guide/tips/sc3khelp/images/local/sc3k_help.jpg`
- `/us/guide/tips/sc3khelp/images/local/unlmtedhelpheader.gif`
- `/us/images/banners/banner1.gif`
- `/us/simexchange/downloads/images/chineseS_NA.gif`
- `/us/simexchange/downloads/images/chineseT_NA.gif`
- `/us/simexchange/downloads/images/polish_NA.gif`
- `/us/simexchange/downloads/images/thai_NA.gif`
- `/us/simexchange/downloads/landmarks/images/global/landpic_duomo.gif`
- `/us/simexchange/downloads/landmarks/images/global/landpic_palace.gif`
- `/us/simexchange/downloads/landmarks/images/local/landpic_landpack1.gif`
- `/us/simexchange/downloads/landmarks/images/local/landpic_landpack2.gif`
- `/us/simexchange/downloads/landmarks/images/local/landpic_landpack3.gif`
- `/us/simexchange/downloads/landmarks/images/local/landpic_step2.gif`
- `/us/simexchange/downloads/unlimited_landmarks/images/global/haeudae.gif`
- `/us/simexchange/downloads/unlimited_landmarks/images/global/landpic_moma.gif`
- `/us/simexchange/downloads/unlimited_landmarks/images/local/landpic_landpack1.gif`
- `/us/simexchange/home/images/local/exchspotheader.gif`

## Content that is not in this site

- In 2000 and 2001, the shared EA server sent The Sims pages for `/us/about/`, `/us/support/`, `/us/news/`, `/us/events/`, `/us/getcool/`, `/us/home/` and `/us/chat/` on each SimCity host. These pages are the same as the pages on `thesims.com`. They are in the site of The Sims, not in this site.
- The SimExchange (except the official downloads), the Online Building Exchange, Teleport and MySimPage are not in this site.
- From 2003, `simcity.ea.com` was the SimCity 4 site. That site is a different site in this repo.

<!-- gaps:start -->
## Addresses that the pages link to, but that we do not have

The `gaps` tool of the kit makes this section from the link check and the capture index. Do not edit this section. To make it again after a build, do this command: `bash kit/wsk.sh gaps simcity3000unlimited --write`.

| Reason | Pages | Images | Flash | Other files | Links |
| --- | ---: | ---: | ---: | ---: | ---: |
| The Internet Archive did not capture this address. | 2 | 0 | 0 | 1 | 9 |
| The Internet Archive has only redirect captures of this address. | 0 | 0 | 0 | 2 | 4 |
| The Internet Archive has only error captures (for example "not found") of this address. | 6 | 0 | 0 | 1 | 35 |
| The Internet Archive has only redirect captures and error captures of this address. | 1 | 0 | 0 | 3 | 26 |

### The Internet Archive did not capture this address.

- `/simcity4/` (1): `index.html`
- `/us/guide/chat/index.phtml>Back</center> </td></tr></table...` (1): `table><!-- end master table --><SCRIPT language=` (2 links)
- `/us/simexchange/downloads/landmarks/files/` (1): `LandmarkPack3_Mac_Installer.bin` (6 links)

### The Internet Archive has only redirect captures of this address.

- `/us/guide/about/videos/` (2): `simsville.zip` (3 links), `unlimited_intro.avi`

### The Internet Archive has only error captures (for example "not found") of this address.

- `/us/guide/calendar/chat/` (1): `index.html` (3 links)
- `/us/guide/calendar/chat/transcripts/` (1): `index.html` (5 links)
- `/us/guide/classic/instructions/` (1): `lowdown.phtml` (4 links)
- `/us/guide/tips/sc3khelp/` (2): `fix.phtml` (4 links), `fix2.phtml` (4 links)
- `/us/simexchange/downloads/landmarks/files/` (1): `Atlantis_Condo_Mac_Installer.bin` (3 links)
- `/us/simexchange/downloads/sc3k_bat/` (1): `bat_english.html` (12 links)

### The Internet Archive has only redirect captures and error captures of this address.

- `/us/guide/about/videos/` (2): `thesims.mov`, `thesims.zip` (6 links)
- `/us/guide/chat/bbs/` (1): `messages.html` (14 links)
- `/us/simexchange/downloads/bat_plus_template/` (1): `template.zip` (5 links)

<!-- gaps:end -->

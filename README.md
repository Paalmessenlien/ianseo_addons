# ianseo_addons

Add-ons for [Ianseo](https://www.ianseo.net) that install without changing any
original Ianseo file and that survive Ianseo's own updates.

| Add-on | What it is | Status |
|---|---|---|
| [KOA](addons/KOA/README.md) | Rule set for the Kings of Archery Series (JVD Open): 3 x 30 or 2 x 30 arrows with the Kings of Archery scoring | First version, qualification only |

## Install on an Ianseo server

You need shell access to the server and the path of the Ianseo installation
(the folder that holds `Common/`, `Modules/`, `Tournament/` ...).

```sh
git clone https://github.com/Paalmessenlien/ianseo_addons.git
cd ianseo_addons
sudo ./install.sh /var/www/html/ianseo        # every add-on
sudo ./install.sh /var/www/html/ianseo KOA    # or just one
```

Then open any Ianseo page once. The add-on adds what it needs to the database
on that first page view.

Run the script as root (or as the user that owns the Ianseo files). As root it
gives the new files the same owner as Ianseo's `Modules/` folder, so the web
server can read them and the Ianseo updater can replace them.

### Ianseo in Docker

Run the script against the folder that is mounted into the container, or copy
the repository into the container and run it there:

```sh
docker cp ianseo_addons <container>:/tmp/ianseo_addons
docker exec <container> bash /tmp/ianseo_addons/install.sh /opt/ianseo
```

If the Ianseo files are baked into the image and not mounted, the add-on is
lost when the container is recreated. Add the install step to the image build.

### Without the script

Copy `addons/<NAME>/` to `<ianseo>/Modules/Custom/<NAME>/` and open an Ianseo
page. If the web server may write to `<ianseo>/Modules/Sets/`, the add-on
installs the rest itself. If it may not, also copy
`addons/<NAME>/set/*.php` to `<ianseo>/Modules/Sets/<NAME>/`.

### Update an add-on

```sh
cd ianseo_addons && git pull && sudo ./install.sh /var/www/html/ianseo
```

Competitions that already exist keep the set-up they were created with.

### Remove

```sh
sudo ./install.sh --remove /var/www/html/ianseo KOA
```

This removes the files. Target faces the add-on added and competitions created
with it stay in the database.

## After an Ianseo update

Nothing to do. Ianseo's updater deletes every file that is not part of Ianseo,
except the content of `Modules/Custom/`. Each add-on keeps its master copy
there and restores its working files on the next page view. See
[docs/how-it-works.md](docs/how-it-works.md).

This needs the web server to have write access to `Modules/Sets/`. A server
that updates Ianseo from its own update page has that. If yours does not, run
`install.sh` again after each Ianseo update.

## What has been tested

Tested on Ianseo 2026-03-01 (rev 348) with database version 2026-10-26, in a
local Docker installation. See each add-on's README for what was checked and
what was not. A real Ianseo update has not been run against an installed
add-on; the deletion it does was imitated by hand.

## Not affiliated

These add-ons are not made or endorsed by the Ianseo team or by the Kings of
Archery Series. "Ianseo" is the name of the software they extend.

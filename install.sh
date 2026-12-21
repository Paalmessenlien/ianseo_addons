#!/usr/bin/env bash
# Installs (or removes) an add-on from this repository in an Ianseo installation.
#
#   ./install.sh /path/to/ianseo            install every add-on
#   ./install.sh /path/to/ianseo KOA        install one add-on
#   ./install.sh --remove /path/to/ianseo KOA
#
# Only two places are touched, and no original Ianseo file is changed:
#   <ianseo>/Modules/Custom/<ADDON>/   master copy; the Ianseo updater leaves it alone
#   <ianseo>/Modules/Sets/<ADDON>/     working copy of a rule set; the updater deletes
#                                      it, the add-on's menu.php puts it back
set -euo pipefail

die() { echo "error: $*" >&2; exit 1; }
here="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"

remove=0
if [ "${1:-}" = "--remove" ]; then remove=1; shift; fi
ianseo="${1:-}"; [ -n "$ianseo" ] || die "usage: $0 [--remove] /path/to/ianseo [ADDON...]"
shift
ianseo="${ianseo%/}"

[ -f "$ianseo/Common/config.inc.php" ] || [ -f "$ianseo/config.php" ] || die "$ianseo does not look like an Ianseo installation"
[ -d "$ianseo/Modules/Custom" ] || die "$ianseo/Modules/Custom not found"
[ -d "$ianseo/Modules/Sets" ] || die "$ianseo/Modules/Sets not found"

if [ "$#" -gt 0 ]; then addons=("$@"); else
  addons=(); for d in "$here"/addons/*/; do addons+=("$(basename "$d")"); done
fi

# files get the same owner as Ianseo's own Modules folder, so the web server
# (and the Ianseo updater) can read and replace them
owner="$(stat -c '%u:%g' "$ianseo/Modules")"

for name in "${addons[@]}"; do
  case "$name" in *[!A-Za-z0-9_-]*|"") die "bad add-on name: $name";; esac
  src="$here/addons/$name"
  custom="$ianseo/Modules/Custom/$name"
  sets="$ianseo/Modules/Sets/$name"

  if [ "$remove" = 1 ]; then
    [ -d "$custom" ] || die "$name is not installed in $ianseo"
    # only an add-on this script installed is removed (it carries a marker file)
    [ -f "$custom/.ianseo-addon" ] || die "$custom was not installed by this script — remove it by hand"
    for target in "$custom" "$sets"; do
      if [ -d "$target" ]; then
        rm -r "$target"
        echo "removed $target"
      fi
    done
    echo "note: target faces and competitions made with $name stay in the database"
    continue
  fi

  [ -d "$src" ] || die "no such add-on: $name (see addons/)"
  mkdir -p "$custom"
  cp -R "$src"/. "$custom"/
  echo "$name" > "$custom/.ianseo-addon"
  echo "installed $custom"

  if [ -d "$src/set" ]; then
    mkdir -p "$sets"
    cp "$src"/set/*.php "$sets"/
    echo "installed $sets"
  fi

  if [ "$(id -u)" = 0 ]; then
    chown -R "$owner" "$custom"
    [ -d "$sets" ] && chown -R "$owner" "$sets"
  fi
done

if [ "$remove" = 0 ]; then
  if [ "$(id -u)" != 0 ] && [ "$(stat -c '%u' "$ianseo/Modules")" != "$(id -u)" ]; then
    echo "note: not run as root, so the files are owned by $(id -un). Make sure the web server can read them."
  fi
  echo "done. Open any Ianseo page once; the add-on then adds what it needs to the database."
fi

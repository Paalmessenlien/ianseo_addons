# How the add-ons survive Ianseo updates

## The problem

Ianseo reads rule sets from one place only: `Modules/Sets/<CODE>/`. It finds
them by itself (`Tournament/index.php` loads every `Modules/Sets/*/sets.php`),
so no Ianseo file has to be edited to register a new set.

But Ianseo's updater removes every file that is not part of the Ianseo
distribution. The exceptions are in `Update/FileList.php`: images, the local
configuration, and the content of `Modules/Custom/`. A rule set placed
straight into `Modules/Sets/` is deleted by the next update.

`Modules/Custom/` is safe, but Ianseo does not look for rule sets there.

## The solution

Each add-on lives in `Modules/Custom/<NAME>/`:

```
Modules/Custom/KOA/
  menu.php        loaded by Ianseo whenever it builds the menu
  set/            master copy of the rule set
Modules/Sets/KOA/ working copy, the one Ianseo actually reads
```

Ianseo includes every `Modules/Custom/*/menu.php` when it builds its menu
(`Common/Menu.php`). The add-on's `menu.php` adds no menu items. It compares
the master copy with the working copy and copies over whatever is missing or
different. After an update has deleted `Modules/Sets/KOA/`, the first page
view puts it back.

The same file checks that the add-on's rows in the database are there, with
one small query, and adds them if not. That covers a new or restored database.

## What a rule set consists of

| File | Purpose |
|---|---|
| `sets.php` | Adds the set to `$SetType`: its name and the competition types it offers |
| `Setup_<type>_<CODE>.php` | Run when a competition of that type is created or reset |
| `lib.php` | Helper functions of the set |
| `Rank/` (optional) | Own ranking classes; Ianseo looks here before its defaults |

Things worth knowing when writing one:

- The competition type must be one that exists in Ianseo's `TourTypes` table.
  The set gives it its own label and decides the number of rounds, ends and
  arrows itself.
- `ToTypeName` is 25 characters at most, and the rule code (`ToLocRule`) 16.
- Texts can be written directly in the set. Only names that Ianseo looks up in
  its language files (such as target type names) cannot be supplied this way.
- Scoring values are fixed per letter in Ianseo (`Common/Lib/ArrTargets.inc.php`):
  `K` is "X" worth 10, `L` is 10, `J` is 9 and so on. A target face is a row in
  `Targets` that says which letters exist and how large their rings are. A new
  scoring scheme is therefore a new row, not new code.
- `Targets.TarId` is a tinyint. Use ids well above Ianseo's own (33 at the time
  of writing) and below 256.
- A set's code is stored on the competition. Things Ianseo does specially for
  one country's code do not apply to a set with another code.

## Limits of the approach

- The web server needs write access to `Modules/Sets/` for the files to come
  back by themselves. Without it, run `install.sh` again after an Ianseo update.
- If a new Ianseo version changes the helper functions a set calls
  (`CreateDivision`, `CreateClass`, `CreateTargetFace` ... in
  `Modules/Sets/lib.php`), the set has to be adjusted by hand.
- Rows the add-on puts in the database are not removed by `install.sh --remove`.

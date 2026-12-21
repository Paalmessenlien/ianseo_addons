# KOA – Kings of Archery Series (JVD Open)

A rule set for Ianseo that sets up a competition after the
[Kings of Archery rules](https://kingsofarcheryseries.com/rules/) (rulebook
v1.6). This first version covers the **qualification**: three rounds of 30
arrows with the Kings of Archery scoring, or two rounds for a shorter
competition.

## What you get

When you create a competition and choose the rule set **Kings of Archery
Series (JVD Open)** and one of its two types, **Kings of Archery - 3 x 30
arrows** or **Kings of Archery - 2 x 30 arrows**:

| | |
|---|---|
| Divisions | `R` Recurve, `C` Compound, `B` Barebow |
| Classes | `M` Men, `W` Women, `SM` Senior Men (50+), `SW` Senior Women (50+) |
| Rounds | 3 or 2 rounds ("distances") of 10 ends x 3 arrows, 300 points each: 900 in all for 3 x 30, 600 for 2 x 30 |
| Tens and X | Tens = X + 10, X counted separately |

### Target faces and scoring

| Face | Given to | Values on the scorecard | Rule |
|---|---|---|---|
| KOA Compound 3-spot | Compound (default) | X 10 9 8 7 6 M | Inner ten is X and scores 10; the ten ring scores 10 |
| KOA Recurve/Barebow 3-spot | Recurve and Barebow (default) | X 10 8 7 6 M | The whole yellow scores 10; the ten ring is X. There is no 9 |
| KOA Barebow 40 cm full face | Barebow (optional, choose it per archer) | X 10 8 7 6 5 4 3 2 1 M | As above, on the full face |

The faces are three own rows in Ianseo's `Targets` table with the ids 240, 241
and 242. High ids are used so they do not collide with faces Ianseo adds later.

## Not covered yet

- **Final shoot-off** (top 8, or everyone with 900): six ends with stricter
  scoring, and the "ExtraMiddle" face for compound ties. Not a normal Ianseo
  match bracket.
- **Joker round** for the top 50 outside the final.
- **New target assignment** for round 3, by ranking after 60 arrows.
- **Merging classes** with fewer than 32 archers. That is the organiser's call.
- Team events. The rules have none.

## Assumptions to confirm with the organiser

- The distance is set to **18 m**. The rulebook does not state it.
- On the optional barebow full face the whole yellow is taken to score 10, as
  on the 3-spot.
- An archer of 50 or more may be entered in the adult class.

## Known limits

- In Ianseo's lists of target types, the three faces show as
  `[[TrgKoaCompound]...]` and so on. Their names would have to go into Ianseo's
  own language files, which this add-on does not touch. The face choices per
  archer have proper names ("KOA Compound 3-spot" ...).
- Ianseo type 38 is reused for the 3 x 30 round. On a server with this add-on,
  the type shows under the KOA rule set only; no other rule set in the public
  Ianseo uses it.
- The 2 x 30 round uses Ianseo type 6 (Indoor 18), which other rule sets use
  too. Each rule set has its own setup for the type, so they do not affect
  each other. The 2 x 30 round is not in the rulebook; it is the same rules
  with the third round left out.
- A backup of a KOA competition can be read into an Ianseo without this
  add-on, but the three faces are then missing there. Install the add-on first.

## What was tested

On a local Ianseo 2026-03-01 (rev 348):

- The rule set appears in the new-competition form and creates the divisions,
  classes, rounds and faces listed above.
- Archers get the right default face from their division.
- Arrows entered through Ianseo's scorecard page: compound X, 10, 9 gives 29
  with 2 tens and 1 X; recurve X, 10, 8 gives 28 and a 9 is refused; barebow
  full face X, 10, 5, 1 gives 26 and a 9 is refused.
- A 2 x 30 competition gets two rounds and the same divisions, classes and
  faces. Arrows on round 2 are counted with the same values, and an arrow on
  a third round is refused.
- With `Modules/Sets/KOA/` and the faces deleted, the self-repair put both back.
  The file part was run from the command line, because the local web server
  may not write to `Modules/Sets/`; the database part was also seen working on
  an ordinary page view.

Not tested: the ISK scoring app, printed scorecards and result lists, export
to ianseo.net, and a real Ianseo update.

## Files

| File | Purpose |
|---|---|
| `menu.php` | Loaded by Ianseo on every page. Restores `Modules/Sets/KOA/` and the faces when they are missing or older than the master copy |
| `set/sets.php` | Registers the rule set and its two competition types |
| `set/Setup_38_KOA.php` | Runs when a 3 x 30 competition is created: divisions, classes, rounds, faces |
| `set/Setup_6_KOA.php` | The same for a 2 x 30 competition |
| `set/lib.php` | The face definitions and the division and class lists |

To change the rule set, edit the files in `set/`. On a server, edit
`Modules/Custom/KOA/set/`; the copy in `Modules/Sets/KOA/` is overwritten from
there.

---
name: Bluffinch
description: Shape Workshop. A bluffing-trivia party game set as a Bauhaus foundation exercise, with primaries given jobs on a white worktable.
colors:
  paper: "#f3f3ef"
  sheet: "#fdfdfb"
  rule: "#dcdcd5"
  grey: "#e3e3dd"
  graphite: "#55554f"
  ink: "#141414"
  red: "#d7141f"
  red-deep: "#b30f19"
  blue: "#0050b4"
  yellow: "#ffc600"
typography:
  display:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "3.75rem"
    fontWeight: 600
    lineHeight: 0.86
    letterSpacing: "-0.035em"
  display-wide:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "6rem"
    fontWeight: 600
    lineHeight: 0.86
    letterSpacing: "-0.035em"
  headline:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "3rem"
    fontWeight: 600
    lineHeight: 0.9
    letterSpacing: "-0.035em"
  title:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 600
    lineHeight: 1
    letterSpacing: "-0.035em"
  title-small:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 600
    lineHeight: 1
    letterSpacing: "-0.035em"
  prompt:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.875rem"
    fontWeight: 500
    lineHeight: 1.1
  body:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.4
  choice:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 500
    lineHeight: 1.25
  label:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 600
    lineHeight: 1.375
  numeral:
    fontFamily: "League Spartan, ui-sans-serif, system-ui, sans-serif"
    fontSize: "3rem"
    fontWeight: 600
    lineHeight: 1
    fontFeature: "tnum"
rounded:
  none: "0"
  glyph: "9999px"
spacing:
  grid: "32px"
  gutter: "24px"
  gutter-lg: "40px"
  sheet-gutter-lg: "48px"
  stack-tight: "6px"
  stack: "8px"
  section: "28px"
components:
  button-primary:
    backgroundColor: "{colors.red}"
    textColor: "{colors.sheet}"
    typography: "{typography.choice}"
    rounded: "{rounded.none}"
    padding: "0 16px"
    height: "56px"
  button-primary-hover:
    backgroundColor: "{colors.red-deep}"
    textColor: "{colors.sheet}"
  button-secondary:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.blue}"
    typography: "{typography.choice}"
    rounded: "{rounded.none}"
    padding: "0 16px"
    height: "56px"
  button-secondary-hover:
    backgroundColor: "{colors.blue}"
    textColor: "{colors.sheet}"
  button-disabled:
    backgroundColor: "{colors.grey}"
    textColor: "{colors.graphite}"
  field:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.ink}"
    typography: "{typography.choice}"
    rounded: "{rounded.none}"
    padding: "0 12px"
    height: "56px"
  option:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.ink}"
    typography: "{typography.choice}"
    rounded: "{rounded.none}"
    padding: "8px 16px"
    height: "56px"
  chip:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
  chip-selected:
    backgroundColor: "{colors.red}"
    textColor: "{colors.sheet}"
  alert:
    backgroundColor: "{colors.yellow}"
    textColor: "{colors.ink}"
    typography: "{typography.label}"
    rounded: "{rounded.none}"
    padding: "10px 12px"
  answer-truth:
    backgroundColor: "{colors.red}"
    textColor: "{colors.sheet}"
    padding: "12px 16px"
  player-tile:
    backgroundColor: "{colors.blue}"
    rounded: "{rounded.none}"
    size: "48px"
---

# Design System: Bluffinch

## Overview

**Creative North Star: "The Shape Workshop"**

Every round is one composition exercise from a Bauhaus foundation course: a truth, some lies, the players, laid out on a white worktable with a faint grid. Three primaries each have exactly one job. The red circle marks what is chosen, active or true. The blue square holds structure and the players. The yellow triangle warns. Ink draws the lines that connect them. Nothing is decorated; every shape on screen is saying something about the game state.

The surface is light, flat and square-cornered. Depth comes from two planes only: the gridded worktable (paper) where compositions sit, and the plain white sheet where the player reads and acts, separated by a 2px ink rule. One geometric sans, League Spartan, carries everything, with lowercase semibold headlines set tight. The players' birds are the only drawn figures; they keep their hand-drawn character, recoloured to the primaries, and stand on blue tiles.

This world refuses the candy quiz show: no glossy buttons, no podium, no patterned background behind the play area. It also refuses dark mode: the worktable is white by definition.

**Key Characteristics:**
- Primaries rationed by role: red circle = chosen/true, blue square = structure/players, yellow triangle = warning.
- Square corners everywhere; the circle exists only as a glyph or a shape, never as a rounded container.
- Two planes: gridded paper worktable above or beside, white sheet below or right, split by a 2px ink rule.
- One family, lowercase semibold headlines at -0.035em.
- Flat. No shadows, no gradients except the 1px grid lines.
- Motion is straight-line and rare: the reveal stage rise and the home composition settling, both behind `prefers-reduced-motion: no-preference`.

## Colors

Three saturated primaries on warm-neutral whites, each colour bound to one shape and one meaning; ink does every remaining job.

### Primary
- **Signal Red** (#d7141f): the circle. Primary button fill, the dot inside a picked option, the circle behind a picked chip, the current round marker, the truth row in the reveal list, the truth circle on the stage, the first-place rank circle, the underline that marks the blank in a prompt. Sheet text on it measures 5.1:1 (5.2:1 on pure white).
- **Deep Red** (#b30f19): hover state of the primary button only (6.9:1 with sheet text).

### Secondary
- **Workshop Blue** (#0050b4): the square. Secondary button outline, text and hover fill; every player tile behind a bird; the square glyph on fake answers; the focus ring (3px, offset 3px); the hover border on options and chips. Measures 7.4:1 on sheet, 6.7:1 on paper.

### Tertiary
- **Warning Yellow** (#ffc600): the triangle. Alert bands, the triangle behind the timer in its last ten seconds. Carries ink text only (11.7:1); never text on paper or sheet, never yellow text.

### Neutral
- **Worktable Paper** (#f3f3ef): page background and the canvas half of every screen; also theme-color and manifest background.
- **Sheet White** (#fdfdfb): the reading/acting plane; button, field and option fills; text on red and blue.
- **Grid Rule** (#dcdcd5): the 1px lines of the worktable grid, nothing else.
- **Disabled Grey** (#e3e3dd): fill and border of disabled buttons and options.
- **Graphite** (#55554f): secondary text (bird names, round settings, point deltas), placeholders, disabled text (7.4:1 on sheet, 5.8:1 on grey).
- **Ink** (#141414): body text, all 2px borders and rules, lines on the stage, finished-round markers, the alert glyph, pressed language/sound toggles.

### Named Rules
**The One Job Rule.** Each primary keeps its shape and its meaning. Red is never a container for structure, blue never marks the answer, yellow never decorates. If a new element needs a primary, decide which of the three meanings it carries; if none, it is ink.

**The Yellow Band Rule.** Yellow appears only as a filled shape or band with ink on it. An alert is a yellow band with an ink triangle and ink text. Yellow never carries text against paper or sheet, and nothing is ever written in yellow.

**The Triad Exception.** Outside the alert role, the triangle appears only alongside the circle and square as the full three-shape set: the brand mark in the header, the favicon, the home composition, the four-letter room code, the how-to-play legend.

## Typography

**Display Font:** League Spartan (with ui-sans-serif, system-ui)
**Body Font:** League Spartan
Loaded from Bunny at weights 400, 500, 600 and 700, subsets latin and latin-ext.

**Character:** A geometric sans with drafting-table proportions. It was chosen because it covers Azerbaijani ə and Ə, which Jost does not; any replacement must pass the same check (ə, ğ, ı, İ, ö, ş, ü, ç).

### Hierarchy
- **Display** (600, 3.75rem, 0.86; 6rem on large screens): the home headline only, max 11ch, balanced.
- **Headline** (600, 3rem, 0.9; 6rem on large screens): plate titles at the top of each page, with an optional role shape beside them.
- **Title** (600, 2.25rem, 1): the heading on the sheet ("Which one is true?", seats taken).
- **Title small** (600, 1.875rem, 1): section headings on the sheet (Scores, How to play, Catch a liar).
- **Prompt** (500, 1.875rem, 1.1; 3rem on large screens): the question text, max 24ch, balanced, blank drawn as a red rule.
- **Body** (400, 1.125rem, 1.4): default text.
- **Choice** (500, 1.25rem, ~1.25): options, fields, button labels (buttons use 600 at 1.125rem).
- **Label** (600, 1rem): form legends, alert text.
- **Numeral** (600, 3rem, tabular figures): the countdown timer; scores use 600 tabular at 1.5rem.

### Named Rules
**The Lowercase Headline Rule.** Every headline is League Spartan semibold, lowercase, tracking -0.035em, set through the `title` treatment. Player nicknames inside a headline keep their own case.

**The One Family Rule.** One typeface for everything. Hierarchy comes from size, weight (400/500/600) and case, never from a second family.

## Layout

Every screen is two plates. On phones they stack: the worktable plate (header, title or composition) on top, the sheet below with a 2px ink rule between. From 64rem they sit side by side at 7fr to 5fr, the worktable sticky at full viewport height and the sheet bordered left in ink, its content vertically centred. During a round the worktable is pinned on phones (sticky, up to half the viewport) so the question stays visible while the answers scroll beneath it.

The worktable grid is 32px. Horizontal gutters are 24px or the safe-area inset, whichever is larger; 40px on the worktable and 48px on the sheet at large widths. Sheet content is capped at 28rem. Stacks of choices use 6 to 8px gaps; sections are separated by about 28 to 32px. A short-viewport variant (under 700px tall, below 64rem wide) tightens headline sizes, control heights to 48px and section spacing.

The main action stays in thumb reach: on long lists it lives in a sticky action bar at the bottom of the sheet, topped by a 2px ink rule.

## Elevation & Depth

Flat. There are no shadows anywhere. Depth is the two planes (gridded paper and plain sheet) and 2px ink rules between them. State is shown by fill and border swaps and by shapes appearing, never by lift.

### Named Rules
**The Flat Sheet Rule.** No box-shadow, no gradient fills, no blur. If something needs to stand out, give it a primary by role or an ink border.

## Shapes

All corners are square: buttons, fields, options, chips, tiles, alerts, the action bar, and the room code squares. The only round forms are the circle itself, used as a glyph or a figure: the primary button's dot, the option's ring and dot, the circle behind a picked chip, the current-round marker, the first-place rank, the truth glyph and the truth figure on the stage. The triangle is drawn with a clip path and the details marker is a small ink triangle pointing right that turns down when open.

Borders are 2px ink by default, blue on hover, red when chosen or invalid. Lines on the stage and the home composition are 2px ink strokes, straight.

### Named Rules
**The Square Container Rule.** A container is never rounded. A circle is a thing on the page, not the shape of a box.

**The Shape Per Action Rule.** Every button carries its shape at the trailing edge: a 14px square for ordinary actions, a 14px circle for the one action that moves the game on.

## Components

### Buttons
Sturdy, flat and square, with the shape glyph as the only ornament.
- **Shape:** square corners, 2px border, 56px tall (48px on short screens), 16px side padding, label left and glyph right.
- **Primary:** red fill, sheet text, trailing white circle. Hover deepens to Deep Red and the circle slides 4px right. One per screen, for the move that advances the game.
- **Secondary:** sheet fill, 2px blue border, blue text and trailing blue square. Hover fills blue with sheet text.
- **Pressed:** moves down 1px (motion-safe only).
- **Loading:** keeps its look while Livewire runs a request; the glyph shuttles 8px back and forth (dimmed to half opacity under reduced motion).
- **Disabled:** grey fill and border, graphite text, not-allowed cursor.
- **Quiet:** underlined text link (2px decoration, 4px offset), 44px tall, blue on hover; used for secondary exits and the report/remove disclosures.

### Chips
- **Style:** square tiles with a 2px ink border and a 1.5rem semibold numeral, in a five-column grid (round count).
- **State:** hover turns the border blue; chosen grows a red circle behind the numeral (inset 10%) and turns the numeral sheet white.

### Options
- **Style:** full-width rows, 2px ink border, sheet fill, 1.25rem medium text, a 20px ink ring at the start.
- **State:** hover border blue; chosen border red and the ring fills red; disabled is grey with graphite text. The player's own answer is disabled and labelled "yours".

### Inputs / Fields
- **Style:** 56px, 2px ink border, sheet fill, square corners, 1.25rem medium text, graphite placeholder. Selects use the same treatment.
- **Focus:** border turns blue, plus the global 3px blue focus ring.
- **Error:** border turns red and a yellow alert band follows the field.

### Alerts
A yellow band with an ink triangle glyph and semibold ink text, 10px by 12px padding, sized to its content. Used for field errors, the last-round notice and failed actions. Nothing else is yellow on the sheet.

### Navigation
The header carries the brand mark (circle, square and triangle at 14px, then the lowercase name) and square 44px toggles for language and sound. Toggles have a transparent or ink border; pressed is an ink fill with sheet text.

### Player Tiles
Each bird drawing is shown on a blue square: 48px in the seat list, 40px in score and waiting rows, larger on the stage and the finished screen. Birds use only red, yellow, ink and paper, so they read on the blue. A player who is not ready yet is shown on sheet with a 2px ink outline and in greyscale, at full opacity; when ready the tile turns blue and the colour returns.

### Round Track and Timer
Rounds are a row of small squares: finished in solid ink, current as a larger red circle, upcoming as ink outlines. The timer is a large tabular numeral; in its last ten seconds a yellow triangle grows behind it.

### Reveal List and Stage
The reveal list shows answers one step at a time. The truth is a red row with a white circle glyph; fakes are ink-outlined rows with a blue square glyph. On the worktable, the stage shows one plate per step: the liar's blue tile rises from below the line, the birds it fooled follow, then short ink lines point them out. The truth step raises the red circle.

## Do's and Don'ts

### Do:
- **Do** pick the primary by meaning: red circle for chosen, active or true; blue square for structure and players; yellow triangle for warnings.
- **Do** keep every corner square (0) and draw circles only as glyphs and figures.
- **Do** set headlines lowercase in League Spartan 600 at -0.035em, and check any new copy in Azerbaijani (ə, Ə, İ, ı).
- **Do** put ink text on yellow and sheet text on red and blue; keep red on sheet at 5:1 or better.
- **Do** put birds on blue tiles, and show players who are not ready as greyscale ink outlines at full opacity.
- **Do** put all motion behind `prefers-reduced-motion: no-preference`, using the straight ease (cubic-bezier(0.22, 1, 0.36, 1)) and straight-line paths.
- **Do** keep the primary action in a sticky action bar when a list can outgrow the screen.

### Don't:
- **Don't** add a dark theme; the worktable is white.
- **Don't** round containers, or use the circle as a pill or card shape.
- **Don't** write text in yellow or put yellow behind anything except a warning or the full three-shape set.
- **Don't** fade players to show they are not ready; opacity is not a state.
- **Don't** add shadows, gradients, gloss or candy-coloured buttons.
- **Don't** build a podium for winners; winners stand on the line with the red circle behind them.
- **Don't** put a diamond or other pattern behind the play area; the only background texture is the 32px rule grid.
- **Don't** add a second typeface, or a face without Azerbaijani coverage.
- **Don't** add new motion moments beyond the reveal stage and the settle (home composition, winner circle).

---
name: Bluffinch
description: Hatch. A bluffing-trivia party game played with glossy vinyl toys on a sunny yellow shelf, where every answer is an egg.
colors:
  vinyl-red: "#dd2d42"
  vinyl-red-edge: "#963a20"
  berry: "#c50f38"
  signal: "#e01b46"
  vinyl-teal: "#147481"
  vinyl-teal-edge: "#42472a"
  honey: "#ffdd3c"
  gain: "#964200"
  sky: "#ffe66b"
  sun: "#ffd42e"
  hill: "#ffb81c"
  sheet: "#fee162"
  vinyl-cream: "#f1e7dd"
  vinyl-cream-edge: "#a4824b"
  field-pink: "#efcec9"
  clock-track: "#f4b8ad"
  sheet-edge: "#aa7f35"
  white: "#ffffff"
  ink: "#43122a"
  focus: "#0a5cd6"
typography:
  display:
    fontFamily: "Cherry Bomb One, ui-rounded, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 400
    lineHeight: 1.05
  headline:
    fontFamily: "Cherry Bomb One, ui-rounded, system-ui, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 400
    lineHeight: 1.25
  button:
    fontFamily: "Cherry Bomb One, ui-rounded, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 400
    lineHeight: 1.25
  button-primary:
    fontFamily: "Cherry Bomb One, ui-rounded, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 400
    lineHeight: 1.25
  points:
    fontFamily: "Cherry Bomb One, ui-rounded, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 400
    lineHeight: 1
  prompt:
    fontFamily: "M PLUS Rounded 1c, ui-rounded, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.375
  body:
    fontFamily: "M PLUS Rounded 1c, ui-rounded, system-ui, sans-serif"
    fontSize: "1.0625rem"
    fontWeight: 700
    lineHeight: 1.5
  choice:
    fontFamily: "M PLUS Rounded 1c, ui-rounded, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 800
    lineHeight: 1.25
  label:
    fontFamily: "M PLUS Rounded 1c, ui-rounded, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 800
    lineHeight: 1
rounded:
  tag: "8px"
  note: "16px"
  row: "23.4px"
  sheet: "32px"
  panel: "32.76px"
  pill: "9999px"
spacing:
  stack: "8px"
  gutter: "18px"
  gutter-lg: "40px"
  section: "20px"
  column-gap-lg: "56px"
components:
  button:
    backgroundColor: "{colors.vinyl-cream}"
    textColor: "{colors.ink}"
    typography: "{typography.button}"
    rounded: "{rounded.pill}"
    padding: "8px 20px 16px"
    height: "56px"
  button-primary:
    backgroundColor: "{colors.vinyl-red}"
    textColor: "{colors.white}"
    typography: "{typography.button-primary}"
    rounded: "{rounded.pill}"
    padding: "8px 20px 20px"
    height: "64px"
  button-secondary:
    backgroundColor: "{colors.vinyl-teal}"
    textColor: "{colors.white}"
    typography: "{typography.button}"
    rounded: "{rounded.pill}"
    padding: "8px 20px 16px"
    height: "56px"
  button-icon:
    backgroundColor: "{colors.vinyl-teal}"
    textColor: "{colors.white}"
    size: "48px"
  field:
    backgroundColor: "{colors.field-pink}"
    textColor: "{colors.ink}"
    rounded: "{rounded.row}"
    padding: "12px 20px 20px"
    height: "64px"
  option:
    backgroundColor: "{colors.vinyl-cream}"
    textColor: "{colors.ink}"
    typography: "{typography.choice}"
    rounded: "{rounded.row}"
    padding: "8px 18px 14px"
    height: "56px"
  option-chosen:
    backgroundColor: "{colors.vinyl-teal}"
    textColor: "{colors.white}"
  panel:
    backgroundColor: "{colors.vinyl-cream}"
    textColor: "{colors.ink}"
    rounded: "{rounded.panel}"
  sheet:
    backgroundColor: "{colors.sheet}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sheet}"
    padding: "24px 20px 28px"
  alert:
    backgroundColor: "{colors.white}"
    textColor: "{colors.berry}"
    rounded: "{rounded.note}"
    padding: "10px 16px"
  tag:
    backgroundColor: "{colors.white}"
    textColor: "{colors.ink}"
    typography: "{typography.label}"
    rounded: "{rounded.tag}"
    padding: "4px 8px 6px"
  tag-me:
    backgroundColor: "{colors.berry}"
    textColor: "{colors.white}"
---

# Design System: Bluffinch

## Overview

**Creative North Star: "Hatch"**

Every answer is an egg. The room watches it drop in, shake and crack, and the liar is sitting inside. The truth is a golden egg with rays behind it, and winners end the game sitting in golden eggs on a plinth.

Everything is a glossy vinyl toy on a sunny yellow shelf: eggs, birds, buttons, panels, even the wordmark. The toys are the project's own 3D renders, thick, rounded and lit from above. The players' birds are the characters; the interface is the set of blanks they stand on. Bright and silly in feeling, but plain in reading: dark ink on cream, large type, one obvious thing to press.

It must never resemble the game Zarta: no blue diamond background, no green or purple candy buttons, no podium steps, no coins, energy or gems.

**Key Characteristics:**
- Yellow shelf behind everything, with an orange hill along the bottom that stays put while the page scrolls.
- Every control and container is a thick vinyl slab with a visible lower rim.
- Red acts, teal opens or marks what is chosen, cream is neutral, gold belongs to the truth and the winner.
- Chunky toy lettering for what is shouted, a rounded sans for what is read.
- Motion tells the story of the egg, with a deliberate bounce; reduced motion turns it into plain state changes.

## Colors

Saturated toy colours on yellow, with one deep plum ink for all reading text.

### Primary
- **Vinyl Red** (#dd2d42): the face of the one primary action. White text on it measures 4.6:1, so never lighten it.
- **Berry** (#c50f38): red as text. Titles, subtitles, alert text, room code letters, the player's own name tag, and the picked face in a sheet.
- **Signal Red** (#e01b46): the time left on the clock and the current step of the reveal.

### Secondary
- **Vinyl Teal** (#147481): secondary actions, icon buttons, the chosen option, the pressed toggle or tab, the player's own score row. White text on it, 5.5:1.

### Tertiary
- **Honey** (#ffdd3c): the highlighter mark in the fact, where the blank is being filled.
- **Gain Brown** (#964200): points won, and the line that announces the truth. On cream only.

### Neutral
- **Sky** (#ffe66b), **Sun** (#ffd42e), **Hill** (#ffb81c): the shelf from top to bottom. Sky is also the browser theme colour; Hill is what the sticky action bar fades into.
- **Vinyl Cream** (#f1e7dd): panels, neutral buttons, options and score rows. Ink on it is 12.7:1.
- **Field Pink** (#efcec9): the sunken well of an input and of a room code letter.
- **Sheet Yellow** (#fee162): bottom sheets.
- **White** (#ffffff): name tags, alerts, the clock face and the answer label on the stage.
- **Ink** (#43122a): all reading text, on yellow as well as cream.
- **Focus Blue** (#0a5cd6): the 4px focus outline and nothing else.
- **Rim colours** (cream #a4824b, red #963a20, teal #42472a): the lower side of each slab.

### Named Rules
**The Red Acts Rule.** One red slab per screen: the move that takes the game forward. While that move is not possible yet, the button is cream or disabled.

**The Never Colour Alone Rule.** Every colour signal has a partner. Chosen options show a check, ready birds get a check badge, your own seat also says "you", rank changes have an arrow and a number.

**The Berry On Yellow Rule.** Berry on the shelf is for title sizes only (3.5:1 over the hill). Smaller berry text goes on a cream, white or sheet surface.

## Typography

**Display Font:** Cherry Bomb One (with ui-rounded, system-ui), weight 400 only
**Body Font:** M PLUS Rounded 1c (with ui-rounded, system-ui), weights 700 and 800

**Character:** Inflated toy lettering next to a sturdy rounded sans. Both files contain every Azerbaijani letter (ə, ğ, ı, İ, ö, ş, ü, ç); a replacement has to as well.

### Hierarchy
- **Display** (400, 2.25rem, 1.05): screen titles in berry, balanced, with a thin white and brown lip. 1.875rem in tight places, 3rem for the winner's name.
- **Headline** (400, 1.5rem, 1.25): subtitles inside panels, such as who wrote the answer.
- **Button** (400, 1.125rem; 1.25rem on the primary): every button label. The room code, clock, ranks and scores use the same face at their own sizes.
- **Points** (400, 1.25rem, 1): "+4" in gain brown.
- **Prompt** (700, 1.25rem, 1.375; 1.5rem from 64rem): the fact. On the reveal stage it drops to 1.125rem, and to 1rem on short phones, so the egg gets the room.
- **Choice** (800, 1.125rem, 1.25): options and score rows.
- **Body** (700, 1.0625rem, 1.5): default text; hints and notes go down to 1rem.
- **Label** (800, 0.875rem, 1): names under birds, cut with an ellipsis.

### Named Rules
**The Shout And Read Rule.** Cherry Bomb One is for short things: titles, buttons, numbers, names. Facts, answers, hints and rules are always M PLUS Rounded 1c.

**The Plain Copy Rule.** Sentence case, no em or en dashes and no emoji in visible copy. Every string must fit in English and Azerbaijani.

## Layout

On a phone, one column up to 28rem wide with 18px side gutters or the safe area, whichever is larger. From 64rem the frame is 72rem with 40px gutters, and game screens become two equal columns with a 56px gap: the fact or the stage on the left, the thing to do on the right. Forms stay one 28rem column in the middle.

Lists sit 8px apart and sections about 20px. Below 700px of height the short variant shrinks the art, not the text. The main action sits in a sticky bar at the bottom of the phone, fading into the hill, and becomes a normal block on wide screens.

Stage scenes are drawn on a 390 by 430 board. Everything on it is sized in one board unit, so the scene grows and shrinks as a whole with the space it gets.

### Named Rules
**The Twelve As Three Rule.** Above six players the same screen changes density: birds go from three to four columns (six while others are still writing), score rows get thinner, the reveal panel shrinks its faces to six in a row, small lies pair up. Check every player list at 3 and at 12.

## Elevation & Depth

Depth is thickness. A surface looks raised because its render shows a rounded top and a darker lower rim, and it goes down when pressed. Small flat pieces that are not slabs (tags, alerts, the clock, the answer label) have a thin solid lip straight below, in warm brown. Soft shadows are only for things that float or stand: the open sheet, the answer label, birds and eggs on the plinth.

### Shadow Vocabulary
- **Tag lip** (`box-shadow: 0 2px 0 rgb(120 40 0 / 0.25)`): name tags.
- **Alert lip** (`box-shadow: 0 3px 0 rgb(150 60 0 / 0.2)`): alerts.
- **Clock lip** (`box-shadow: 0 4px 0 rgb(120 40 0 / 0.28)`): the clock.
- **Answer label** (`box-shadow: 0 4px 0 #e5c9bd, 0 9px 16px rgb(120 40 0 / 0.28)`): the answer in front of the egg.
- **Sheet** (`box-shadow: 0 -24px 50px rgb(90 30 20 / 0.35)`): an open sheet, over a backdrop of rgb(90 30 20 / 0.55).

### Named Rules
**The Slab Rule.** A new surface is a rendered vinyl blank cut as a nine-slice border image, with the same slab painted in plain colour underneath: its own face, edge and rim height. The paint hides hairlines between the nine pieces at fractional pixel ratios (1.25, 2.625, 2.75) and keeps text readable before the art loads.

**The Two Corners Rule.** A panel, field, option or row must be a little taller than two of its corners, or the side rims jump. Scale the corner down for small pieces: 0.42 for panels, 0.3 for fields and rows, 0.22 for crowded rows. Buttons are the exception: their corners are larger than half the height on purpose, so the browser shrinks them into a pill.

## Shapes

Nothing is sharp except a cracked shell. Buttons are pills, rows have generous corners (23.4px), panels larger ones (32.76px), sheets 32px at the top only on a phone and all round on a desk. Small flat pieces use 8px (tags, highlighter) or 16px (alerts, answer label). Faces, the clock and badges are circles.

The egg is the recurring silhouette, in three spotted shells (cream with red, teal with white, red with yellow) that rotate through the reveal, plus gold. A zigzag crack always cuts it in the same place. The plinth is one low round stage of two discs; everyone on it stands at the same level.

### Named Rules
**The Gold Rule.** The golden egg and the rays appear only for the truth and the winner. Never use them as decoration or for a reward.

## Components

### Buttons
Thick, glossy and easy to hit with a thumb.
- **Shape:** full-width pill, 56px tall, primary 64px. Bottom padding is larger than top, so the label sits on the face and not on the rim.
- **Primary:** red, white text. **Secondary:** teal, white text. **Neutral:** cream, ink text. **Danger:** cream with berry text and an icon; the red button comes in the sheet that asks for a yes.
- **Icon buttons:** 48px teal squares with heavy rounding, for back, sound, menu and close.
- **Hover / Active / Focus:** slightly brighter; pressed goes 4px down and darker; 4px focus outline with a 2px offset.
- **Pressed toggle or tab:** turns teal.
- **Loading / Disabled:** loading keeps its colour and breathes, so it does not flicker; disabled is desaturated and darker.
- **Quiet link:** underlined text, 44px tall, for how to play, privacy and terms.

### Options
Cream rows for answers and for language. The chosen one turns teal with white text and a check at the end. The player's own answer is desaturated, disabled and labelled "yours". Beside each answer, a teal mask button opens the suspects; after a guess it turns red and shows the suspect's face.

### Panels
Cream slabs for the fact, the room code, results and verdicts. Padding is about 20px at the sides and 28 to 32px at the bottom, because the rim takes the last part. No panel inside a panel.

### Inputs / Fields
A cream frame around a pink well, 64px tall, bold ink text. The label is always visible above. Focus is the blue outline drawn 4px inside. An error adds a white alert with berry text below the field.

### Bottom Sheets
Yellow slabs for the menu, the rules, naming a liar and every question that needs a yes. They rise from the bottom on a phone and sit in the centre on a desk. Title on the left, teal close button on the right; Escape or a tap outside also closes.

### Navigation
A 48px bar: a teal back button or none, the round, room or EN/AZ switch on the left, sound and menu on the right.

### Birds and Name Tags
Twelve birds with four moods: idle, sly, shocked, happy. The mood tells the state: sly for a liar, shocked for the fooled, happy for truth finders and winners. Full figures stand on the shelf with a white name tag over their feet; round faces are used in rows and pickers. The player's own tag is berry. A bird who is not ready is desaturated; when ready it lights up, turns sly and gets a teal check badge.

### Clock
A white disc with a red ring that empties; a full ring is 60 seconds. It sits on the top edge of the fact and beats once a second in the last ten.

### The Reveal
Everything answers three questions in the same order and the same place: is it true, who wrote it, who picked it. Each answer has two beats. For the first 2 seconds the egg drops in and shakes on the plinth, the answer on a white label in front, a white sign asks "True or a lie?", and the panel below shows who picked it, with a question mark under "Written by". Then the egg cracks and the sign slams in, always a word, an icon and a colour together: a berry **Lie** with a cross, or a teal **True** with a check. A lie is struck through in the fact, its author pops out, and the panel names them with the points beside their face. A lie takes 6 seconds. For the truth the egg turns gold with rays, one sentence under the fact says why it is so, and it stays 9 seconds.

Lies nobody picked open together first, as a list. A row of dots shows the steps; the last one is outlined red until its turn. Then the answers for 12 seconds, truth and reason on top, then what you picked and whom you fooled, then every lie with the same "Written by" and "Picked by" pair. Then the scores. The player's own name is always the word "You" on berry.

Bounce is the toy pop, `cubic-bezier(0.2, 1.6, 0.4, 1)`. With reduced motion the same beats switch without animation.

## Do's and Don'ts

### Do:
- **Do** keep one red action per screen, and teal for secondary actions and for what is chosen.
- **Do** give every new surface its own render plus a matching painted face and edge.
- **Do** leave more padding at the bottom of a slab than at the top, so text stays off the rim.
- **Do** pair every colour signal with a check, text, an arrow or a position.
- **Do** test each screen with 3 and 12 players, long nicknames, both languages and a phone under 700px tall.
- **Do** put new animation behind `prefers-reduced-motion: no-preference`, and make the still state tell the same story.

### Don't:
- **Don't** resemble Zarta: no blue diamond background, no green or purple candy buttons, no podium steps, no coins, energy or gems.
- **Don't** use the golden egg or rays for anything but the truth and the winner.
- **Don't** show an author, or hint at one, before the egg cracks.
- **Don't** rank winners by height; tied winners share one level.
- **Don't** set small berry text straight on the yellow shelf.
- **Don't** smooth the bounce away; it is the toy pop.
- **Don't** write em dashes, en dashes or emoji in visible copy.

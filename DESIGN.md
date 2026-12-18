---
name: Bluffinch
description: A field guide to liars. Flat plates, cut-shape birds and fine pointer lines for a bluffing-trivia party game.
colors:
  lagoon: "#0f6b66"
  sun: "#f7b32b"
  coral: "#f2583e"
  ink: "#10243e"
  mist: "#ddf1ec"
typography:
  display:
    fontFamily: "Alegreya Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "3rem"
    fontWeight: 900
    lineHeight: 0.95
    letterSpacing: "-0.025em"
  display-wide:
    fontFamily: "Alegreya Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "4.5rem"
    fontWeight: 900
    lineHeight: 0.95
    letterSpacing: "-0.025em"
  display-short:
    fontFamily: "Alegreya Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "2.25rem"
    fontWeight: 900
    lineHeight: 0.95
    letterSpacing: "-0.025em"
  wordmark:
    fontFamily: "Alegreya Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.5rem"
    fontWeight: 900
    lineHeight: 1.333
    letterSpacing: "-0.025em"
  action:
    fontFamily: "Alegreya Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.25rem"
    fontWeight: 700
    lineHeight: 1.4
  body:
    fontFamily: "Alegreya Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1.125rem"
    fontWeight: 500
    lineHeight: 1.375
  notice:
    fontFamily: "Alegreya Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "1rem"
    fontWeight: 700
    lineHeight: 1.5
  callout:
    fontFamily: "Alegreya Sans, ui-sans-serif, system-ui, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 700
    lineHeight: 1.25
rounded:
  control: "8px"
spacing:
  tight: "8px"
  control-gap: "12px"
  control-inset: "8px"
  stack: "20px"
  gutter: "24px"
  gutter-wide: "48px"
components:
  button-primary:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.sun}"
    typography: "{typography.action}"
    rounded: "{rounded.control}"
    padding: "0 8px"
    height: "56px"
  button-outline:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    typography: "{typography.action}"
    rounded: "{rounded.control}"
    padding: "0 8px"
    height: "56px"
  button-disabled:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    typography: "{typography.action}"
    rounded: "{rounded.control}"
    padding: "0 8px"
    height: "56px"
  language-option:
    backgroundColor: "transparent"
    textColor: "{colors.mist}"
    rounded: "{rounded.control}"
    padding: "0 12px"
    size: "44px"
  language-option-selected:
    backgroundColor: "{colors.mist}"
    textColor: "{colors.ink}"
    rounded: "{rounded.control}"
    padding: "0 12px"
    size: "44px"
---

# Design System: Bluffinch

## Overview

**Creative North Star: "A Field Guide to Liars"**

Bluffinch looks like a plate from a bird identification book whose subjects are all lying. A bird stands on a flat field of colour, thin lines run from its body to short labels, and each label names a sign of bluffing. The drawing is the joke and the labels are dry. The controls are plain, large and within thumb reach.

Everything is flat and cut: five solid colours, filled shapes and one sturdy humanist sans. Two large plates divide the screen. The lagoon plate is where things are observed; the sun plate is where the player reads and acts. The world rejects the purple quiz show, and with it gradients, glass and cards.

The home page set the colours, type, plates, buttons and callout. Phase 2 added the working screens: start, join, lobby, writing, picking, reveal and final scores. They are plain on purpose and carry no birds yet. Where this file says something is not established, decide it on the first screen that needs it and record it here.

**Key Characteristics:**
- Two full-bleed plates, lagoon to observe and sun to act
- Cut-shape birds in solid fills, no outline around the silhouette
- Fine mist pointer lines from a short label to the thing it names
- One type family at three weights, very heavy for the headline
- Ink-bordered controls, with a dashed border for unavailable
- English and Azerbaijani treated as equal from the first draft

## Colors

Five saturated, solid colours, each with a clear job; no gradients and no separate greys.

### Primary
- **Lagoon** (`lagoon`): The observation plate. It is the page background, the browser theme colour and the field birds stand on. It carries mist text.
- **Sun** (`sun`): The action plate. It holds the headline, the explanation and every main control. It also colours beaks, crests, bellies and legs, and is the text colour on an ink button.

### Secondary
- **Coral** (`coral`): The liar's body. It appears only inside the illustration, never as text, a control or a background.

### Neutral
- **Ink** (`ink`): All text and borders on sun, the fill of the primary button, and the dark plumage of birds.
- **Mist** (`mist`): All text, pointer lines and focus rings on lagoon, the selected language option, and the pale parts of birds.

### Contrast

Ratios between the shipped colours. Text needs 4.5, or 3 when large (24px and up, or bold from about 19px). Graphics and control edges that carry meaning need 3.

| Pair | Ratio | Use |
|---|---|---|
| Ink and mist | 13.3 | Any text |
| Ink and sun | 8.51 | Any text |
| Mist and lagoon | 5.39 | Any text |
| Ink and coral | 4.64 | Passes for text; not used for text so far |
| Sun and lagoon | 3.45 | Graphics only, not body text |
| Coral and mist | 2.86 | Decoration only |
| Ink and lagoon | 2.47 | Decoration only |
| Coral and lagoon | 1.88 | Decoration only |
| Coral and sun | 1.83 | Decoration only |
| Sun and mist | 1.56 | Decoration only |

### Named Rules
**The Plate Ink Rule.** The plate decides the text colour: mist on lagoon, ink on sun. Text, borders and focus rings follow the plate together.

**The Plumage Exception Rule.** Coral and ink may sit directly on lagoon as parts of a bird. Anything a player must see to understand the screen uses mist on lagoon instead.

**The Second Signal Rule.** Colour never carries a state alone. Unavailable is a dashed border, the selected language is a filled shape with a pressed state, and a sign of lying has a written label.

## Typography

**Display Font:** Alegreya Sans (with ui-sans-serif, system-ui, sans-serif)
**Body Font:** Alegreya Sans (with ui-sans-serif, system-ui, sans-serif)

**Character:** A humanist sans with a hand-cut feel. At its heaviest weight it is blunt and funny; at medium weight it is easy to read at arm's length.

### Hierarchy
- **Display** (900, 3rem, 0.95): The one headline of a screen. It grows to 4.5rem on wide screens and drops to 2.25rem on short ones. Lines are balanced.
- **Title** (900, 1.5 to 2.25rem): The heading of a working screen or a group on it. Every 900 heading uses the `title` class, which balances tight tracking with slightly wider word spacing (0.08em). Without it words run together.
- **Prompt** (700, 1.875rem, 1.25): The strange fact, on lagoon, at most 26 characters wide. 3rem on wide screens and 1.5rem on short ones. The missing part is a thick sun line.
- **Wordmark** (900, 1.5rem, 1.333): The name Bluffinch in the header, set as text.
- **Action** (700, 1.25rem, 1.4): Button labels.
- **Body** (500, 1.125rem, 1.375): Explanatory text, kept to 34 characters wide. It is 1.25rem on wide screens and 1rem on short ones.
- **Notice** (700, 1rem, 1.5): A short status sentence placed directly above the controls it explains.
- **Callout** (700, 0.875rem, 1.25): Labels on a drawing. 1rem from 640px and 1.25rem on wide screens. This is the smallest text in the system.

### Named Rules
**The Every Letter Rule.** A typeface is allowed only if it contains every Azerbaijani letter (ə ğ ı İ ö ş ü ç) in every weight used. A missing letter falls back to another font mid-word. Alegreya Sans was chosen because it passes.

**The Three Weights Rule.** Only 500, 700 and 900 are loaded. The page default is 500; 400 does not exist here.

**The Longer Language Rule.** Azerbaijani often runs longer than English, and sometimes English is the longer one. Check every label and button in both languages at 320px wide.

## Layout

The screen is two plates that fill the viewport edge to edge. On phones they stack: lagoon on top takes the remaining height, sun sits below at the height of its content, so the actions land in thumb reach. From 64rem wide they stand side by side in a 7 to 5 split, each at full height, with the sun content centred vertically.

There are three conditions:
- **Default:** Phones and tablets, stacked.
- **Short:** Up to 700px tall and narrower than 64rem. The headline, body text, button height and gaps all step down one size so the actions stay on screen.
- **Wide:** From 64rem. Side by side, with larger type and wider margins.

Content keeps a 24px side margin on phones. On wide screens it is 40px on lagoon and 48px on sun. Text and controls on the sun plate never exceed 28rem. Inside the plate, the explanation follows the headline closely (12px), the status and controls form a separate group (20px above), and controls sit 12px apart, 8px on short screens. The bottom margin grows to clear the phone's home indicator.

Actions are full width and stacked, the main one first. If two ever sit side by side, at 320px each button has only about 108 to 110px for its label, roughly eleven characters; anything longer wraps to two lines.

A drawing sizes itself to the height left after the header and the sun plate. It is the part that shrinks, down to a floor of 10rem tall; the text and controls are not squeezed to make room for it.

### Named Rules
**The Thumb Reach Rule.** On a phone, the main action of a screen sits in the lower plate. What the player looks at goes above it. When a list is longer than the screen, the action stays at the bottom edge on a strip of sun (`action-bar`) and the list slides under it.

**The Drawing Yields Rule.** When height runs out, the illustration gives way first.

## Elevation & Depth

The system is flat. It has no shadows, blurs or gradients. The only translucency is the faint hover wash on the language switch. Depth comes only from one solid shape overlapping another and from the hard edge where two plates meet. On phones the birds stand on that edge, which makes the sun plate the ground.

### Named Rules
**The Flat Plate Rule.** A surface is one solid colour with a hard edge. Separate groups with space or a plate change, never with a shadow.

## Shapes

Plates are square-cornered and run to the screen edge. Controls have gently rounded corners (8px) and nothing else does. Buttons carry a heavy 3px border.

Birds are built from a few large filled shapes: a full curved body, then sharp points for the beak, tail and crest. Curves and points together give them character. Strokes are used only for thin parts such as legs, toes, brows and feather marks, with round ends and joins.

Pointer lines are straight, thin, mist coloured and round-ended, without arrowheads or dots. They run from near the label to the feature and stop there.

### Named Rules
**The Cut Shape Rule.** Draw birds from solid fills in the five colours. No outline around the silhouette, no shading, no texture.

## Components

Only the pieces below exist. Player portraits and dialogs are not established.

### Buttons

Sturdy and plain, like labels stamped onto the plate.

- **Shape:** Gently rounded (8px) with a 3px ink border, at least 56px tall, or 48px on short screens. Labels are centred in the action style.
- **Primary:** Ink fill with sun text. One per screen, full width.
- **Outline:** No fill. Border and text take the plate's text colour, so it works on both plates: ink on sun, mist on lagoon. For secondary actions.
- **Unavailable:** The border becomes dashed and the fill disappears, for both variants. A button that is only waiting for the server keeps its normal look, so it does not flicker. The text stays full-strength ink. A notice above the group says why, and each button refers to it for screen readers.
- **Press:** Shrinks slightly (to 98%) over 150ms. Unavailable buttons do not move, and neither does any button when the player prefers reduced motion.
- **Hover:** A faint ink wash (15%) on outline buttons. The primary fill lightens to 90%.
- **Focus:** A 3px ring with a 3px gap, in the plate's text colour.
- **Placement:** The primary button belongs on sun only. Its ink fill is too faint on lagoon (2.47).

### Fields

Text fields and selects share one look: mist fill, 3px ink border, 8px corners, bold 1.25rem ink text, at least 56px tall or 48px on short screens. The label sits above in bold 1rem, or as a title when the field is the whole task. Help and errors sit below. An error is a bold sentence that says what to do, not a colour. The room code field is centred, wide-spaced and uppercase.

### Answer Options

- **Shape:** Full-width rows with the same border and corners as a button, at least 48px tall, text to the left. Long answers wrap.
- **Chosen:** Ink fill with sun text.
- **Your own:** Dashed border with the word "yours", and it cannot be chosen.
- **Letter case:** Every answer is shown in lower case with a capital first letter, set on the server with the casing rules of the room's language. Typing habits must not tell a fake from the truth.

### Guess Form

The optional second half of the picking screen: a title, one sentence with the rule, and two labelled selects, answer and author. It sits below the options, so everyone passes it after reading them, and it is saved together with the pick. It lists every other player, never only those who wrote something.

### Quiet Actions

Leaving and removing use a bold underlined text button (`quiet-btn`, at least 44px tall), below or apart from the main action. They ask for confirmation in the browser's own dialog. Removing opens a list first, and only the host of a private room sees it.

### Connection Notice

A full-width ink strip with mist text at the top edge while the phone is offline. It says what is wrong and that the seat is kept. It disappears by itself.

### Public Lobby

While a public room waits, the lagoon plate says what is happening in a title, with one sentence about how many people it needs and an outline "Invite someone" button. Once the clock runs, the title gives way to a short label and the seconds left in 900, 4.5rem, 8rem on wide screens. The sun plate lists the seats like a private lobby, without a host or a start button.

### Reports

"Report a player" is a quiet action on every screen of a public game, the reveal included. It opens a list of the other players like "Remove a player". The confirmation says what is sent and what happens next. A reported player's row turns into a plain sentence, so nobody reports twice.

### Timer

A plain number at the top right of the lagoon plate, 2.25rem and 900, with even-width digits. No ring, bar or colour change. It is hidden during the reveal, where nobody has to hurry.

### Reveal

- **Order:** Fakes that fooled people open one at a time, the most convincing first. Other fakes open together, then the truth, then the scores. One step every 3 seconds.
- **Fake:** The answer in 900, then short sentences: the author, who fell for it, who caught the author, and who was blamed by mistake.
- **Truth:** The same, on an ink block with sun text. It is the only filled block on the screen.
- **Following along:** Each step scrolls itself into view, because a full room needs two screens.
- **Stage:** The lagoon plate above the list shows the same step as a field plate, on the same clock. A fake shows its author's bird large on the right, facing the answer, and the birds it fooled small on the left, each group with a pointer line to a label. The truth shows the prompt with the answer underlined in sun and the birds that found it. Fakes that fooled nobody share one plate. A fake planted by the game has no author bird. On phones the plate stays pinned at the top while the list scrolls under it. The stage is hidden from screen readers, because the list says the same.

### Player Portraits

Twelve busts, one per bird a player can be given, drawn on a 64-unit square by the Cut Shape Rule. Each faces right and stands on the bottom edge, so a row of them reads as a flock.

- **Where:** Beside the name in the seats list and score rows, large on the reveal stage, and standing on the final plate for each winner.
- **On sun:** A portrait sits on a small lagoon tile, so coral and sun feathers keep their contrast.
- **Description:** Portraits are decoration. The bird's name is written next to the player's name.

### Reading Pages

Privacy and terms use the plain page: title on lagoon, text on sun in short sections with bold headings and plain bullets, and a quiet link back to the game. They are linked as two quiet links under the actions on the home and Play now pages.

### Score Rows

Name to the left, total to the right in 900 with even-width digits, points from this round as a small "+7" after the name. The player's own name is in 900. No dividers, medals or bars.

### Language Switch

Two small options in the header, on lagoon.

- **Style:** At least 44px square, 8px corners, bold uppercase language codes in mist, no border.
- **Selected:** Mist fill with ink text, and announced as pressed.
- **Hover:** A faint ink wash (25%) over lagoon on the unselected option. Mist text on it measures about 6.9.
- **Naming:** The visible label is the code; the accessible name is the language's own name. Each option declares its language.

### Callout Plate

The signature of the system: a drawing with short labels and pointer lines that say what to look at.

- **Labels:** Two or three words, bold mist, real translated text placed over the drawing and not drawn into it. They stay on one line, so length must be checked in both languages.
- **Lines:** One per label, in mist, ending at the feature.
- **Number:** The shipped plate has three. Their spread around the bird keeps each one readable.
- **Description:** The drawing has one translated title for screen readers, and the labels are readable text.
- **Motion:** The liar's pupil rests at the back of the eye and slides toward the beak and back, once every 7 seconds after a short delay. It is small, it happens inside the drawing, and it is absent when the player prefers reduced motion.

The reveal stage uses pointer lines in the same way. Keep the form for pointing at something real on screen, not as ornament.

### Sound

Off until the player turns it on, because a phone at a party should not make noise uninvited. The choice is kept on that phone.

- **Switch:** A "Sound" option styled like the language switch, announced as pressed when on. It sits in the header of game screens and in the round row of question screens. Pages outside a room have no switch, because they make no sound.
- **Moments:** A new question, the start of picking, each fake on the reveal, a rising three-note phrase for the truth, a short tick in each of the last five seconds of a countdown, and a phrase at the end of a game.
- **Making it:** Short triangle-wave notes made in the browser, so the game ships no audio files. A phone that reconnects mid-reveal stays quiet about steps it missed.

### Install

The game can be added to the home screen. The icon is the finch from the home plate, cropped to its head on lagoon, with a version padded for round masks. Without a connection a page shows a short notice in both languages and reloads by itself when the phone is back online. The screen stays awake while a player sits in a room, where the phone supports it.

### Motion

One easing curve (`cubic-bezier(0.16, 1, 0.3, 1)`) starts fast and settles softly. It drives the button press, the language switch, the pupil and the reveal. Movement, including smooth scrolling, is written only for players who have not asked for reduced motion. The reveal is a 300ms fade, so it stays for everyone. On the reveal stage the birds rise from the bottom edge and the pointer lines draw themselves, only with motion allowed; the plates themselves fade for everyone.

## Do's and Don'ts

### Do:
- **Do** put mist text on lagoon and ink text on sun, and set the focus ring colour to match the plate.
- **Do** check every label and button in English and Azerbaijani at 320px wide.
- **Do** keep touch targets at least 44px, and main actions at least 48px tall.
- **Do** pair every colour signal with a shape, a border style or words.
- **Do** use a dashed ink border for unavailable actions and say why in a sentence nearby.
- **Do** place callout labels as translated text, with a fine mist line to the feature.
- **Do** put new looping or large movement behind the reduced-motion check.

### Don't:
- **Don't** use gradients, glass, shadows or floating cards. Use plates and space.
- **Don't** set text in sun or ink on lagoon. They measure 3.45 and 2.47.
- **Don't** place the primary button, or anything with an ink border, on lagoon.
- **Don't** use coral for text or let it carry meaning against lagoon or sun.
- **Don't** introduce a typeface without the full Azerbaijani set (ə ğ ı İ ö ş ü ç).
- **Don't** use em dashes in visible text.
- **Don't** show or hint at the true answer or an author through colour, shape, order or motion before the reveal.

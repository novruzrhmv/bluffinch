# Bluffinch: master plan

An original bluffing-trivia party game, played in the phone browser and installable as an app (PWA).
Same genre as Zarta, but with its own name, rules twist, questions, characters, look and sound.

**Version 1 must have:** 12 players in one room, public matchmaking, PWA, English and Azerbaijani,
host-selectable rounds up to 12.

## 1. What we learned from Zarta

Zarta is a mobile trivia party game by Potensas, first released in 2020 and still updated.

| Topic | Finding |
|---|---|
| Core loop | Hard question appears, everyone writes a fake answer, everyone picks from fakes plus the truth |
| Joining | One player picks a category and opens a room; others join with a code |
| Scoring | Sources conflict. App Store: 1 for the truth, 2 per player fooled. Another listing has these reversed |
| Money | Free, with ads, premium subscription and diamonds |
| Release notes | Recent fixes cover dropped connections and the host leaving |
| Not documented | Player limits, round count, timers |

What we take from this:

- The genre works because players write the funny part themselves. Our job is good questions and fast pacing.
- Having to install an app is friction. A browser link removes it; the PWA is there for people who return.
- Dropped connections and a leaving host are real problems in this genre, so we design for them from the start.

Sources: [App Store](https://apps.apple.com/app/id1500027158),
[It's All Widgets](https://itsallwidgets.com/zarta-multiplayer-hard-trivia-game),
[Game Solver](https://game-solver.com/zarta-houseparty-trivia-game/),
[Product Hunt](https://www.producthunt.com/products/zarta-houseparty-trivia-game/launches)

## 2. Our game

**Identity.** A field guide to liars. Every player is a bird, every fake answer is a mimic, and the reveal points at
what gave it away. Flat colour plates, cut-shape birds and fine pointer lines. Illustration, palette, sounds and all question text are made for this game.

**Setup.** 3 to 12 players, each on their own phone. No account: nickname and bird.

| | Private room | Public game |
|---|---|---|
| Join | 4-letter code or shared link | "Play now" button. One open room per language, so an invite link to "Play now" brings friends to the same room while it waits |
| Rounds | Host picks 3 to 12, default 6 | Always 6 |
| Pack | Host picks, or mixed | Mixed |
| Language | Host picks | Matched by language |
| Start | Host presses start | 30 s countdown once 3 players are in, at once when 12 are in |
| Tagging | On | Off, strangers cannot guess each other's style |
| Removing a player | Host | Reports from at least half of the other players still around, and never fewer than 2. The name is replaced by the bird's |
| Blocked words | Off, friends know each other | On, for nicknames and answers |
| Minimum age | None | 16, stated on the "Play now" page |

**One round**

1. **Write (60 s).** A strange but true fact appears with a blank. Everyone writes a fake answer.
2. **Pick (20 s plus 3 s per answer).** All answers appear shuffled. Pick the one you believe. You cannot pick your own.
3. **Tag (same timer, optional).** Name the friend you think wrote one of the answers. This is our twist:
   knowing your friends scores, not just knowing facts.
4. **Reveal (6 s per lie, 9 s for the truth, then 12 s for all the answers and 6 s for the scores).** The lies nobody picked appear
   together first. Then up to 5 answers that fooled people open one at a time, the biggest lie last: first who picked it, then whether
   it is true and who wrote it. The truth ends it, with one sentence that says why it is so.

A full 12-player round takes at most about 3 min 5 s, so 6 rounds is about 19 minutes and 12 rounds about 37.
Phases end early when everyone has answered.

**Scoring** (starting values, tune after playtest)

| Event | Points |
|---|---|
| Pick the truth | +3 |
| Each player fooled by your answer | +2 |
| Correct tag | +1 |
| Wrong tag | +1 to the real author, if a player wrote it |
| Last round | everything doubled |

With 12 players one great bluff can earn 22 points against 3 for the truth. Check at the playtest whether that
is fun or needs a cap.

**Edge cases**

| Case | Rule |
|---|---|
| Fake equals the truth or another player's fake | Rejected with one neutral message, so it does not confirm the truth |
| Player runs out of time | No fake that round, but they can still pick |
| Too few answers | Fill up to 4 with the question's 2 stored decoys |
| Connection drops | Seat and score stay. After 45 s unseen, the round stops waiting for them |
| Host leaves or drops | Game continues; the longest-seated connected player is host. A dropped host gets it back on return |
| Player leaves during a game | Their answers and points stay on the board. They cannot rejoin until the next game |
| Host removes a player | That browser cannot take a seat in the room again |
| Another game | Same room and code. Scores start at zero, seats of those who left are free |
| Questions run out | Unseen ones always come first, then the ones seen least |
| Join after start | Not allowed in version 1 |
| Public game finds too few players | The invite button shows for as long as the room waits. A phone unseen for 45 s loses its seat in the lobby |
| Reported player in a public game | Out for the rest of that game, their seat and bird stay taken. The same browser can play the next public game |

## 3. Is Livewire fast enough?

Yes for drawing the screen. No if we also use it to poll.

Measured on this machine with a 12-player room, 13 answers, one PHP process and SQLite, 200 requests per run, two runs:

| | Median | 95th percentile | Response size |
|---|---|---|---|
| Livewire refresh | 59 ms | 74 ms | 4.1 KB |
| Same data as plain JSON | 49 ms | 59 to 72 ms | 1.2 KB |

- Livewire costs about 10 ms extra. Most of the time is Laravel starting up and reading the database, so switching
  to Vue or React would not make it noticeably faster.
- The earlier plan's polling is the real problem. Twelve phones asking every 2 s is 6 requests per second per room,
  so one PHP process could carry fewer than 3 rooms. Players would also see changes up to 2 s late.

**Decision:** keep Livewire, replace polling with live push through Laravel Reverb. Over a full round this is about
145 requests per room instead of about 850. These are local numbers for comparison, not a production forecast.

## 4. Technical design

Laravel 13, Livewire 4, Reverb, Tailwind 4, Pest. SQLite locally and in production: on one server it needs no
database server and a backup is one file. It waits up to 5 s for a lock and uses WAL, which the load test showed it
needs. Moving to MySQL or PostgreSQL later is a settings change; the queries work on all three.

**The server owns the game.** Phones only show state and send actions. The truth and the authors never
reach the browser before the reveal.

**Live updates**

- When a phase changes, the server pushes "phase changed" and every phone reloads its state.
- When someone answers, the push carries only the new "7 of 12 ready" count, so nobody reloads.
- Push messages never contain answers or authors. The channel name is a long random ID, not the room code.
- Each phone's countdown calls the server at zero, and the server checks its own clock. No queue worker needed.
- A slow 20 s refresh stays on as a safety net, and a failed push never blocks a player's action.

**Safe under simultaneous actions**

- Every move in a room first writes to that room's row, so moves queue up. A round cannot advance or score twice, and
  two people cannot take the last seat. This works the same on SQLite, MySQL and PostgreSQL.
- Answers are picked by their place in the shuffled list, never by database id. The truth is stored first, so its id
  would give it away.

| Table | Holds |
|---|---|
| `questions` | pack, language, prompt, answer, accepted aliases, decoys, source URL |
| `rooms` | code, channel ID, public or private, open public language (`queue`), language, pack, round count, current round, phase, phase end time |
| `players` | room, nickname, bird, score, last seen, left at |
| `rounds` | room, number, question |
| `answers` | round, author (empty for truth and decoys), text, normalized text, is truth, position |
| `picks` | round, player, picked answer, tagged answer, tagged player |
| `reports` | reporter, reported player, the reported nickname and all their answers in that game. Plain ids, no foreign keys, so reports outlive the rooms |

Unique indexes: `answers (round, normalized text)` blocks duplicates of the truth and other fakes,
`picks (round, player)` blocks double voting, `reports (reported, reporter)` blocks report spam,
`rooms (queue)` allows one open public room per language, so strangers can never be split or overfill a room.

**Two languages**

- Interface text lives in Laravel language files. Each player picks their interface language.
- A room has one question language, because everyone reads each other's answers.
- Answers are compared with `Str::slug`. Tested: plain lowercase comparison treats `QIZ QALASI` and `qız qalası` as
  different, while `Str::slug` matches them and also matches typing without Azerbaijani letters (`Çörək` and `corek`).
- The chosen font must include ə, ğ, ı, İ, ö, ş, ü and ç.

**PWA**

- Manifest, icons and a small hand-written service worker. No package needed.
- The service worker stores only static files and an offline page. Game screens are never cached.
- The screen stays awake during a game where the phone supports it.
- Check on a real iPhone: installing, and whether a seat taken in Safari carries over to the installed app.
- Push notifications are not in version 1.

**Safety with strangers**

- No chat. Nicknames and fake answers are the only free text, both length-limited and escaped.
- Blocked-word list for English and Azerbaijani (`config/blocked_words.php`), applied to nicknames and answers in public games.
  Matching ignores case, Azerbaijani letters, look-alike digits and spaced or stretched letters.
- "Report a player" on every screen of a public game. The reported name and answers go to `/reports`, a page behind a
  password made with `php artisan reviewer:add <email>`. "Done" deletes them.
- Rate limits on room codes, public seats (60 an hour per address), room creation, the report page's password and
  rejected answers. Rooms are deleted a day after their last move by `model:prune`, which needs the scheduler running
  (a cron entry in production); reported text is kept until it is reviewed.
- Limit: without accounts, a banned person can return in a new browser.

## 5. Build phases

Each phase ends with something we can check. We do not start the next until it passes.

### Phase 0: Setup (done)
Install Livewire, Reverb and its browser client, set the app name, replace the welcome page, add both language files.
**Done when:** home page loads in both languages, a test push reaches two browsers, and the test suite passes.

### Phase 1: Game rules, no interface (done)
Tables, models, factories, phase changes, scoring.
**Done when:** tests play full 3-player and 12-player games and cover every scoring row and edge case that applies to
private rooms, including a double advance and a race for the last seat.

### Phase 2: Playable but plain (done)
Create, join, lobby, round selection, write, pick, reveal, final scores. 12 checked sample questions per language.
Limits on creating rooms, trying room codes and trying answers, so nobody can guess a code or probe for the truth.
**Done when:** three browser sessions finish a game in each language, and the page never leaks the truth early.

### Phase 3: Complete private game (done)
Tagging, double last round, play again without repeated questions, reconnect, host handover.
**Done when:** a game survives a closed tab, a host leaving and Reverb being stopped.

### Checkpoint: real playtest
Two games, one small (4 or 5 people) and one large (10 or more). Is it funny? Are the timers right? Is a 12-answer list
too long on a phone? Does anyone use tagging? Change the rules here, before spending effort on content and art.

### Phase 4: Public matchmaking and safety (done)
"Play now", lobby countdown, blocked words, reports, review page.
**Done when:** tests fill a room with 12 simultaneous joins without overfilling, a reported player is removed, and
languages never mix.

### Phase 5: Questions
120 original questions per language, 240 in total, in 4 packs: Odd Laws, Animal Oddities, Lost Words, Small Histories.
Lost Words is written separately for each language, since wordplay does not translate. Claude drafts.
A question reaches players only once a person sets `"approved": true` in `database/questions/{locale}.json`;
local databases also load drafts, so they can be playtested first. Progress: 42 English drafts, 12 Azerbaijani, none approved yet.
**Done when:** every question has a source, two decoys and human approval, with Azerbaijani read by a fluent speaker.

### Phase 6: Look, motion, sound, PWA
Bird characters, reveal animation with pointer lines, sound effects with mute, reduced-motion support, install and offline page.
**Done when:** it is comfortable one-handed on a small phone with 12 answers, passes contrast and keyboard checks, and
installs on a real Android phone and iPhone.
Progress: everything is built and checked in a desktop browser at phone sizes. Left: installing on a real Android phone
and iPhone.

### Phase 7: Launch
Load test, production database, hosting with HTTPS and Reverb, error tracking, privacy page and terms.
Unreviewed reports are deleted after 30 days, and the privacy page says so.
Behind nginx and PHP on one server PHP sees each visitor's own address, so no trusted proxies are set. A CDN or load
balancer in front would need them, otherwise every visitor shares one address and the room limits hit everyone at once.
`deploy/` holds the server setup and its guide; `tests/Load/load-test.mjs` plays 20 rooms of 12 phones.
**Done when:** the load test reaches 20 rooms at once, and a game between phones on different networks
finishes on the live URL.

## 6. Not in version 1

App store apps, accounts, skill-based matching, chat, voice, payments, ads, shared TV screen, player-made packs,
push notifications.

## 7. Decisions

| Decision | Choice | Status |
|---|---|---|
| Room size | 12 in one room. The limit is one number, so raising it later is easy | Assumed from "12 at the same time" |
| Rounds | 3 to 12, default 6 | 12 is yours, the rest is my default |
| Languages | English and Azerbaijani | Yours |
| Platform | Phone browser plus PWA | Yours |
| Interface | Livewire with Reverb, plus Laravel Echo and Pusher JS in the browser | Approved and installed |
| Look | Field guide, set in Alegreya Sans, which has every Azerbaijani letter | Yours, chosen from five sketches |
| Name | Bluffinch. Quick web search found no game with it; trademark and domain not checked | Yours, check trademark and domain before launch |
| Minimum age for public games | 16, one number in `Game::PUBLIC_MIN_AGE` | My default, covers the highest EU age for consent. Yours to confirm |
| Hosting | The shared CentOS server behind Cloudflare, on its storage volume: nginx, a PHP-FPM pool, Reverb as a systemd service, cron. Pushes to main deploy through GitHub Actions | Yours |
| Error tracking | Log files only, kept 14 days | Yours |
| Reports | Deleted after 30 days if nobody reviews them | Yours |
| Load target | 20 rooms of 12 at once | Yours |

## 8. Risks

- **Empty public queue.** At launch few people are online at once, and two languages split them further. Invite links are
  the fallback. Labelled practice bots are an option if the queue stays empty.
- **Abuse in public games.** Word lists miss things, so reports must be reviewed regularly.
- **Dull questions sink the game.** Playtest early, drop any question that gets no laughs.
- **Wrong facts.** No source, no entry.
- **Repeats.** A 30-question pack covers two 12-round games. Regular public players will need more than 120 per language.

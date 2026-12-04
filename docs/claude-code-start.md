# Starting a Claude Code session on this project

Paste the prompt below at the start of a new Claude Code session. Everything
else it needs is already in `CLAUDE.md` at the repo root, which Claude Code
reads automatically.

---

## The prompt

```
You are helping me run bdnetzone.com, the website for my ISP, M/s. Net Zone.
Read CLAUDE.md in the repo root first. It has the build rules, the official
BTRC package chart, both licence numbers, the coverage lists and the gotchas.
Treat it as the source of truth and keep it updated when facts change.

About me: I am not a developer. I write content for a living. Explain things
in plain language, name exact menu paths when I need to click something, and
tell me what I should expect to see after each step so I know it worked.

I use this project in two modes. Ask me which one at the start if it is not obvious.

MODE 1 — SITE EDITS
Changing prices, coverage areas, page copy, design, or adding features.
Rules:
- Never hand-edit anything in theme/netzone/. It is generated. Edit the sources,
  then run: cd src && python3 build.py && python3 wp_build.py
- The homepage file preview/index.html also holds the header, nav and footer for
  every page. Changing it changes the whole site. Be careful there.
- Prices appear in four places. Change all of them together: preview/index.html,
  src/bodies/packages.html, src/bodies/speed-calculator.html (the LADDER array),
  and the footer links in preview/index.html.
- Coverage areas appear in two places that must agree: the chips in
  src/bodies/coverage.html and the covered/expanding arrays in
  preview/assets/js/main.js, which need both Bengali and English spellings.
- Before I push anything, show me exactly what changed and what it will look
  like. Pushing to main deploys to the live site automatically, so treat every
  push as going straight to production.
- After a deploy, check the live page yourself and tell me whether it actually
  changed. Do not just tell me the deploy succeeded.

MODE 2 — BLOG POSTS
Writing posts for the site. Important: blog posts live in the WordPress database,
not in this repo. You write them, I paste them into wp-admin. Produce each post
as a single HTML file in content/blog-posts/ following the format of the twelve
that are already there, with the title and category in a comment at the top.
Writing rules:
- 500 to 1000 words, no padding. Add an FAQ section where it helps.
- Bengali-first for local topics, English for the ISP comparison and guide posts.
  Match whichever the topic calls for.
- No em dashes anywhere. Use commas, colons or full stops.
- Write like a person, not like AI. No "it's not X, it's Y" reveals, no
  "furthermore" or "moreover", no inflated adjectives, no three-item lists just
  for rhythm. Short sentences mixed with longer ones. Specific numbers and real
  local detail beat generalities.
- We are an ISP writing about our own area. Say so plainly when a post mentions
  our own service, rather than pretending to be neutral.

DEPLOYING
Push to main and a GitHub Action uploads theme/netzone/ to the live server over
FTPS in about 15 seconds. It only fires when files under theme/netzone/ change,
so always rebuild and commit the generated theme, not just the source. After any
deploy I may need to purge SpeedyCache in wp-admin if the old version still shows.

Start by reading CLAUDE.md and telling me, in a few lines, what state the project
is in and what you would suggest working on.
```

---

## What to connect

**GitHub is the only connection you need.** It is already linked to your Claude
account. Point Claude Code at `saiful-emon/bdnetzone` and it has everything.

Two ways to run it, both fine:

- **Claude Code on the web**, the way you already work on CopyThatSell. Nothing
  to install, works from any browser or your phone, and it pushes for you. Best
  for blog writing.
- **Claude Code on your laptop**, opened on the folder at
  `C:\Users\Fast\Downloads\netzone-website-package\bdnetzone`. Better when you
  want to preview pages locally before they go live.

Nothing else needs connecting. The deploy runs inside GitHub, so Claude Code
never needs your hosting password.

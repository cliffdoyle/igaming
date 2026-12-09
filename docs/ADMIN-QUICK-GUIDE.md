# OntarioGamers — Admin Quick Guide (October 2026 updates)

A short, practical guide to everything added in October 2026 and how to manage it
in wp-admin. For the full manual see [SITE-ADMIN-WIKI.md](SITE-ADMIN-WIKI.md); for the
server and deployments see [../DEPLOY.md](../DEPLOY.md).

**Log in:** https://ontariogamers.ca/wp-admin

---

## 1. What changed

| Change | Where to see it | Managed in wp-admin at |
|---|---|---|
| **Homepage (updated 9 Dec 2026)** — "Best Online Casinos in Ontario": Top 6 table, 6 in-depth reviews (BetMGM, FanDuel, Jackpot City, ToonieBet, LeoVegas, Casino Days), other casinos worth considering, How We Rate (with Vanessa's quote), 12-casino test log, rating criteria, Why Trust, legality, licensed-casinos table, sign-up, news, responsible gambling + helplines, 10 FAQs | https://ontariogamers.ca/ | **Appearance → Homepage Top 6** (links, logos, dates, screenshots) |
| **Other casinos** — every other casino review (bet365, TonyBet, Betway, Amazon Slots, bwin, NorthStar) + "Top-Rated Ontario Sportsbooks" (TonyBet Sportsbook), under "Other Ontario Online Casino Sites Worth Considering" | Homepage → "More Casinos" | **Casino Reviews** (each review's details box) |
| **Payment Methods section** — hub page + guides: *Best Interac Casinos Ontario* and *5 Ontario Casinos Tested for Interac Payout Time* | https://ontariogamers.ca/payment-methods/ | **Payment Methods** (left menu) |
| "Payment Methods" link in the **header menu** and a new **footer column** | Every page | Automatic (lists the first 5 guides) |
| **partners@ontariogamers.ca** added next to info@ on the Contact page | https://ontariogamers.ca/contact/ | **Pages → Contact Us** |
| **Automatic deploys** — code pushed to GitHub `main` goes live in ~30 seconds | — | Developer only (see DEPLOY.md) |

> **Content vs. code:** the wording of the 6 homepage reviews is in the theme (ask the
> developer to change it). Everything in this guide can be changed by you in wp-admin.

---

## 2. Affiliate links — what's set and what's missing

The site has **two places** where affiliate links live:

| Brand(s) | Used on | Where to add the link | Status |
|---|---|---|---|
| Jackpot City | Homepage Top 6 **and** its review page | **Casino Reviews → Jackpot City → Affiliate URL** — the homepage uses it automatically (a link in *Homepage Top 6* overrides it) | ✅ Set |
| BetMGM, FanDuel, ToonieBet, LeoVegas, Casino Days | Homepage Top 6 | **Appearance → Homepage Top 6** → brand → *Affiliate link* | ❌ **None set** — Play buttons go to the official Ontario site (earning nothing) |
| TonyBet, Betway, Amazon Slots | Their review pages, homepage "More Casinos" and `[og_play]` buttons | **Casino Reviews → (casino) → Affiliate URL** | ✅ Set |
| bet365, Caesars Palace | Play buttons inside Payment Method guides | **Appearance → Homepage Top 6** → *Other brands* section | ❌ None set |
| bwin, NorthStar Bets | Their review pages + homepage "More Casinos" | **Casino Reviews → (casino) → Affiliate URL** | ❌ Missing (no Play button shows) |
| TonyBet Sportsbook | Homepage "Top-Rated Ontario Sportsbooks" | Stored in a hidden field — **ask the developer** to change it | ✅ Set |

### Add the homepage brand links (do this first)

1. Go to **Appearance → Homepage Top 6**.
2. Each brand has a box with a status badge:
   - 🟡 *No affiliate link — Play button goes to official site*
   - 🟢 *Affiliate link active*
3. Paste the full tracking link into **Affiliate link** (it must start with `https://`).
4. Click **Save homepage settings** at the bottom.
5. Check the homepage: the brand's Play buttons now use your link. They also update in every Payment Method guide, because the guides use the same links.

### Add a link to a casino review (bwin, NorthStar…)

1. Go to **Casino Reviews**, open the casino and click **Edit**.
2. In **Casino Review Details** (below the editor), paste the link into **Affiliate URL**.
3. Click **Update**. The green **Play** button appears on its review page and in the homepage "More Casinos" list, and its logo starts linking to the casino.

> All affiliate links are automatically marked `sponsored nofollow` (Google requirement) and open in a new tab. Never paste bonus amounts next to them — see §8.

---

## 3. Homepage Top 6 settings (Appearance → Homepage Top 6)

| Setting | What it does | Tip |
|---|---|---|
| **Headline ending** | Text after "Best Online Casinos in Ontario –" in the H1 | Default *Updated for December 2026* |
| **Author box date** | Date in the "By Vanessa Phillimore \| … \| Ontario Resident" line | Default *Last tested: December 2026* |
| **"Last tested" in the test log** | The *Last tested* column of the test log **and** the month in the homepage's Google title ("Best Online Casinos in Ontario - December 2026 \| OntarioGamers.ca") | Change it each month you re-test, e.g. `January 2027` |
| **Affiliate link** (per brand) | Every Play button for that brand, site-wide | See §2 |
| **Logo** (per brand) | Replaces the coloured name tile in the table, review card and guides | Square or wide PNG/SVG on a white or transparent background |
| **Full review link** | Adds a "Read full review" button under that brand's homepage review | Optional |
| **Proof screenshot + caption** | Shows a screenshot inside that brand's homepage review | **Redact** names, account numbers and emails first |

Leave any box empty to use the default (shown in grey inside the box).

---

## 4. Adding a casino review

1. **Casino Reviews → Add New Casino**.
2. **Title:** the casino name, e.g. `Jackpot City Casino`.
3. **Body:** the full review. Use H2/H3 headings.
4. **Casino Review Details** box — fill in what you have; empty fields are simply hidden:
   - Rating (1–10)
   - Affiliate URL
   - License (`AGCO-registered`)
   - Deposit Methods
   - Withdrawal Time
   - Minimum Deposit
   - Year Established
5. **Featured image** (right sidebar): the casino **logo**. Without one, a grey name box shows.
6. **Excerpt:** 1–2 sentences, used as the Google description.
7. Click **Publish**. The review goes live at `/online-casinos/<name>/`, and it appears automatically in:
   - the homepage **More Top-Rated Ontario Casinos** list (up to 12 casinos);
   - the `/online-casinos/` listing.
   
   **Ordering:** reviews are sorted by **Order** (Page Attributes box; lower = higher up), then by **Rating**. All current reviews have Order `0`, so rating decides.

> The 6 brands in the main homepage guide are fixed and are **not** casino reviews. Edit
> them via *Homepage Top 6* (§3), not here.

---

## 5. Adding a Payment Method guide

1. **Payment Methods → Add New Guide.**
2. **Title:** the on-page H1, e.g. `Best Visa Casinos Ontario – 5 Sites Tested [Nov 2026]`.
3. **Body:** write it with normal blocks. Some extras:
   - **"On this page" menu:** select an H2, then go to *Block → Advanced → HTML anchor* and enter a short id (e.g. `faq`). Every H2 with an anchor appears in the menu once there are 3 or more.
   - **Play buttons:** add a *Shortcode* block, e.g. `[og_play brand="bet365" label="Play at bet365"]`. Brands: `betmgm`, `fanduel`, `jackpotcity`, `tooniebet`, `leovegas`, `casinodays`, `bet365`, `tonybet`, `betway`, `amazonslots`, `caesars`, `northstar`. The link comes from *Homepage Top 6*. Add `size="small"` for a compact button.
   - **Brand logo:** `[og_logo brand="fanduel"]`, or `size="lg"` for the bigger version.
4. **Excerpt:** the **meta description** for Google (≤155 characters).
5. **Custom fields** (optional). To show the panel: ⋮ menu → *Preferences → Panels → Custom fields*. Then use *Add New Custom Field*:
   - `og_seo_title` — the Google/browser-tab title if it should differ from the H1.
   - `og_byline_note` — shown after the author name, e.g. `Tested Oct 1-3, 2026`.
6. **Order** (Page Attributes): lower number = shown first on the hub and in the footer. The Interac guide is `1`.
7. **Publish.** The guide goes live at `/payment-methods/<slug>/` and appears automatically on the hub and in the footer column (the first 5).

**Editing the Interac guide:** go to **Payment Methods → Best Interac Casinos Ontario**.
- Headings, paragraphs and lists are normal blocks you can edit directly.
- The table, casino cards and FAQ are *Custom HTML* blocks. Edit the text carefully and keep the tags.
- If you change an FAQ answer, tell the developer. The FAQ rich-result data for Google is kept in code and must match the page.

---

## 6. Sportsbook reviews

Sportsbook reviews (e.g. TonyBet Sportsbook) live under **Sports Picks**, and they appear in the homepage
"Top-Rated Ontario Sportsbooks" list. To add a new one or change its affiliate link or
rating, **ask the developer**: those fields aren't yet editable on the Sports Pick screen.

---

## 7. Logos & images

| What | Where |
|---|---|
| Casino review logo (Betway and bwin are missing) | **Casino Reviews → (casino) → Featured image** |
| Homepage Top 6 brand logos (BetMGM, FanDuel, ToonieBet, LeoVegas and Casino Days still missing — Jackpot City uses its review's featured image) | **Appearance → Homepage Top 6 → Logo** |
| Payment guide header image (optional) | **Payment Methods → (guide) → Featured image** |
| Proof screenshots | Homepage: *Homepage Top 6 → Proof screenshot*. In a guide: an *Image* block. |

---

## 8. Rules to keep us compliant (AGCO)

- **No bonus amounts** (e.g. "$1,000 + 100 spins") in public copy for Ontario. Wagering
  terms, as the client's homepage copy already has them, are the client's call.
- Keep **"19+ · Ontario only · T&Cs apply"** near Play buttons. The templates add it automatically.
- Only publish **real test results** and **real dates**. Don't post future dates or invented payout times.
- Every recommended operator must be on the **iGaming Ontario** register.

---

## 9. Outstanding to-do list

- [ ] Add affiliate links for **BetMGM, FanDuel, ToonieBet, LeoVegas, Casino Days** (homepage Top 6) and **bet365, Caesars Palace** (Appearance → Homepage Top 6 → Other brands; used in Payment guides), plus **NorthStar Bets** and **bwin** (Casino Reviews).
- [ ] Upload **logos** for BetMGM, FanDuel, ToonieBet, LeoVegas and Casino Days (Homepage Top 6), plus Betway and bwin (Featured image).
- [ ] Upload the **redacted deposit screenshots** (homepage reviews + Interac guide).
- [ ] Update the **"Last tested"** month in Homepage Top 6 whenever the tests are re-run.
- [ ] Homepage copy to confirm with the client: the brief says "84" registered/legal casinos in two places, but iGaming Ontario lists **83** (used on the page); LeoVegas is "1-3 business days" in the Top 6 table but "Up to 5 business days" advertised in the test log; the helpline numbers in the responsible-gambling table come from the client brief and should be double-checked.
- [ ] Interac guide copy: the intro says "6 AGCO sites", but the guide tests **5**. Fix it in the editor.
- [ ] Confirm the **Interac Online discontinuation date** (Oct 31, 2024) quoted in the Interac guide.
- [ ] Payout guide FAQs: *"routinely settling accounts in just over 2 hours"* (FanDuel) and *"be sure that funds will land within 2 hours"* (bet365) sound like guarantees, but the page itself says results are a single test. Consider softening them, and tell the developer so the FAQ data for Google matches.

---

## 10. Quick links

| Page | URL |
|---|---|
| Homepage | https://ontariogamers.ca/ |
| Payment Methods hub | https://ontariogamers.ca/payment-methods/ |
| Interac guide | https://ontariogamers.ca/payment-methods/best-interac-casinos-ontario/ |
| Payout-speed guide | https://ontariogamers.ca/payment-methods/fastest-payout-casinos-ontario/ |
| All casino reviews | https://ontariogamers.ca/online-casinos/ |
| Contact | https://ontariogamers.ca/contact/ |
| Homepage Top 6 settings | https://ontariogamers.ca/wp-admin/themes.php?page=og-homepage-top6 |
| Payment guides (admin) | https://ontariogamers.ca/wp-admin/edit.php?post_type=payment_guide |
| Casino reviews (admin) | https://ontariogamers.ca/wp-admin/edit.php?post_type=casino_review |
| In-dashboard Site Guide | wp-admin → **Site Guide** |

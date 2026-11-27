# GitHub backlink — setup (Roman Urdu)

Maqsad: GitHub (bohot high-authority domain) par **asli, kaam ki** page jo
save-froms.net ko link kare. 2 cheezein banani hain. Dono free, 10 minute ka kaam.

> ⚠️ Account banana / login karna / 2FA code — ye aapko khud karna hai. Main
> (Claude) ye nahi kar sakta. Baaqi saara content yahan ready hai, bas push karna hai.

---

## Hissa 1 — Guides page (GitHub Pages) — ye zyada taqatwar hai

Ye ek asli page hai (`index.html`) jo save-froms.net ko dofollow link deta hai, aur
khud bhi Google me index hota hai.

1. github.com par login karo → **New repository**.
2. Naam rakho: **`save-froms-guides`** → Public → Create.
3. Apne computer par terminal me ye chalao (ek-ek line):

```bash
cd "/Users/mac/Downloads/save from /github-backlink"
git init
git add index.html README.md
git commit -m "Add Save-Froms public video download guides"
git branch -M main
git remote add origin https://github.com/FarhanQayyum/save-froms-guides.git
git push -u origin main
```

4. Repo khulega → **Settings** → **Pages** → "Source" me **Branch: `main`**,
   folder **`/ (root)`** → **Save**.
5. 1–2 minute baad page live: **https://farhanqayyum.github.io/save-froms-guides/**
6. Ye URL Bing IndexNow me bhi daal do (taake jaldi crawl ho) — mujhe de do, main
   submit kar dunga, ya aap GSC/Bing me request kar lo.

> Agar aapka GitHub username `FarhanQayyum` nahi hai, to upar `FarhanQayyum` ko apne
> asli username se badal do (repo URL aur Pages URL dono me).

---

## Hissa 2 — Profile README (aasan, 2 minute)

1. **New repository** → naam **bilkul aapke username jaisa**: `FarhanQayyum`
   (Public, "Add a README" tick kar sakte ho).
2. Us repo ke `README.md` me `profile-README.md` wala content paste kar do
   (yahin folder me maujood hai).
3. Commit. Ab aapke GitHub profile ke upar Save-Froms ka link dikhega.

---

## Baad me (optional, high value)
- `index.html` me jo guides linked hain, wahi content thoda b:
  **Medium** ya **Dev.to** par ek article bana kar bhi link kar sakte ho
  (kit me iska zikr hai). Bolo to main article draft de doon.
- Har jagah anchor text alag rakho; `savefrom` / `save from` **mat** likho —
  hamari pehchaan hamesha **Save-Froms** (hyphen ke saath).

**Yaad rahe:** ye asli, kaam ki pages hain — spam nahi. Isi liye safe hain aur
Google ko site discover karne me madad dengi.

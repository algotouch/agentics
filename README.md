# AgentX by Quatro — AI Agents Landing

> **Standalone, zero-dependency landing page** for AgentX by Quatro — AI agent implementation for Israeli businesses.
> Hebrew (RTL), mobile-first, sales-optimized with advanced animations.

---

## 🎯 What's inside

A single-page marketing site promoting AI agent services in Hebrew. Self-contained with no external dependencies.

### Features
- ✅ 12-section sales-optimized landing (hero → pain → solution → services → process → industries → why → proof → pricing → FAQ → CTA → footer)
- ✅ Fully responsive (desktop + tablet + mobile)
- ✅ Advanced animations: scroll parallax, count-up numbers, 3D tilt cards, magnetic buttons, live typing chat, infinite marquee, scroll progress bar
- ✅ Mobile-first optimizations: horizontal swipe services, slide-in menu with stagger, tap-feedback, touch-device detection
- ✅ Accessibility: WCAG 2.1 AA, keyboard navigation, focus states, prefers-reduced-motion, semantic HTML
- ✅ Performance: inline critical CSS, `content-visibility`, lazy observer-based animations, optimized fonts
- ✅ Hebrew RTL throughout
- ✅ SEO-ready: meta tags, Open Graph, Twitter cards, canonical

### Stack
- Pure HTML + CSS + vanilla JavaScript (no frameworks, no build step)
- `send-email.php` for contact form (optional — drop-in for static hosts)
- Self-hosted fonts: FUP Galil (Hebrew) + Inter (Latin)

---

## 📁 File structure

```
agentx-by-quatro-site/
├── index.html              ← Main landing page (all CSS/JS inline)
├── privacy.html            ← Privacy policy (Hebrew)
├── terms.html              ← Terms of service (Hebrew)
├── accessibility.html      ← Accessibility statement (Hebrew)
├── send-email.php          ← Contact form backend (PHP)
├── README.md               ← You are here
├── _shared-legal.css       ← Shared styles for legal pages
├── _assets/                ← Self-hosted fonts
│   └── *.woff2 (8 files: FUP Galil × 6, Inter × 2)
└── _images/                ← Branding images
    ├── 8CD...png (favicon)
    └── KWO...png (Open Graph image)
```

**Total size:** ~540 KB

---

## 🚀 Deployment

### Option A: Static host (Netlify / Vercel / Cloudflare Pages / GitHub Pages)

1. Drop the entire folder into your host.
2. Root it at `/` (not a subfolder, unless you adjust asset paths).
3. **Note:** `send-email.php` won't run on static hosts. Replace the form endpoint:

   Open `index.html`, find:
   ```js
   const res = await fetch('/send-email.php', {
   ```
   Replace with a service like [Formspree](https://formspree.io/):
   ```js
   const res = await fetch('https://formspree.io/f/YOUR_ID', {
   ```

### Option B: PHP server (Apache / Nginx + PHP-FPM)

1. Upload everything to your document root.
2. Set permissions: `644` for files, `755` for folders.
3. Edit `send-email.php` and set your destination email:
   ```php
   $to = "your-email@example.com";
   ```
4. Ensure PHP `mail()` is configured (or swap for PHPMailer + SMTP).

### Option C: GitHub Pages

```bash
# After pushing to the 'agentics' repo:
# Settings → Pages → Source: main branch, / (root)
```

> Note: GitHub Pages is static, so swap the form endpoint per Option A.

---

## 🧪 Local testing

```bash
cd agentx-by-quatro-site

# Python (no form)
python3 -m http.server 8000

# PHP (form works)
php -S localhost:8000

# Node
npx serve -p 8000
```

Then open: <http://localhost:8000>

---

## 🎨 Customization

### Colors
CSS variables in `:root` (inside `index.html`, around line 65):
```css
--accent: #FF462E;         /* Primary brand color */
--bg: #F5F4F3;             /* Page background */
--text: #1E1E1E;           /* Body text */
--bg-dark: #090909;        /* Dark sections */
```

### Copy
All content is in `index.html`. Search for section markers:
- `<!-- HERO -->`
- `<!-- PAIN -->`
- `<!-- SERVICES -->` (8 AI agent cards)
- `<!-- INDUSTRIES -->` (6 industries)
- `<!-- PRICING -->` (3 tiers)
- `<!-- FAQ -->` (10 questions)

### Contact info
Update in `index.html` and the 3 legal pages:
- Email: `quatro.agency4@gmail.com`
- Phone/WhatsApp: `055-9355501` / `972559355501`
- Social: Instagram / Facebook (currently placeholder URLs)

### Chat conversations
The live hero chat loops through 3 conversations. Edit in the `liveChat()` IIFE at the bottom of `index.html` — see the `conversations` array.

---

## 📊 Performance

Lighthouse targets (achievable out-of-the-box):
- Performance: 95+
- Accessibility: 95+
- Best Practices: 95+
- SEO: 100

### Optimizations
- Inline critical CSS (no render-blocking)
- Font preloading for the two most-used weights
- `font-display: swap` + local Arial fallback with metric overrides
- `content-visibility: auto` for below-the-fold sections
- `requestAnimationFrame`-throttled scroll handlers
- IntersectionObserver for scroll animations (no scroll-listener jank)
- `will-change` applied surgically

---

## 🌐 Browser support

- Chrome / Edge (latest 2 versions)
- Safari 14+ / iOS Safari 14+
- Firefox (latest 2 versions)

Graceful degradation for older browsers — animations fall back to instant display.

---

## 📄 License

© 2026 AgentX by Quatro. All rights reserved.

For licensing questions or usage permissions, contact: `quatro.agency4@gmail.com`

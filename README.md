# GrabDrinks website

Static, dependency-free drinks-delivery site: menu with categories & search, cart (saved in the browser), 21+ age gate, and checkout that sends the full order to WhatsApp.

## Run locally
```bash
python3 -m http.server 8080
```
Open http://localhost:8080

## Customize
- **WhatsApp number, min order, delivery fee:** `products.js` → `GD_CONFIG`
- **Menu items & prices (IDR):** `products.js` → `GD_PRODUCTS`
- **Delivery areas, FAQ, hours, copy:** `index.html`
- **Colors:** `styles.css` → `:root` variables

## Deploy
Any static host works — Netlify, Vercel, Cloudflare Pages or GitHub Pages. Just upload the folder; no build step.

(function () {
  "use strict";
  const CFG = window.GD_CONFIG;
  const PRODUCTS = window.GD_PRODUCTS;
  const $ = (s) => document.querySelector(s);
  const fmt = (n) => "Rp" + n.toLocaleString("id-ID");
  const store = {
    get(k, d) { try { const v = localStorage.getItem(k); return v ? JSON.parse(v) : d; } catch { return d; } },
    set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch {} },
  };
  const waLink = (text) => `https://wa.me/${CFG.whatsapp}${text ? "?text=" + encodeURIComponent(text) : ""}`;

  /* ---------- Age gate ---------- */
  const gate = $("#ageGate");
  if (!store.get("gd_age_ok", false)) { gate.hidden = false; document.body.classList.add("locked"); }
  $("#ageYes").onclick = () => { store.set("gd_age_ok", true); gate.hidden = true; document.body.classList.remove("locked"); };
  $("#ageNo").onclick = () => { location.href = "https://www.google.com"; };

  /* ---------- Nav ---------- */
  const toggle = $("#menuToggle"), links = $("#navLinks");
  toggle.onclick = () => { const o = links.classList.toggle("open"); toggle.setAttribute("aria-expanded", o); };
  links.querySelectorAll("a").forEach((a) => a.addEventListener("click", () => links.classList.remove("open")));
  document.querySelectorAll(".js-wa").forEach((a) => {
    a.href = waLink("Hi GrabDrinks! I'd like to order.");
    a.target = "_blank"; a.rel = "noopener";
  });
  $("#year").textContent = new Date().getFullYear();

  /* ---------- Menu ---------- */
  const cats = ["All", ...new Set(PRODUCTS.map((p) => p.cat))];
  let activeCat = "All", query = "";
  const tabs = $("#categoryTabs");
  tabs.innerHTML = cats.map((c) => `<button class="tab" role="tab" data-cat="${c}" aria-selected="${c === "All"}">${c}</button>`).join("");
  tabs.addEventListener("click", (e) => {
    const b = e.target.closest(".tab"); if (!b) return;
    activeCat = b.dataset.cat;
    tabs.querySelectorAll(".tab").forEach((t) => t.setAttribute("aria-selected", t === b));
    renderGrid();
  });
  $("#search").addEventListener("input", (e) => { query = e.target.value.trim().toLowerCase(); renderGrid(); });

  function renderGrid() {
    const list = PRODUCTS.filter((p) =>
      (activeCat === "All" || p.cat === activeCat) &&
      (!query || (p.name + " " + p.cat).toLowerCase().includes(query)));
    $("#productGrid").innerHTML = list.map((p) => `
      <article class="card">
        <div class="card-img" aria-hidden="true">${p.emoji}</div>
        <span class="card-cat">${p.cat}</span>
        <h3>${p.name}</h3>
        <div class="size">${p.size}</div>
        <div class="card-foot">
          <span class="price">${fmt(p.price)}</span>
          <button class="add" data-id="${p.id}">+ Add</button>
        </div>
      </article>`).join("");
    $("#emptyState").hidden = list.length > 0;
  }
  $("#productGrid").addEventListener("click", (e) => {
    const b = e.target.closest(".add"); if (!b) return;
    addToCart(b.dataset.id);
  });

  /* ---------- Cart ---------- */
  let cart = store.get("gd_cart", {});
  const byId = Object.fromEntries(PRODUCTS.map((p) => [p.id, p]));
  Object.keys(cart).forEach((id) => { if (!byId[id]) delete cart[id]; });

  function addToCart(id) {
    cart[id] = (cart[id] || 0) + 1;
    save(); toast(`Added ${byId[id].name}`);
    const c = $("#cartCount"); c.classList.remove("bump"); void c.offsetWidth; c.classList.add("bump");
  }
  function setQty(id, q) { if (q <= 0) delete cart[id]; else cart[id] = q; save(); }
  function save() { store.set("gd_cart", cart); renderCart(); }

  function totals() {
    const subtotal = Object.entries(cart).reduce((s, [id, q]) => s + byId[id].price * q, 0);
    const delivery = subtotal === 0 || subtotal >= CFG.freeDeliveryOver ? 0 : CFG.deliveryFee;
    return { subtotal, delivery, total: subtotal + delivery };
  }

  function renderCart() {
    const entries = Object.entries(cart);
    $("#cartCount").textContent = entries.reduce((s, [, q]) => s + q, 0);
    $("#cartItems").innerHTML = entries.length ? entries.map(([id, q]) => {
      const p = byId[id];
      return `<div class="cart-item">
        <div class="ci-emoji">${p.emoji}</div>
        <div class="ci-info"><div class="ci-name">${p.name}</div><div class="ci-price">${fmt(p.price)} · ${p.size}</div></div>
        <div class="qty"><button data-id="${id}" data-d="-1" aria-label="Decrease">−</button><span>${q}</span><button data-id="${id}" data-d="1" aria-label="Increase">+</button></div>
      </div>`;
    }).join("") : `<div class="cart-empty">Your cart is empty.<br>Add some drinks 🍻</div>`;

    const t = totals();
    $("#subtotal").textContent = fmt(t.subtotal);
    $("#delivery").textContent = t.delivery ? fmt(t.delivery) : (t.subtotal ? "Free" : fmt(0));
    $("#total").textContent = fmt(t.total);
    const short = CFG.minOrder - t.subtotal;
    let note = "";
    if (t.subtotal && short > 0) note = `Add ${fmt(short)} more to reach the minimum order.`;
    else if (t.subtotal && t.delivery) note = `Add ${fmt(CFG.freeDeliveryOver - t.subtotal)} more for free delivery.`;
    $("#minNote").textContent = note;
    $("#checkoutBtn").disabled = !t.subtotal || short > 0;
  }
  $("#cartItems").addEventListener("click", (e) => {
    const b = e.target.closest("button[data-id]"); if (!b) return;
    setQty(b.dataset.id, (cart[b.dataset.id] || 0) + Number(b.dataset.d));
  });

  /* ---------- Drawer ---------- */
  const drawer = $("#drawer"), overlay = $("#overlay");
  function openCart() { drawer.classList.add("open"); drawer.setAttribute("aria-hidden", "false"); overlay.hidden = false; document.body.classList.add("locked"); }
  function closeCart() { drawer.classList.remove("open"); drawer.setAttribute("aria-hidden", "true"); overlay.hidden = true; document.body.classList.remove("locked"); }
  $("#cartOpen").onclick = openCart; $("#cartClose").onclick = closeCart; overlay.onclick = closeCart;
  document.addEventListener("keydown", (e) => { if (e.key === "Escape") closeCart(); });

  /* ---------- Checkout ---------- */
  $("#checkoutForm").addEventListener("submit", (e) => {
    e.preventDefault();
    const f = new FormData(e.target), t = totals();
    const lines = Object.entries(cart).map(([id, q]) => `• ${q}× ${byId[id].name} (${byId[id].size}) — ${fmt(byId[id].price * q)}`);
    const msg = [
      "🍻 *New GrabDrinks order*", "", ...lines, "",
      `Subtotal: ${fmt(t.subtotal)}`,
      `Delivery: ${t.delivery ? fmt(t.delivery) : "Free"}`,
      `*Total: ${fmt(t.total)}*`, "",
      `Name: ${f.get("name")}`,
      `Address: ${f.get("address")}`,
      `Payment: ${f.get("payment")}`,
      f.get("notes") ? `Notes: ${f.get("notes")}` : "",
      "", "I confirm I am 21+.",
    ].filter((l, i, a) => !(l === "" && a[i - 1] === "")).join("\n");
    window.open(waLink(msg), "_blank", "noopener");
    cart = {}; save(); e.target.reset(); closeCart();
    toast("Order sent to WhatsApp ✅");
  });

  /* ---------- Toast ---------- */
  let tt;
  function toast(m) { const el = $("#toast"); el.textContent = m; el.classList.add("show"); clearTimeout(tt); tt = setTimeout(() => el.classList.remove("show"), 1800); }

  renderGrid(); renderCart();
})();

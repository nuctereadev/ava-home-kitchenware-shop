(function () {
  "use strict";

  var cfg = window.AVA || {};
  var fa = function (n) { return String(n).replace(/\d/g, function (d) { return "۰۱۲۳۴۵۶۷۸۹"[d]; }); };
  function ic(name, cls) { return '<svg class="ic ' + (cls || "") + '" aria-hidden="true"><use href="#i-' + name + '"/></svg>'; }
  function csrf() { var m = document.querySelector('meta[name="csrf-token"]'); return m ? m.content : ""; }

  var toastEl = document.getElementById("toast"), toastT;
  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastT);
    toastT = setTimeout(function () { toastEl.classList.remove("show"); }, 2600);
  }

  /* ---------- cart ---------- */
  var cart = Number(cfg.cartCount || 0);
  function renderCart() {
    ["cartBadge", "bbBadge", "mBadge"].forEach(function (id) {
      var el = document.getElementById(id);
      if (!el) return;
      el.textContent = fa(cart);
      el.style.display = cart > 0 ? "grid" : "none";
    });
  }

  document.addEventListener("click", function (e) {
    var btn = e.target.closest(".add, .btn-add-lg");
    if (btn) {
      e.preventDefault();
      if (btn.disabled || !btn.dataset.url) return;
      btn.disabled = true;
      fetch(btn.dataset.url, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": csrf(), "Accept": "application/json", "Content-Type": "application/json" },
        body: JSON.stringify({ qty: 1 })
      })
        .then(function (r) { if (!r.ok) throw new Error("bad"); return r.json(); })
        .then(function (data) {
          cart = Number(data.count || cart + 1);
          renderCart();
          btn.classList.add("added");
          if (btn.classList.contains("btn-add-lg")) {
            var old = btn.textContent;
            btn.textContent = "به سبد اضافه شد ✓";
            setTimeout(function () { btn.textContent = old; btn.classList.remove("added"); btn.disabled = false; }, 1800);
          } else {
            setTimeout(function () { btn.classList.remove("added"); btn.disabled = false; }, 1600);
          }
          showToast("به سبد خرید اضافه شد (" + fa(cart) + " کالا)");
        })
        .catch(function () {
          btn.disabled = false;
          showToast("افزودن به سبد انجام نشد؛ دوباره امتحان کنید.");
        });
      return;
    }

    var card = e.target.closest(".pcard");
    if (card && e.target.closest(".ph") && card.dataset.href) {
      window.location.href = card.dataset.href;
      return;
    }

    var t = e.target.closest("[data-toast]");
    if (t) showToast(t.dataset.toast);
  });

  /* ---------- countdown ---------- */
  var countBox = document.getElementById("count");
  var cd = document.getElementById("cd"), ch = document.getElementById("ch"), cm = document.getElementById("cm"), cs = document.getElementById("cs");
  if (countBox && cd && ch && cm && cs) {
    var days = parseFloat(countBox.dataset.days) || 2;
    var end = Date.now() + (days * 24 * 3600 + 14 * 3600 + 36 * 60 + 9) * 1000;
    var pad = function (n) { return fa(String(n).padStart(2, "0")); };
    var tick = function () {
      var s = Math.max(0, Math.floor((end - Date.now()) / 1000));
      cd.textContent = pad(Math.floor(s / 86400));
      ch.textContent = pad(Math.floor(s % 86400 / 3600));
      cm.textContent = pad(Math.floor(s % 3600 / 60));
      cs.textContent = pad(s % 60);
    };
    tick();
    setInterval(tick, 1000);
  }

  /* ---------- sliders: prev/next + counter + tappable dots (mobile) ---------- */
  function refreshSlider(sl) {
    if (!sl) return;
    var ui = sl.parentElement.querySelector("[data-ui]");
    if (!ui) return;
    var n = sl.children.length;
    if (n < 1) { ui.innerHTML = ""; return; }
    var dotsHtml = "";
    for (var i = 0; i < n; i++) dotsHtml += '<button type="button" aria-label="رفتن به مورد ' + fa(i + 1) + '"><i></i></button>';
    ui.innerHTML = '<button class="nav" type="button" aria-label="مورد قبلی">' + ic("chev-r") + '</button><span class="cnt"></span>' +
      '<span class="dots">' + dotsHtml + '</span><button class="nav" type="button" aria-label="مورد بعدی">' + ic("chev-l") + '</button>';
    var dots = ui.querySelectorAll(".dots button"), cnt = ui.querySelector(".cnt");
    function step() {
      var gap = parseFloat(getComputedStyle(sl).columnGap) || 12;
      return sl.children[0].offsetWidth + gap;
    }
    function cur() { return Math.max(0, Math.min(n - 1, Math.round(Math.abs(sl.scrollLeft) / step()))); }
    function paint() {
      var j = cur();
      dots.forEach(function (d, k) { d.classList.toggle("on", k === j); });
      cnt.textContent = fa(j + 1) + " از " + fa(n);
    }
    var raf = false;
    sl.onscroll = function () {
      if (!raf) { raf = true; requestAnimationFrame(function () { raf = false; paint(); }); }
    };
    paint();
    ui.querySelectorAll(".nav")[0].onclick = function () { sl.scrollBy({ left: step(), behavior: "smooth" }); };
    ui.querySelectorAll(".nav")[1].onclick = function () { sl.scrollBy({ left: -step(), behavior: "smooth" }); };
    dots.forEach(function (d, k) { d.onclick = function () { sl.scrollTo({ left: -k * step(), behavior: "smooth" }); }; });
  }
  document.querySelectorAll("[data-slider]").forEach(refreshSlider);

  /* ---------- tabs (new products) ---------- */
  var tabs = document.getElementById("tabs");
  if (tabs) {
    tabs.addEventListener("click", function (e) {
      var b = e.target.closest("button");
      if (!b) return;
      tabs.querySelectorAll("button").forEach(function (x) { x.classList.remove("on"); x.setAttribute("aria-selected", "false"); });
      b.classList.add("on");
      b.setAttribute("aria-selected", "true");
      var i = b.dataset.set;
      document.querySelectorAll("#newCards .tab-panel").forEach(function (p) {
        var on = p.dataset.panel === i;
        p.hidden = !on;
        if (on) {
          var sl = p.querySelector("[data-slider]");
          if (sl) sl.scrollTo({ left: 0 });
          refreshSlider(sl);
        }
      });
    });
  }

  /* ---------- drawer ---------- */
  var drawer = document.getElementById("drawer"), burger = document.getElementById("burger");
  function openDrawer(o) {
    if (!drawer) return;
    drawer.classList.toggle("open", o);
    if (burger) burger.setAttribute("aria-expanded", o ? "true" : "false");
    document.body.style.overflow = o ? "hidden" : "";
  }
  if (burger) burger.addEventListener("click", function () { openDrawer(true); });
  var catBtn = document.getElementById("catBtn");
  if (catBtn) catBtn.addEventListener("click", function () { openDrawer(true); });
  var scrim = document.getElementById("scrim");
  if (scrim) scrim.addEventListener("click", function () { openDrawer(false); });
  var drawerX = document.getElementById("drawerX");
  if (drawerX) drawerX.addEventListener("click", function () { openDrawer(false); });
  if (drawer) drawer.querySelectorAll("a").forEach(function (a) { a.addEventListener("click", function () { openDrawer(false); }); });

  /* ---------- search ---------- */
  var searchInp = document.getElementById("searchInp");
  if (searchInp) {
    if (window.innerWidth < 900 && !searchInp.value) searchInp.placeholder = "جستجوی کالا...";
  }

  /* ---------- newsletter ---------- */
  var newsForm = document.getElementById("newsForm");
  if (newsForm) {
    newsForm.addEventListener("submit", function (e) {
      e.preventDefault();
      var emailEl = document.getElementById("newsEmail"), msg = document.getElementById("newsMsg");
      var v = emailEl.value.trim();
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) {
        msg.textContent = "لطفاً یک ایمیل معتبر وارد کنید.";
        return;
      }
      msg.textContent = "";
      fetch(cfg.newsletterUrl || newsForm.action, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": csrf(), "Accept": "application/json" },
        body: new FormData(newsForm)
      })
        .then(function (r) { return r.json().then(function (data) { return { ok: r.ok, data: data }; }); })
        .then(function (result) {
          if (result.ok) {
            msg.textContent = result.data.message || cfg.newsletterSuccess || "ثبت شد.";
            emailEl.value = "";
          } else {
            msg.textContent = (result.data && result.data.errors && result.data.errors.email && result.data.errors.email[0]) || "لطفاً یک ایمیل معتبر وارد کنید.";
          }
        })
        .catch(function () { msg.textContent = "ارسال انجام نشد؛ دوباره امتحان کنید."; });
    });
  }

  document.addEventListener("keydown", function (e) { if (e.key === "Escape") openDrawer(false); });

  renderCart();
})();

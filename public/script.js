/* ==========================================================
   KHÁNH VÂN WEDDING DECOR — INTERACTIVE SCRIPT
   ========================================================== */

document.addEventListener("DOMContentLoaded", () => {
  applyCmsOverrides();
  initGrandIntro();
  initPetals();
  initMobileMenu();
  initHeroSlider();
  initCollectionStage();
  initLoveQuotes();
  initLightbox();
  initBookingForm();
  initScrollReveal();
  initAlbumFilters();
  initFaqAccordion();
  initCatalogPage();
  initSoftWeddingMusic();
  initCountdownAndBackTop();
  initProductDetailPage();
  initScrollSpy();
});

window.kvReinitPage = function () {
  initHeroSlider();
  initCollectionStage();
  initLoveQuotes();
  initBookingForm();
  initScrollReveal();
  initAlbumFilters();
  initFaqAccordion();
  initCatalogPage();
  initCountdownAndBackTop();
  initProductDetailPage();
  initScrollSpy();
};

/* Live CMS Overrides from private admin (kv-quan-tri.html) */
function applyCmsOverrides() {
  let cms;
  try {
    const raw = localStorage.getItem("kv_cms_data_v1");
    if (!raw) return;
    cms = JSON.parse(raw);
  } catch {
    return;
  }

  const c = cms?.content;
  if (c) {
    const setText = (sel, val) => {
      const el = document.querySelector(sel);
      if (el && val) el.textContent = val;
    };
    setText(".hero-kicker", c.heroKicker);
    if (c.heroTitle) {
      const h1 = document.querySelector(".hero-title");
      if (h1) h1.innerHTML = `${c.heroTitle}<span>${c.heroScript || "Wedding Decor"}</span>`;
    }
    setText(".hero-lead", c.heroLead);
    setText(".vow-quote", c.vowQuote);
    setText(".scrapbook-script", c.albumSub);
    if (c.albumTitle) {
      const ah = document.querySelector("#filmstrip .section-heading");
      if (ah) ah.textContent = c.albumTitle;
    }
    if (c.servicesTitle) {
      const sh = document.querySelector("#dich-vu .section-heading");
      if (sh) sh.textContent = c.servicesTitle;
    }
    if (c.mosaicTitle) {
      const mh = document.querySelector("#anh-dep .section-heading");
      if (mh) mh.textContent = c.mosaicTitle;
    }
    if (c.phone) {
      const clean = c.phone.replace(/\s+/g, "");
      document.querySelectorAll('a[href^="tel:"]').forEach((a) => {
        a.href = `tel:${clean}`;
        if (a.querySelector("strong")) a.querySelector("strong").textContent = c.phone;
        else if (a.querySelector("span")) a.querySelector("span").textContent = c.phone;
        else a.textContent = c.phone;
      });
    }
    if (c.messenger) {
      document.querySelectorAll('a[href*="m.me/"]').forEach((a) => { a.href = c.messenger; });
    }
    if (c.facebook) {
      document.querySelectorAll('a[href*="facebook.com/"]').forEach((a) => { a.href = c.facebook; });
    }
  }

  // Apply Service Tiers
  if (Array.isArray(cms?.tiers)) {
    const cards = document.querySelectorAll(".tier-grid .tier-card");
    cms.tiers.forEach((t, i) => {
      const card = cards[i];
      if (!card) return;
      const lbl = card.querySelector(".tier-label");
      const h3 = card.querySelector("h3");
      const price = card.querySelector(".tier-price");
      const ul = card.querySelector("ul");
      if (lbl && t.label) lbl.textContent = t.label;
      if (h3 && t.title) h3.textContent = t.title;
      if (price && t.price) price.textContent = t.price;
      if (ul && Array.isArray(t.items)) {
        ul.innerHTML = t.items.map((it) => `<li>${it}</li>`).join("");
      }
    });
  }

  // Merge custom products into PRODUCT_CATALOG if present
  if (Array.isArray(cms?.products) && typeof PRODUCT_CATALOG === "object") {
    cms.products.forEach((p) => {
      if (!p.code) return;
      const existing = PRODUCT_CATALOG[p.code] || {};
      PRODUCT_CATALOG[p.code] = {
        ...existing,
        code: p.code,
        tone: p.tone || existing.tone || "",
        title: p.name || existing.title || p.code,
        price: p.price || existing.price || "Tư vấn theo kích thước",
        desc: p.desc || existing.desc || "",
        images: existing.images?.length ? [p.img || existing.images[0], ...existing.images.slice(1)] : [p.img || "assets/kv-real-1.jpg"],
        specs: existing.specs || [
          { label: "Bàn gia tiên & Bàn họ", value: "1 bàn thờ + 1 bàn dài 2 họ" },
          { label: "Số lượng ghế", value: "12 ghế đồng bộ" },
          { label: "Cổng cưới / Phông", value: "Thiết kế theo yêu cầu" },
          { label: "Bình nước & Ấm trà", value: "12 chai nước + 1 bộ trà sứ" },
        ],
        includes: existing.includes || ["Phông lụa, bàn ghế, hoa tươi & phụ kiện đồng bộ"],
      };
    });
  }
}

/* 0. Theatrical Silk Curtain Brand Opening (plays once per session + replayable from footer) */
function initGrandIntro() {
  const intro = document.getElementById("kvIntro");
  const skipBtn = document.getElementById("kvIntroSkip");
  const replayBtn = document.getElementById("replayIntroBtn");
  if (!intro) return;

  const KEY = "kv_intro_seen_v2";
  let autoTimer = null;
  let closed = false;

  function dismiss() {
    if (closed) return;
    closed = true;
    clearTimeout(autoTimer);
    sessionStorage.setItem(KEY, "1");
    intro.classList.add("is-leaving");
    document.documentElement.style.overflow = "";
    document.body.style.overflow = "";
    setTimeout(() => intro.classList.add("is-gone"), 1500);
  }

  function playIntro() {
    closed = false;
    document.documentElement.style.overflow = "hidden";
    document.body.style.overflow = "hidden";
    intro.classList.remove("is-gone", "is-leaving");
    const bar = intro.querySelector(".kv-intro-progress span");
    if (bar) {
      bar.style.animation = "none";
      requestAnimationFrame(() => requestAnimationFrame(() => {
        bar.style.animation = "";
      }));
    }
    clearTimeout(autoTimer);
    autoTimer = setTimeout(dismiss, 3100);
  }

  if (sessionStorage.getItem(KEY) === "1") {
    intro.classList.add("is-gone");
  } else {
    document.documentElement.style.overflow = "hidden";
    document.body.style.overflow = "hidden";
    autoTimer = setTimeout(dismiss, 3100);
  }

  skipBtn?.addEventListener("click", dismiss);
  replayBtn?.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "instant" });
    playIntro();
  });
}

/* 1. Falling Soft Pink & White Flower Petals + Sunlit Bokeh */
function initPetals() {
  const canvas = document.getElementById("petal-canvas");
  const toggleBtn = document.getElementById("petalToggle");
  if (!canvas) return;

  const ctx = canvas.getContext("2d");
  let enabled = true;
  let rafId = null;
  let w = 0;
  let h = 0;

  const colors = [
    { fill: "rgba(255, 255, 255, 0.94)", stroke: "rgba(244, 158, 186, 0.55)" },
    { fill: "rgba(255, 198, 218, 0.92)", stroke: "rgba(228, 120, 156, 0.52)" },
    { fill: "rgba(252, 168, 198, 0.88)", stroke: "rgba(216, 104, 142, 0.50)" },
    { fill: "rgba(255, 228, 238, 0.94)", stroke: "rgba(240, 146, 178, 0.45)" },
  ];

  const petals = [];
  const sparkles = [];

  function resize() {
    w = canvas.width = window.innerWidth;
    h = canvas.height = window.innerHeight;
  }

  function spawnSparkle() {
    return {
      x: Math.random() * w,
      y: Math.random() * h,
      r: 1.2 + Math.random() * 2.4,
      vy: -0.15 - Math.random() * 0.25,
      phase: Math.random() * Math.PI * 2,
      speed: 0.015 + Math.random() * 0.025,
    };
  }

  function spawn(init = false) {
    const depth = 0.55 + Math.random() * 0.9;
    return {
      x: Math.random() * w,
      y: init ? Math.random() * h : -30 - Math.random() * 60,
      size: (8 + Math.random() * 11) * depth,
      vy: (0.48 + Math.random() * 0.85) * depth,
      vx: (Math.random() - 0.5) * 0.45,
      sway: 0.4 + Math.random() * 1.1,
      freq: 0.008 + Math.random() * 0.014,
      phase: Math.random() * Math.PI * 2,
      rot: Math.random() * Math.PI * 2,
      vrot: (Math.random() - 0.5) * 0.022,
      flip: Math.random() * Math.PI * 2,
      vflip: 0.014 + Math.random() * 0.022,
      c: colors[Math.floor(Math.random() * colors.length)],
      alpha: 0.6 + depth * 0.3,
    };
  }

  function seed() {
    petals.length = 0;
    sparkles.length = 0;
    const count = w < 640 ? 12 : w < 1100 ? 18 : 24;
    for (let i = 0; i < count; i++) petals.push(spawn(true));
    const sCount = w < 640 ? 6 : 10;
    for (let i = 0; i < sCount; i++) sparkles.push(spawnSparkle());
  }

  function draw(p) {
    ctx.save();
    ctx.translate(p.x, p.y);
    ctx.rotate(p.rot);
    ctx.scale(0.36 + Math.abs(Math.cos(p.flip)) * 0.64, 1);
    ctx.globalAlpha = Math.min(0.92, p.alpha);

    const s = p.size;
    ctx.beginPath();
    ctx.moveTo(0, -s * 0.82);
    ctx.bezierCurveTo(s * 0.8, -s * 0.72, s * 0.95, s * 0.28, 0, s);
    ctx.bezierCurveTo(-s * 0.95, s * 0.28, -s * 0.8, -s * 0.72, 0, -s * 0.82);
    ctx.closePath();
    ctx.fillStyle = p.c.fill;
    ctx.fill();
    ctx.lineWidth = 0.6;
    ctx.strokeStyle = p.c.stroke;
    ctx.stroke();
    ctx.restore();
  }

  let lastFrame = 0;
  function loop(now = 0) {
    if (!enabled) {
      ctx.clearRect(0, 0, w, h);
      return;
    }
    if (document.hidden) {
      rafId = requestAnimationFrame(loop);
      return;
    }
    if (now - lastFrame < 32) {
      rafId = requestAnimationFrame(loop);
      return;
    }
    lastFrame = now;
    ctx.clearRect(0, 0, w, h);
    for (let i = 0; i < petals.length; i++) {
      const p = petals[i];
      p.phase += p.freq;
      p.x += p.vx + Math.sin(p.phase) * p.sway;
      p.y += p.vy;
      p.rot += p.vrot;
      p.flip += p.vflip;
      if (p.y > h + 40 || p.x < -50 || p.x > w + 50) petals[i] = spawn(false);
      draw(p);
    }
    for (let i = 0; i < sparkles.length; i++) {
      const s = sparkles[i];
      s.phase += s.speed;
      s.y += s.vy;
      if (s.y < -10) {
        s.y = h + 10;
        s.x = Math.random() * w;
      }
      const alpha = 0.2 + Math.abs(Math.sin(s.phase)) * 0.45;
      ctx.beginPath();
      ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(255, 240, 224, ${alpha.toFixed(2)})`;
      ctx.fill();
    }
    rafId = requestAnimationFrame(loop);
  }

  toggleBtn?.addEventListener("click", () => {
    enabled = !enabled;
    toggleBtn.setAttribute("aria-pressed", String(enabled));
    toggleBtn.querySelector("span:last-child").textContent = enabled ? "Hoa rơi" : "Bật hoa";
    if (enabled) loop();
    else {
      cancelAnimationFrame(rafId);
      ctx.clearRect(0, 0, w, h);
    }
  });

  resize();
  seed();
  loop();

  let t;
  window.addEventListener("resize", () => {
    clearTimeout(t);
    t = setTimeout(() => {
      resize();
      seed();
    }, 180);
  });
}

/* 2. Mobile Overlay Menu */
function initMobileMenu() {
  const btn = document.getElementById("burgerBtn");
  const overlay = document.getElementById("mobileOverlay");
  if (!btn || !overlay) return;

  btn.addEventListener("click", () => {
    const open = overlay.hidden;
    overlay.hidden = !open;
    btn.setAttribute("aria-expanded", String(open));
  });

  overlay.querySelectorAll("a").forEach((a) => {
    a.addEventListener("click", () => {
      overlay.hidden = true;
      btn.setAttribute("aria-expanded", "false");
    });
  });

  window.addEventListener("resize", () => {
    if (window.innerWidth > 1024 && !overlay.hidden) {
      overlay.hidden = true;
      btn.setAttribute("aria-expanded", "false");
    }
  });
}

/* 3. Interactive Hero Slider */
function initHeroSlider() {
  const slides = document.querySelectorAll(".hero-slide");
  const dots = document.querySelectorAll(".hero-dot");
  const captionEl = document.getElementById("heroCaption");
  if (!slides.length) return;

  const captions = [
    "01 · Sắc hồng trắng đón nắng sớm",
    "02 · Nét dịu dàng bên ô giấy trắng",
    "03 · Khoảnh khắc rạng rỡ lễ Vu Quy",
  ];

  let idx = 0;
  let timer = null;

  function show(i) {
    idx = i;
    slides.forEach((s, n) => s.classList.toggle("active", n === i));
    dots.forEach((d, n) => {
      d.classList.toggle("active", n === i);
      d.setAttribute("aria-selected", String(n === i));
    });
    if (captionEl) captionEl.textContent = captions[i];
  }

  function startAuto() {
    clearInterval(timer);
    timer = setInterval(() => show((idx + 1) % slides.length), 5200);
  }

  dots.forEach((dot) => {
    dot.addEventListener("click", () => {
      show(Number(dot.dataset.slide));
      startAuto();
    });
  });

  startAuto();
}

/* 4. Single-Stage Collection Switcher */
const COLLECTIONS = {
  pastel: {
    img: "assets/pkg-tho-mong.jpg",
    badge: "Hồng phấn & Trắng ngà",
    price: "Từ 14.900.000đ",
    title: "Mộng Hồng Đào",
    desc: "Sắc hồng phấn dịu dàng hòa cùng lớp voan trắng kem bồng bềnh, phối lan hồ điệp trắng, mẫu đơn và hồng vườn — lựa chọn ngọt ngào cho cô dâu yêu nét trong trẻo.",
    perks: [
      "Phông lụa voan xếp lớp & tên dâu rể mạ vàng thiết kế riêng",
      "Hoa tươi lan hồ điệp trắng, hồng vườn & cẩm tú cầu nhập khẩu",
      "Bàn hai họ phủ ren trắng & 12 ghế tiệc thắt nơ hồng phấn",
      "Bộ ấm trà sứ viền vàng & hoa cài áo phụ huynh miễn phí",
    ],
    option: "Mộng Hồng Đào (14.900.000đ)",
  },
  crimson: {
    img: "assets/kv-real-1.jpg",
    badge: "Đỏ nhung & Kem sữa",
    price: "Từ 16.500.000đ",
    title: "Son Sắc Trăm Năm",
    desc: "Thiết kế từ buổi lễ trang trọng của Khánh Vân — phông nhung đỏ trầm xếp ly, voan kem sữa, đèn cầu vàng ấm, trụ hoa đỏ trắng bề thế và ghế gỗ thắt lụa.",
    perks: [
      "Phông nhung đỏ trầm xếp lớp, bảng Vu Quy & ngày cưới thiết kế riêng",
      "Trụ hoa tươi đỏ trắng cỡ lớn & đèn cầu ánh vàng ấm áp",
      "Bàn hai họ, ghế gỗ tựa thắt lụa đỏ & nhãn chai nước đồng bộ",
      "Bố trí kệ trưng bày áo dài cưới cùng phụ kiện chuẩn nghi lễ",
    ],
    option: "Son Sắc Trăm Năm (16.500.000đ)",
  },
  ivory: {
    img: "assets/pkg-hoang-gia.jpg",
    badge: "Trắng ngọc & Champagne",
    price: "Từ 24.900.000đ",
    title: "Bạch Ngọc Hoàng Gia",
    desc: "Thiết kế vòm kiến trúc riêng cho từng tư gia, hòa quyện sắc trắng ngà tinh khiết với lan hồ điệp đổ thác và bình pha lê — vẻ đẹp thanh lịch vượt thời gian.",
    perks: [
      "Vòm kiến trúc sản xuất riêng theo kích thước phòng khách",
      "100% lan hồ điệp trắng, hồng ngoại & bình hoa pha lê cao cấp",
      "Trọn bộ bàn trà hai họ, 14 ghế bọc lụa & tráp lễ đồng điệu",
      "Ekip nghệ nhân hoa túc trực hoàn thiện trước giờ đón dâu",
    ],
    option: "Bạch Ngọc Hoàng Gia (24.900.000đ)",
  },
};

function initCollectionStage() {
  const tabs = document.querySelectorAll(".stage-tab");
  const panel = document.getElementById("stagePanel");
  const img = document.getElementById("stageImg");
  const badge = document.getElementById("stageBadge");
  const price = document.getElementById("stagePrice");
  const title = document.getElementById("stageTitle");
  const desc = document.getElementById("stageDesc");
  const perks = document.getElementById("stagePerks");
  const bookBtn = document.getElementById("stageBookBtn");
  const selectEl = document.getElementById("selectedPackage");

  if (!panel) return;
  let currentOption = COLLECTIONS.pastel.option;

  tabs.forEach((tab) => {
    tab.addEventListener("click", () => {
      const data = COLLECTIONS[tab.dataset.collection];
      if (!data) return;

      tabs.forEach((t) => {
        t.classList.remove("active");
        t.setAttribute("aria-selected", "false");
      });
      tab.classList.add("active");
      tab.setAttribute("aria-selected", "true");

      panel.style.opacity = "0.3";
      setTimeout(() => {
        img.src = data.img;
        img.alt = data.title;
        badge.textContent = data.badge;
        price.textContent = data.price;
        title.textContent = data.title;
        desc.textContent = data.desc;
        perks.innerHTML = data.perks.map((p) => `<li>${p}</li>`).join("");
        currentOption = data.option;
        panel.style.opacity = "1";
      }, 170);
    });
  });

  bookBtn?.addEventListener("click", () => {
    if (selectEl) selectEl.value = currentOption;
  });
}

/* 5. Single Centered Love Quote Switcher */
function initLoveQuotes() {
  const dots = document.querySelectorAll(".love-dot");
  const textEl = document.getElementById("loveText");
  const nameEl = document.getElementById("loveName");
  const metaEl = document.getElementById("loveMeta");
  if (!textEl) return;

  const quotes = [
    {
      text: "“Sáng bước xuống nhà nhìn không gian Khánh Vân làm mà mình xúc động lắm. Hoa thơm dịu, lên hình đẹp như tạp chí, họ hàng hai bên ai cũng khen mãi.”",
      name: "Ngọc Tài & Thanh Bảo",
      meta: "Lễ Vu Quy · 24/01/2026",
    },
    {
      text: "“Ba mẹ mình rất kỹ về nghi lễ gia tiên nhưng cực kỳ ưng ý cách bày trí của Khánh Vân — vừa trang nghiêm, vừa ấm áp mà vẫn giữ được nét tinh tế.”",
      name: "Thảo Vy & Quốc Bảo",
      meta: "Mộng Hồng Đào · Tây Hòa, Phú Yên",
    },
    {
      text: "“Từng chén trà, nơ ghế đến nhành lan đều đồng điệu với bộ áo dài trắng của hai đứa. Ekip làm việc nhẹ nhàng, đúng giờ và vô cùng tận tâm.”",
      name: "Ngọc Hân & Đức Minh",
      meta: "Bạch Ngọc Hoàng Gia · Tuy Hòa, Phú Yên",
    },
  ];

  dots.forEach((dot) => {
    dot.addEventListener("click", () => {
      const q = quotes[Number(dot.dataset.quote)];
      dots.forEach((d) => {
        d.classList.remove("active");
        d.setAttribute("aria-selected", "false");
      });
      dot.classList.add("active");
      dot.setAttribute("aria-selected", "true");
      textEl.style.opacity = "0";
      setTimeout(() => {
        textEl.textContent = q.text;
        nameEl.textContent = q.name;
        metaEl.textContent = q.meta;
        textEl.style.opacity = "1";
      }, 180);
    });
  });
}

/* 6. Swipeable Multi-Image Lightbox Gallery */
let openGalleryLightbox = null;

function initLightbox() {
  const lb = document.getElementById("lightbox");
  const fig = lb?.querySelector("figure");
  const img = document.getElementById("lightboxImg");
  const cap = document.getElementById("lightboxCaption");
  const close = document.getElementById("lightboxClose");
  if (!lb || !fig || !img) return;

  // Upgrade DOM dynamically with arrows, counter & thumbnail strip so it works across all pages
  const stage = document.createElement("div");
  stage.className = "lb-stage";
  img.parentNode.insertBefore(stage, img);

  const prevBtn = document.createElement("button");
  prevBtn.type = "button";
  prevBtn.className = "lb-nav lb-prev";
  prevBtn.setAttribute("aria-label", "Ảnh trước");
  prevBtn.textContent = "‹";

  const nextBtn = document.createElement("button");
  nextBtn.type = "button";
  nextBtn.className = "lb-nav lb-next";
  nextBtn.setAttribute("aria-label", "Ảnh tiếp theo");
  nextBtn.textContent = "›";

  stage.appendChild(prevBtn);
  stage.appendChild(img);
  stage.appendChild(nextBtn);

  const counter = document.createElement("div");
  counter.className = "lb-counter";
  const thumbs = document.createElement("div");
  thumbs.className = "lb-thumbs";

  fig.appendChild(counter);
  fig.appendChild(thumbs);

  let items = [];
  let current = 0;

  function render() {
    if (!items.length) return;
    const item = items[current];
    img.style.opacity = "0.25";
    setTimeout(() => {
      img.src = item.src;
      img.alt = item.caption || "";
      img.style.opacity = "1";
    }, 90);

    if (cap) cap.textContent = item.caption || "";
    const multi = items.length > 1;
    prevBtn.hidden = !multi;
    nextBtn.hidden = !multi;
    counter.hidden = !multi;
    thumbs.hidden = !multi;
    counter.textContent = `${current + 1} / ${items.length}`;

    thumbs.querySelectorAll(".lb-thumb").forEach((t, idx) => {
      t.classList.toggle("active", idx === current);
    });
  }

  function step(delta) {
    if (items.length <= 1) return;
    current = (current + delta + items.length) % items.length;
    render();
  }

  function hide() {
    lb.hidden = true;
    document.body.style.overflow = "";
  }

  openGalleryLightbox = (galleryItems, startIndex = 0) => {
    items = galleryItems;
    current = Math.max(0, Math.min(startIndex, items.length - 1));
    thumbs.innerHTML = items
      .map(
        (it, i) => `
        <button type="button" class="lb-thumb ${i === current ? "active" : ""}" data-idx="${i}" aria-label="Xem ảnh ${i + 1}">
          <img src="${it.src}" alt="" />
        </button>`
      )
      .join("");
    thumbs.querySelectorAll(".lb-thumb").forEach((b) => {
      b.addEventListener("click", (e) => {
        e.stopPropagation();
        current = Number(b.dataset.idx);
        render();
      });
    });
    render();
    lb.hidden = false;
    document.body.style.overflow = "hidden";
  };

  // Wire all .film-card elements on index.html and mau-gia-tien.html
  document.querySelectorAll(".film-card").forEach((card) => {
    card.addEventListener("click", () => {
      const visibleCards = Array.from(document.querySelectorAll(".film-card")).filter(
        (c) => !c.classList.contains("is-hidden") && !c.closest(".is-hidden")
      );
      const list = visibleCards.map((c) => {
        const cImg = c.querySelector("img");
        return { src: cImg.src, caption: c.dataset.caption || cImg.alt };
      });
      const idx = visibleCards.indexOf(card);
      openGalleryLightbox(list, idx >= 0 ? idx : 0);
    });
  });

  prevBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    step(-1);
  });
  nextBtn.addEventListener("click", (e) => {
    e.stopPropagation();
    step(1);
  });
  close?.addEventListener("click", hide);
  lb.addEventListener("click", (e) => {
    if (e.target === lb) hide();
  });

  // Keyboard navigation
  document.addEventListener("keydown", (e) => {
    if (lb.hidden) return;
    if (e.key === "Escape") hide();
    else if (e.key === "ArrowLeft") step(-1);
    else if (e.key === "ArrowRight") step(1);
  });

  // Smooth touch swipe (mobile / tablet)
  let touchStartX = 0;
  let touchEndX = 0;
  stage.addEventListener(
    "touchstart",
    (e) => {
      touchStartX = e.changedTouches[0].screenX;
    },
    { passive: true }
  );
  stage.addEventListener(
    "touchend",
    (e) => {
      touchEndX = e.changedTouches[0].screenX;
      const diff = touchEndX - touchStartX;
      if (Math.abs(diff) > 45) {
        step(diff < 0 ? 1 : -1);
      }
    },
    { passive: true }
  );
}

/* 7. Booking Form */
function initBookingForm() {
  const form = document.getElementById("bookingForm");
  const toast = document.getElementById("toast");
  const msg = document.getElementById("toastMsg");
  if (!form) return;

  let t;
  function show(text) {
    msg.textContent = text;
    toast.hidden = false;
    clearTimeout(t);
    t = setTimeout(() => {
      toast.hidden = true;
    }, 4500);
  }

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const name = document.getElementById("coupleName").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const date = document.getElementById("weddingDate")?.value || "";
    const pkg = document.getElementById("selectedPackage")?.value || "";
    const notes = document.getElementById("notes")?.value.trim() || "";

    if (!name || !phone) {
      show("Vui lòng điền tên dâu rể và số điện thoại nhé.");
      return;
    }

    const message = [
      `Chào Khánh Vân Wedding Decor, mình cần tư vấn trang trí gia tiên:`,
      `- Dâu rể: ${name}`,
      `- SĐT/Zalo: ${phone}`,
      date ? `- Ngày làm lễ: ${date}` : "",
      pkg ? `- Quan tâm: ${pkg}` : "",
      notes ? `- Ghi chú: ${notes}` : "",
    ].filter(Boolean).join("\n");

    if (navigator.clipboard?.writeText) {
      navigator.clipboard.writeText(message).catch(() => {});
    }

    // Silently record lead for the private admin page (kv-quan-tri.html)
    try {
      const key = "kv_admin_leads_v1";
      const leads = JSON.parse(localStorage.getItem(key) || "[]");
      leads.unshift({
        time: new Date().toLocaleString("vi-VN"),
        name,
        phone,
        date,
        pkg,
        notes,
        status: "Chờ tư vấn",
      });
      localStorage.setItem(key, JSON.stringify(leads));
    } catch {}

    form.reset();

    let secondsLeft = 5;
    clearTimeout(t);
    if (window._messengerCountdown) clearInterval(window._messengerCountdown);

    function updateCountdown() {
      msg.innerHTML = `Đã sao chép thông tin! Vui lòng dán vào tin nhắn Fanpage — mở Messenger sau ${secondsLeft}s... <button type="button" class="toast-cancel-btn" id="cancelRedirectBtn">Ở lại trang</button>`;
      toast.hidden = false;
      document.getElementById("cancelRedirectBtn")?.addEventListener("click", () => {
        clearInterval(window._messengerCountdown);
        toast.hidden = true;
      });
    }

    updateCountdown();
    window._messengerCountdown = setInterval(() => {
      secondsLeft -= 1;
      if (secondsLeft <= 0) {
        clearInterval(window._messengerCountdown);
        toast.hidden = true;
        window.location.href = "https://m.me/100036867772629";
      } else {
        updateCountdown();
      }
    }, 1000);
  });
}

/* 8. Poetic Scroll-Reveal Animation */
function initScrollReveal() {
  const targets = document.querySelectorAll(
    ".scrapbook-header, .print-card, .vow-inner, .stage-top, .stage-panel, .service-chip, .tier-card, .mamqua-split, .ribbon-step, .love-container, .faq-item, .contact-highlight-card, .book-card"
  );
  if (!targets.length) return;

  targets.forEach((el) => el.classList.add("reveal-up"));

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("in-view");
          obs.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: "0px 0px -30px 0px" }
  );

  targets.forEach((el) => observer.observe(el));
}

/* 9. Album Scrapbook Filters */
function initAlbumFilters() {
  const btns = document.querySelectorAll(".album-filter-btn");
  const cards = document.querySelectorAll("#scrapbookStage .print-card");
  if (!btns.length || !cards.length) return;

  btns.forEach((btn) => {
    btn.addEventListener("click", () => {
      const filter = btn.dataset.album;
      const stage = document.getElementById("scrapbookStage");
      stage?.classList.toggle("is-filtered", filter !== "all");
      btns.forEach((b) => {
        b.classList.remove("active");
        b.setAttribute("aria-selected", "false");
      });
      btn.classList.add("active");
      btn.setAttribute("aria-selected", "true");

      cards.forEach((card) => {
        const match = filter === "all" || card.dataset.album === filter;
        card.classList.toggle("is-hidden", !match);
      });
    });
  });
}

/* 10. FAQ Accordion */
function initFaqAccordion() {
  const items = document.querySelectorAll(".faq-item");
  items.forEach((item) => {
    const btn = item.querySelector(".faq-q");
    const ans = item.querySelector(".faq-a");
    if (!btn || !ans) return;

    btn.addEventListener("click", () => {
      const open = btn.getAttribute("aria-expanded") === "true";
      items.forEach((other) => {
        other.querySelector(".faq-q")?.setAttribute("aria-expanded", "false");
        const otherAns = other.querySelector(".faq-a");
        if (otherAns) otherAns.hidden = true;
      });
      if (!open) {
        btn.setAttribute("aria-expanded", "true");
        ans.hidden = false;
      }
    });
  });
}

/* 11. Catalog Page Filters, Live Search & Pre-fill Booking Note from URL (?mau=...) */
function initCatalogPage() {
  const btns = document.querySelectorAll(".catalog-filter");
  const cards = document.querySelectorAll("#productGrid .product-card");
  const searchInput = document.getElementById("catalogSearch");
  const emptyBox = document.getElementById("catalogEmpty");
  const resetBtn = document.getElementById("catalogResetBtn");

  if (cards.length) {
    let activeTone = "all";

    function applyFilter() {
      const q = (searchInput?.value || "").trim().toLowerCase();
      let visibleCount = 0;

      cards.forEach((card) => {
        const matchTone = activeTone === "all" || card.dataset.tone === activeTone;
        const text = card.textContent.toLowerCase();
        const matchQuery = !q || text.includes(q);
        const show = matchTone && matchQuery;
        card.classList.toggle("is-hidden", !show);
        if (show) visibleCount += 1;
      });

      if (emptyBox) emptyBox.hidden = visibleCount > 0;
    }

    btns.forEach((btn) => {
      btn.addEventListener("click", () => {
        activeTone = btn.dataset.tone;
        btns.forEach((b) => {
          b.classList.remove("active");
          b.setAttribute("aria-selected", "false");
        });
        btn.classList.add("active");
        btn.setAttribute("aria-selected", "true");
        applyFilter();
      });
    });

    searchInput?.addEventListener("input", applyFilter);
    resetBtn?.addEventListener("click", () => {
      activeTone = "all";
      if (searchInput) searchInput.value = "";
      btns.forEach((b) => {
        const isAll = b.dataset.tone === "all";
        b.classList.toggle("active", isAll);
        b.setAttribute("aria-selected", String(isAll));
      });
      applyFilter();
    });
  }

  const params = new URLSearchParams(window.location.search);
  const mau = params.get("mau");
  const notes = document.getElementById("notes");
  if (mau && notes) {
    notes.value = `Mình muốn tư vấn đặt mẫu gia tiên có sẵn: ${mau}`;
  }
}

/* 12. Wedding Music Playlist: Music/MTP.mp3 -> Gentle Piano / Music-Box Suite -> Repeat */
function initSoftWeddingMusic() {
  const btn = document.getElementById("musicToggle");
  const audio = document.getElementById("bgMusic");
  if (!btn || !audio) return;

  audio.volume = 0.55;
  const STATE_KEY = "kv_music_state_v1";
  const readSaved = () => {
    try { return JSON.parse(sessionStorage.getItem(STATE_KEY) || "null"); } catch { return null; }
  };
  const writeSaved = (forcePlaying = null) => {
    try {
      const prev = readSaved() || {};
      sessionStorage.setItem(STATE_KEY, JSON.stringify({
        src: audio.getAttribute("src") || "",
        time: Number.isFinite(audio.currentTime) && audio.currentTime > 0 ? audio.currentTime : (prev.time || 0),
        playing: forcePlaying !== null ? forcePlaying : !userPaused,
        ts: Date.now(),
      }));
    } catch {}
  };

  const saved = readSaved();
  const sameSrc = saved && saved.src === (audio.getAttribute("src") || "");
  let userPaused = sameSrc && saved.playing === false;
  let pendingSeek = sameSrc && saved.time > 0.5 ? saved.time : 0;
  let unlocked = false;
  let mode = "mp3"; // "mp3" | "suite"
  let audioCtx = null;
  let suiteTimer = null;
  let suiteStep = 0;

  const applyPendingSeek = () => {
    if (pendingSeek > 0 && Number.isFinite(audio.duration) && pendingSeek < audio.duration - 0.5) {
      try { audio.currentTime = pendingSeek; } catch {}
      pendingSeek = 0;
    }
  };
  if (pendingSeek > 0) {
    if (audio.readyState >= 1) applyPendingSeek();
    else audio.addEventListener("loadedmetadata", applyPendingSeek, { once: true });
  }

  // Gentle bridal melodies played automatically right after MTP.mp3 finishes
  const suiteTracks = [
    // Track 1: Canon-inspired F major arpeggio
    [
      349.23, 440.00, 523.25, 659.25, 698.46, 523.25, 440.00, 523.25,
      261.63, 392.00, 493.88, 523.25, 659.25, 523.25, 392.00, 493.88,
      293.66, 349.23, 440.00, 523.25, 587.33, 440.00, 349.23, 440.00,
      233.08, 293.66, 349.23, 440.00, 466.16, 349.23, 293.66, 392.00,
    ],
    // Track 2: Gentle C major bridal waltz
    [
      261.63, 329.63, 392.00, 523.25, 493.88, 392.00, 329.63, 392.00,
      220.00, 261.63, 329.63, 440.00, 392.00, 329.63, 261.63, 329.63,
      174.61, 220.00, 261.63, 349.23, 392.00, 349.23, 261.63, 220.00,
      196.00, 246.94, 293.66, 392.00, 440.00, 392.00, 293.66, 246.94,
    ],
    // Track 3: Sweet G major music-box melody
    [
      392.00, 493.88, 587.33, 739.99, 783.99, 587.33, 493.88, 587.33,
      329.63, 392.00, 493.88, 659.25, 587.33, 493.88, 392.00, 493.88,
      261.63, 329.63, 392.00, 523.25, 493.88, 392.00, 329.63, 392.00,
      293.66, 369.99, 440.00, 587.33, 523.25, 440.00, 369.99, 392.00,
    ],
  ];
  const suiteNotes = suiteTracks.flat();

  function updateBtn() {
    const showOn = !userPaused;
    btn.setAttribute("aria-pressed", String(showOn));
    const label = btn.querySelector("span:last-child");
    if (label) label.textContent = showOn ? "Tắt nhạc" : "Nhạc";
  }

  function playSoftNote(freq) {
    if (!audioCtx || userPaused || mode !== "suite") return;
    const now = audioCtx.currentTime;
    const osc = audioCtx.createOscillator();
    const oscHarm = audioCtx.createOscillator();
    const gain = audioCtx.createGain();
    const harmGain = audioCtx.createGain();

    osc.type = "sine";
    osc.frequency.setValueAtTime(freq, now);
    oscHarm.type = "triangle";
    oscHarm.frequency.setValueAtTime(freq * 2, now);
    harmGain.gain.setValueAtTime(0.055, now);

    gain.gain.setValueAtTime(0.0001, now);
    gain.gain.linearRampToValueAtTime(0.055, now + 0.08);
    gain.gain.exponentialRampToValueAtTime(0.0001, now + 2.3);

    osc.connect(gain);
    oscHarm.connect(harmGain);
    harmGain.connect(gain);
    gain.connect(audioCtx.destination);

    osc.start(now);
    oscHarm.start(now);
    osc.stop(now + 2.4);
    oscHarm.stop(now + 2.4);
  }

  function stopSuite() {
    clearInterval(suiteTimer);
    suiteTimer = null;
  }

  function startSuite() {
    mode = "suite";
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) {
      // Fallback: replay MTP.mp3
      mode = "mp3";
      audio.currentTime = 0;
      audio.play().catch(() => {});
      return;
    }
    if (!audioCtx) audioCtx = new AudioCtx();
    if (audioCtx.state === "suspended") audioCtx.resume();
    stopSuite();
    suiteStep = 0;
    playSoftNote(suiteNotes[suiteStep++]);
    suiteTimer = setInterval(() => {
      if (userPaused) return;
      if (suiteStep >= suiteNotes.length) {
        // After all 3 gentle wedding tracks finish, smoothly loop back to MTP.mp3
        stopSuite();
        mode = "mp3";
        audio.currentTime = 0;
        audio.play().catch(() => {});
        return;
      }
      playSoftNote(suiteNotes[suiteStep++]);
    }, 660);
  }

  audio.addEventListener("ended", () => {
    if (!userPaused) startSuite();
  });

  // Reflect ON/OFF state immediately
  updateBtn();

  audio.addEventListener("play", () => { applyPendingSeek(); writeSaved(true); });
  audio.addEventListener("pause", () => { if (!document.hidden && userPaused) writeSaved(false); });
  audio.addEventListener("timeupdate", () => { if (!audio.paused && pendingSeek === 0) writeSaved(true); });
  window.addEventListener("pagehide", () => writeSaved());

  const events = ["click", "pointerdown", "touchstart", "keydown", "scroll", "wheel"];

  function removeUnlockListeners() {
    events.forEach((ev) => document.removeEventListener(ev, tryPlay));
  }

  function tryPlay() {
    if (userPaused || unlocked) return;
    applyPendingSeek();
    const p = audio.play();
    if (p && typeof p.then === "function") {
      p.then(() => {
        unlocked = true;
        applyPendingSeek();
        removeUnlockListeners();
        updateBtn();
        writeSaved(true);
      }).catch(() => {
        // Browser blocked unmuted autoplay; listeners stay ready for first interaction
      });
    }
  }

  if (!userPaused) {
    tryPlay();
    window.addEventListener("load", tryPlay, { once: true });
    events.forEach((ev) => document.addEventListener(ev, tryPlay, { passive: true }));
  }

  btn.addEventListener("click", (e) => {
    e.stopPropagation();
    if (!userPaused) {
      userPaused = true;
      audio.pause();
      stopSuite();
      updateBtn();
      writeSaved(false);
    } else {
      userPaused = false;
      unlocked = true;
      removeUnlockListeners();
      if (mode === "suite") {
        if (audioCtx && audioCtx.state === "suspended") audioCtx.resume();
        suiteTimer = setInterval(() => {
          if (userPaused) return;
          if (suiteStep >= suiteNotes.length) {
            stopSuite();
            mode = "mp3";
            audio.currentTime = 0;
            audio.play().catch(() => {});
            return;
          }
          playSoftNote(suiteNotes[suiteStep++]);
        }, 660);
      } else {
        applyPendingSeek();
        audio.play().catch(() => {});
      }
      updateBtn();
      writeSaved(true);
    }
  });
}

/* 13. Wedding Countdown Keepsake & Back-to-Top */
function initCountdownAndBackTop() {
  const input = document.getElementById("cdDateInput");
  const daysEl = document.getElementById("cdDays");
  const labelEl = document.getElementById("cdLabel");
  const bookBtn = document.getElementById("cdBookBtn");
  const formDate = document.getElementById("weddingDate");

  if (input && daysEl && labelEl) {
    // Default preview date: 45 days from today
    const def = new Date();
    def.setDate(def.getDate() + 45);
    const iso = def.toISOString().split("T")[0];
    input.value = iso;

    function update() {
      if (!input.value) return;
      const target = new Date(input.value + "T00:00:00");
      const now = new Date();
      now.setHours(0, 0, 0, 0);
      const diff = Math.round((target - now) / (1000 * 60 * 60 * 24));
      if (diff > 0) {
        daysEl.textContent = String(diff);
        labelEl.textContent = "ngày nữa";
      } else if (diff === 0) {
        daysEl.textContent = "Hôm nay";
        labelEl.textContent = "ngày vui!";
      } else {
        daysEl.textContent = "Đã qua";
        labelEl.textContent = "ngày này";
      }
    }

    update();
    input.addEventListener("change", update);

    bookBtn?.addEventListener("click", () => {
      if (formDate && input.value) formDate.value = input.value;
      document.getElementById("dat-lich")?.scrollIntoView({ behavior: "smooth" });
    });
  }

  const topBtn = document.getElementById("backTopBtn");
  if (topBtn) {
    const toggle = () => {
      topBtn.hidden = window.scrollY < 420;
    };
    toggle();
    window.addEventListener("scroll", toggle, { passive: true });
    topBtn.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }
}

/* 14. Full Product / Service Detail Page Renderer (chi-tiet-mau.html?id=KV-01) */
const PRODUCT_CATALOG = {
  "KV-01": {
    code: "KV-01",
    tone: "Tone Đỏ Nhung · Kem Sữa",
    title: "Nhung Đỏ Hoàng Hôn",
    price: "Giá tham khảo: Tư vấn theo kích thước & yêu cầu",
    desc: "Mẫu thực tế nổi bật tại lễ Vu Quy Ngọc Tài & Thanh Bảo (24/01/2026). Phông lụa nhung đỏ trầm xếp lớp sang trọng kết hợp voan kem sữa, đèn cầu vàng ấm và trụ hoa hồng đỏ trắng bề thế.",
    images: [
      "assets/kv-real-1.jpg",
      "assets/kv-real-5.jpg",
      "assets/kv-real-6.jpg",
      "assets/kv-real-2.jpg",
      "assets/kv-real-3.jpg",
      "assets/kv-real-4.jpg",
    ],
    specs: [
      { label: "Bàn gia tiên & Bàn họ", value: "1 bàn thờ + 1 bàn dài 2 họ" },
      { label: "Số lượng ghế", value: "12 ghế gỗ thắt lụa đỏ" },
      { label: "Cổng cưới / Phông", value: "Phông nhung đỏ 3.5m – 4.5m" },
      { label: "Bình nước & Ấm trà", value: "12 chai nước in tên + 1 bộ trà sứ" },
    ],
    includes: [
      "01 phông lụa nhung đỏ trầm xếp lớp + dải voan kem sữa trung tâm",
      "Bảng tên cô dâu chú rể cắt chữ nổi + bảng Lễ Vu Quy / Ngày cưới thiết kế riêng",
      "02 trụ hoa tươi đỏ trắng cỡ lớn kết hợp đèn cầu ánh vàng ấm",
      "01 bàn gia tiên phủ khăn kem + 01 bàn hai họ đồng bộ viền tua rua",
      "12 ghế gỗ tựa thắt nơ lụa đỏ (có thể tăng số lượng theo yêu cầu)",
      "01 bộ ấm trà sứ trắng, khay bánh mứt 2 tầng & 12 chai nước suối gắn nhãn riêng",
      "01 kệ trưng bày áo dài cưới cùng quạt/nón trang trí tùy chọn",
      "Tặng kèm tư vấn khảo sát tận nơi tại Tây Hòa, Phú Yên",
    ],
  },
  "KV-02": {
    code: "KV-02",
    tone: "Tone Đỏ Trầm · Trắng",
    title: "Song Hỷ Cánh Hạc",
    price: "Giá tham khảo: Tư vấn theo kích thước & yêu cầu",
    desc: "Mẫu thực tế từ lễ Vu Quy Mỹ Duyên & Lê Tân (04/06/2026) trên fanpage chính chủ Khánh Vân. Thiết kế chữ Song Hỷ đỏ trầm kết hợp cặp cánh hạc trắng thanh tao.",
    images: [
      "assets/fb-real-3.jpg",
      "assets/fb-real-1.jpg",
      "assets/fb-real-5.jpg",
      "assets/fb-real-6.jpg",
      "assets/fb-real-7.jpg",
      "assets/fb-real-8.jpg",
    ],
    specs: [
      { label: "Bàn gia tiên & Bàn họ", value: "1 bàn thờ + 1 bàn dài 2 họ" },
      { label: "Số lượng ghế", value: "12 ghế gỗ tựa nơ đỏ" },
      { label: "Cổng cưới / Phông", value: "Phông Song Hỷ + đôi hạc trắng" },
      { label: "Bình nước & Ấm trà", value: "12 bình nước nơ đỏ + khay bánh" },
    ],
    includes: [
      "01 phông lụa nhung đỏ trầm kết hợp chữ Song Hỷ cắt CNC lớn",
      "Cặp hạc trắng cách điệu tạo điểm nhấn trang nghiêm, truyền thống",
      "02 cụm hoa hồng đỏ trắng đối xứng & bảng tên dâu rể theo ngày lễ",
      "01 bàn hai họ kèm 12 ghế gỗ tựa thắt lụa đồng màu",
      "02 kệ bánh mứt khung vàng đồng, đĩa trái cây & bộ ấm trà sứ",
      "12 chai nước thủy tinh/bình nước thắt ruy-băng đỏ in nhãn tên riêng",
      "Miễn phí tư vấn phối màu theo trang phục hai họ tại Tây Hòa, Phú Yên",
    ],
  },
  "KV-03": {
    code: "KV-03",
    tone: "Tone Kem · Hoa Đỏ Cam",
    title: "Lụa Kem Xếp Ly",
    price: "Giá tham khảo: Tư vấn theo kích thước & yêu cầu",
    desc: "Mẫu thực tế trẻ trung, sáng sủa với nền lụa kem sữa xếp nếp chéo, chữ Hỷ gỗ ấm áp và cụm hoa tươi đỏ – trắng – cam rực rỡ đầy sức sống.",
    images: [
      "assets/fb-real-4.jpg",
      "assets/detail-hoa-tuoi.jpg",
      "assets/kv-real-3.jpg",
    ],
    specs: [
      { label: "Bàn gia tiên & Bàn họ", value: "1 bàn thờ + 1 bàn dài 2 họ" },
      { label: "Số lượng ghế", value: "12 ghế nơ kem / đỏ đồng bộ" },
      { label: "Cổng cưới / Phông", value: "Phông lụa kem xếp nếp chéo" },
      { label: "Bình nước & Ấm trà", value: "12 chai nước + 1 bộ trà sứ" },
    ],
    includes: [
      "01 phông lụa kem sữa xếp ly chéo tinh tế kèm dây đèn vàng ấm",
      "Chữ Song Hỷ gỗ đứng cỡ lớn + logo chữ lồng tên cô dâu chú rể",
      "Trụ hoa tươi nhiều tầng tone đỏ – trắng – cam rực rỡ",
      "01 bàn gia tiên, 01 bàn hai họ phủ khăn kem & 12 ghế ngồi",
      "Bộ ấm trà sứ, ly thủy tinh & 12 chai nước gắn nhãn thiết kế riêng",
      "Có thể đặt kèm cổng cưới & mâm quả đồng bộ tone kem đỏ",
    ],
  },
  "KV-04": {
    code: "KV-04",
    tone: "Tone Đỏ Nhung · Ren Trắng",
    title: "Bàn Họ & Kệ Áo Dài",
    price: "Giá tham khảo: Tư vấn theo kích thước & yêu cầu",
    desc: "Thiết kế nhấn mạnh góc trưng bày áo dài cưới trang trọng cùng dãy ghế gỗ thắt lụa đỏ và bàn tiệc trà tinh tế.",
    images: [
      "assets/kv-real-2.jpg",
      "assets/kv-real-1.jpg",
      "assets/kv-real-3.jpg",
      "assets/kv-real-4.jpg",
    ],
    specs: [
      { label: "Bàn gia tiên & Bàn họ", value: "1 bàn thờ + 1 bàn dài 2 họ" },
      { label: "Số lượng ghế", value: "12 ghế gỗ tựa thắt lụa đỏ" },
      { label: "Khu vực nổi bật", value: "Kệ trưng bày áo dài cưới" },
      { label: "Bình nước & Phụ kiện", value: "12 bình nước + ly thủy tinh" },
    ],
    includes: [
      "Phông nhung đỏ trầm xếp lớp kết hợp voan kem mềm",
      "01 ma-nơ-canh / kệ trưng bày áo dài cưới kèm hoa tươi phía sau",
      "01 bàn hai họ phủ khăn kem viền tua rua + 12 ghế gỗ thắt lụa đỏ",
      "01 bộ ấm chén sứ, ly thủy tinh họa tiết & 12 bình nước in tên riêng",
      "Khay bánh mứt, lọ hoa tươi dọc bàn họ & bảng tên dâu rể",
    ],
  },
  "KV-05": {
    code: "KV-05",
    tone: "Tone Hồng Phấn · Trắng",
    title: "Mộng Hồng Đào",
    price: "Giá tham khảo: Tư vấn theo kích thước & yêu cầu",
    desc: "Phong cách hồng trắng thơ mộng, ngọt ngào với voan hồng phấn đan xen trắng ngà, gương vòm viền vàng và cụm hoa lan hồ điệp phối hồng vườn.",
    images: [
      "assets/pkg-tho-mong.jpg",
      "assets/hero-gia-tien.jpg",
      "assets/detail-hoa-tuoi.jpg",
    ],
    specs: [
      { label: "Bàn gia tiên & Bàn họ", value: "1 bàn thờ + 1 bàn dài 2 họ" },
      { label: "Số lượng ghế", value: "12 ghế Tiffany thắt nơ hồng" },
      { label: "Cổng cưới / Phông", value: "Phông voan hồng trắng + gương vòm" },
      { label: "Bình nước & Ấm trà", value: "12 chai nước + 1 bộ trà viền vàng" },
    ],
    includes: [
      "01 phông voan lụa hồng phấn – trắng ngà nhiều lớp bay bổng",
      "Gương vòm viền vàng / chữ Hỷ mạ vàng sang trọng",
      "Hoa lan hồ điệp trắng, hồng vườn & cẩm tú cầu nhập khẩu",
      "01 bàn gia tiên, 01 bàn hai họ phủ ren trắng & 12 ghế Tiffany thắt nơ hồng",
      "01 bộ ấm trà sứ viền vàng, 12 ly nước & bình nước in nhãn hồng trắng",
      "Có thể đặt kèm cổng hoa hồng trắng đồng bộ ngoài sân",
    ],
  },
  "KV-06": {
    code: "KV-06",
    tone: "Tone Hồng Trắng · Nắng Sớm",
    title: "Nắng Sớm Hồng Kem",
    price: "Giá tham khảo: Tư vấn theo kích thước & yêu cầu",
    desc: "Không gian gia tiên sáng trong, nhẹ nhàng như nắng sớm với vòm hoa hồng phấn bất đối xứng và bộ ấm trà sứ trắng tinh khôi.",
    images: [
      "assets/hero-gia-tien.jpg",
      "assets/pkg-tho-mong.jpg",
      "assets/detail-hoa-tuoi.jpg",
    ],
    specs: [
      { label: "Bàn gia tiên & Bàn họ", value: "1 bàn thờ + 1 bàn dài 2 họ" },
      { label: "Số lượng ghế", value: "12 ghế chiavari trắng nơ hồng" },
      { label: "Cổng cưới / Phông", value: "Phông xếp ly kem + vòm hoa lệch" },
      { label: "Bình nước & Ấm trà", value: "12 chai nước + bộ trà sứ trắng" },
    ],
    includes: [
      "01 phông lụa kem trắng xếp ly cao cấp & chữ Hỷ vàng tinh tế",
      "Vòm hoa hồng phấn, lan trắng & baby's breath bất đối xứng",
      "01 bàn gia tiên kèm lư đồng & đôi bình hoa tươi hai bên",
      "01 bàn hai họ dài phủ lụa kem & 12 ghế trắng thắt nơ hồng phấn",
      "Bộ ấm trà sứ trắng, bình nước & phụ kiện bàn trà đồng điệu",
    ],
  },
  "KV-07": {
    code: "KV-07",
    tone: "Tone Trắng Ngọc · Champagne",
    title: "Bạch Ngọc Hoàng Gia",
    price: "Giá tham khảo: Tư vấn theo kích thước & yêu cầu",
    desc: "Vòm kiến trúc cao sang với lan hồ điệp trắng đổ thác, bình hoa pha lê và bàn họ chân vàng đồng — lựa chọn thanh lịch vượt thời gian.",
    images: [
      "assets/pkg-hoang-gia.jpg",
      "assets/detail-hoa-tuoi.jpg",
      "assets/hero-gia-tien.jpg",
    ],
    specs: [
      { label: "Bàn gia tiên & Bàn họ", value: "1 bàn thờ + 1 bàn dài 2 họ" },
      { label: "Số lượng ghế", value: "14 ghế bọc lụa trắng ngà" },
      { label: "Cổng cưới / Phông", value: "Vòm kiến trúc + hoa lan đổ thác" },
      { label: "Bình nước & Ấm trà", value: "14 chai nước + bộ trà Bone China" },
    ],
    includes: [
      "01 vòm kiến trúc thiết kế riêng theo kích thước phòng khách",
      "Hoa lan hồ điệp trắng đổ thác, hồng ngoại & lá khuynh diệp",
      "Hệ thống chân bình pha lê cao cấp & ánh nến vàng ấm",
      "01 bàn gia tiên + 01 bàn hai họ chân vàng đồng sang trọng",
      "14 ghế bọc lụa kem trắng kèm nơ thiết kế riêng",
      "Bộ ấm trà sứ viền vàng & bình nước in nhãn đồng bộ",
    ],
  },
};

function initProductDetailPage() {
  const titleEl = document.getElementById("detailTitle");
  if (!titleEl) return;

  const params = new URLSearchParams(window.location.search);
  const id = (params.get("id") || "KV-01").toUpperCase();
  const data = PRODUCT_CATALOG[id] || PRODUCT_CATALOG["KV-01"];

  document.title = `${data.code} · ${data.title} — Khánh Vân Wedding Decor`;
  document.getElementById("detailCrumb").textContent = `${data.code} · ${data.title}`;
  document.getElementById("detailCode").textContent = `Mã ${data.code}`;
  document.getElementById("detailTone").textContent = data.tone;
  titleEl.textContent = data.title;
  document.getElementById("detailPrice").textContent = data.price;
  document.getElementById("detailDesc").textContent = data.desc;

  const mainImg = document.getElementById("detailMainImg");
  const thumbsWrap = document.getElementById("detailThumbs");
  mainImg.src = data.images[0];
  mainImg.alt = data.title;

  let activeImgIdx = 0;

  mainImg.addEventListener("click", () => {
    if (typeof openGalleryLightbox === "function") {
      const gallery = data.images.map((src, i) => ({
        src,
        caption: `Mã ${data.code} · ${data.title} — Ảnh ${i + 1}/${data.images.length}`,
      }));
      openGalleryLightbox(gallery, activeImgIdx);
    }
  });

  thumbsWrap.innerHTML = data.images
    .map(
      (src, i) => `
      <button type="button" class="detail-thumb ${i === 0 ? "active" : ""}" data-src="${src}" data-idx="${i}" aria-label="Xem ảnh ${i + 1}">
        <img src="${src}" alt="${data.title} - ảnh ${i + 1}" />
      </button>`
    )
    .join("");

  thumbsWrap.querySelectorAll(".detail-thumb").forEach((btn) => {
    btn.addEventListener("click", () => {
      thumbsWrap.querySelectorAll(".detail-thumb").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
      activeImgIdx = Number(btn.dataset.idx);
      mainImg.style.opacity = "0.35";
      setTimeout(() => {
        mainImg.src = btn.dataset.src;
        mainImg.style.opacity = "1";
      }, 140);
    });
  });

  document.getElementById("detailSpecGrid").innerHTML = data.specs
    .map(
      (s) => `
      <div class="spec-tile">
        <small>${s.label}</small>
        <strong>${s.value}</strong>
      </div>`
    )
    .join("");

  document.getElementById("detailIncludes").innerHTML = data.includes
    .map((item) => `<li>${item}</li>`)
    .join("");

  const orderBtn = document.getElementById("detailOrderBtn");
  const toast = document.getElementById("toast");
  const toastMsg = document.getElementById("toastMsg");
  orderBtn?.addEventListener("click", () => {
    const msg = `Chào Khánh Vân Wedding Decor, mình muốn đặt tư vấn mẫu gia tiên ${data.code} - ${data.title} (${data.tone}).`;
    if (navigator.clipboard?.writeText) {
      navigator.clipboard.writeText(msg).catch(() => {});
    }
    let left = 5;
    if (window._messengerCountdown) clearInterval(window._messengerCountdown);
    const tick = () => {
      if (toast && toastMsg) {
        toastMsg.innerHTML = `Đã sao chép mẫu ${data.code}! Dán vào tin nhắn Fanpage — mở Messenger sau ${left}s... <button type="button" class="toast-cancel-btn" id="cancelDetailRedirect">Ở lại trang</button>`;
        toast.hidden = false;
        document.getElementById("cancelDetailRedirect")?.addEventListener("click", () => {
          clearInterval(window._messengerCountdown);
          toast.hidden = true;
        });
      }
    };
    tick();
    window._messengerCountdown = setInterval(() => {
      left -= 1;
      if (left <= 0) {
        clearInterval(window._messengerCountdown);
        if (toast) toast.hidden = true;
        window.location.href = "https://m.me/100036867772629";
      } else {
        tick();
      }
    }, 1000);
  });

  // Render 3 related products
  const related = Object.values(PRODUCT_CATALOG)
    .filter((p) => p.code !== data.code)
    .slice(0, 3);
  const relGrid = document.getElementById("relatedGrid");
  if (relGrid) {
    relGrid.innerHTML = related
      .map(
        (p) => `
        <article class="product-card">
          <div class="product-media">
            <a href="chi-tiet-mau.html?id=${p.code}">
              <img src="${p.images[0]}" alt="${p.title}" loading="lazy" />
            </a>
            <span class="product-code">Mã ${p.code}</span>
          </div>
          <div class="product-body">
            <small>${p.tone}</small>
            <h2>${p.title}</h2>
            <p>${p.desc}</p>
            <div class="product-actions">
              <a href="chi-tiet-mau.html?id=${p.code}" class="btn-rose btn-sm">Xem chi tiết</a>
            </div>
          </div>
        </article>`
      )
      .join("");
  }
}

/* 15. Smooth Active Navigation Highlight (ScrollSpy) */
function initScrollSpy() {
  const navLinks = Array.from(document.querySelectorAll('.nav-center a[href^="#"]'));
  if (!navLinks.length) return;

  const sections = navLinks
    .map((a) => ({ link: a, target: document.querySelector(a.getAttribute("href")) }))
    .filter((item) => item.target);

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          navLinks.forEach((l) => l.classList.remove("is-current"));
          const match = sections.find((s) => s.target === entry.target);
          match?.link.classList.add("is-current");
        }
      });
    },
    { rootMargin: "-35% 0px -55% 0px", threshold: 0 }
  );

  sections.forEach((s) => observer.observe(s.target));
}

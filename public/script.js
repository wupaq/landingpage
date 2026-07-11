const header = document.querySelector("[data-header]");
const menuToggle = document.querySelector("[data-menu-toggle]");
const quoteForm = document.querySelector("[data-quote-form]");
const results = document.querySelector("[data-results]");
const heroVisual3d = document.querySelector("[data-hero-visual-3d]");
const heroVisualScene = heroVisual3d?.querySelector(".hero-visual-scene");
let lockedScrollY = 0;

const setBodyScrollLock = (locked) => {
  if (locked) {
    lockedScrollY = window.scrollY;
    document.body.style.position = "fixed";
    document.body.style.top = `-${lockedScrollY}px`;
    document.body.style.left = "0";
    document.body.style.right = "0";
    document.body.style.width = "100%";
    return;
  }

  document.body.style.position = "";
  document.body.style.top = "";
  document.body.style.left = "";
  document.body.style.right = "";
  document.body.style.width = "";
  window.scrollTo(0, lockedScrollY);
};

const updateHeader = () => {
  header.classList.toggle("scrolled", window.scrollY > 8);
};

window.addEventListener("scroll", updateHeader, { passive: true });
updateHeader();

let heroScrollFrame = null;
let heroPointerActive = false;
let heroScrollPerspective = { rotateX: 0, rotateY: 0, shineX: 50, shineY: 50 };

const applyHeroVisualPerspective = ({ rotateX, rotateY, shineX = 50, shineY = 50 }) => {
  if (!heroVisual3d) return;
  heroVisual3d.style.setProperty("--hero-rx", `${rotateX.toFixed(2)}deg`);
  heroVisual3d.style.setProperty("--hero-ry", `${rotateY.toFixed(2)}deg`);
  heroVisual3d.style.setProperty("--hero-shine-x", `${shineX.toFixed(1)}%`);
  heroVisual3d.style.setProperty("--hero-shine-y", `${shineY.toFixed(1)}%`);
};

const syncHeroVisualPerspective = () => {
  heroScrollFrame = null;
  if (!heroVisual3d) return;

  const hero = document.querySelector(".hero");
  const heroRange = Math.max((hero?.offsetHeight || window.innerHeight) - window.innerHeight * 0.2, 1);
  const progress = Math.max(0, Math.min(1, window.scrollY / heroRange));
  heroScrollPerspective = {
    rotateX: progress * -8,
    rotateY: progress * -18,
    shineX: 50 - progress * 18,
    shineY: 50 - progress * 12,
  };

  if (!heroPointerActive) {
    applyHeroVisualPerspective(heroScrollPerspective);
  }
};

const queueHeroVisualPerspective = () => {
  if (heroScrollFrame) return;
  heroScrollFrame = window.requestAnimationFrame(syncHeroVisualPerspective);
};

window.addEventListener("scroll", queueHeroVisualPerspective, { passive: true });
window.addEventListener("resize", queueHeroVisualPerspective);
queueHeroVisualPerspective();

heroVisual3d?.addEventListener("pointerenter", () => {
  heroPointerActive = true;
  heroVisualScene?.classList.add("is-moving");
});

heroVisual3d?.addEventListener("pointermove", (event) => {
  const rect = heroVisual3d.getBoundingClientRect();
  const x = Math.min(1, Math.max(0, (event.clientX - rect.left) / rect.width));
  const y = Math.min(1, Math.max(0, (event.clientY - rect.top) / rect.height));

  applyHeroVisualPerspective({
    rotateX: (0.5 - y) * 18,
    rotateY: (x - 0.5) * 26,
    shineX: x * 100,
    shineY: y * 100,
  });
});

heroVisual3d?.addEventListener("pointerleave", () => {
  heroPointerActive = false;
  heroVisualScene?.classList.remove("is-moving");
  applyHeroVisualPerspective(heroScrollPerspective);
});

menuToggle?.addEventListener("click", () => {
  const open = document.body.classList.toggle("menu-open");
  setBodyScrollLock(open);
  menuToggle.setAttribute("aria-expanded", String(open));
});

document.querySelectorAll(".nav-links a").forEach((link) => {
  link.addEventListener("click", () => {
    document.body.classList.remove("menu-open");
    setBodyScrollLock(false);
    menuToggle?.setAttribute("aria-expanded", "false");
  });
});

document.querySelectorAll("[data-integration-tab]").forEach((button) => {
  button.addEventListener("click", () => {
    const target = button.dataset.integrationTab;
    document.querySelectorAll("[data-integration-tab]").forEach((tab) => {
      const active = tab === button;
      tab.classList.toggle("active", active);
      tab.setAttribute("aria-selected", String(active));
    });
    document.querySelectorAll("[data-integration-panel]").forEach((panel) => {
      const active = panel.dataset.integrationPanel === target;
      panel.classList.toggle("active", active);
      panel.hidden = !active;
      if (active) {
        panel.classList.add("visible");
      }
    });
  });
});

const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("visible");
        observer.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.14 }
);

document.querySelectorAll(".reveal").forEach((el) => observer.observe(el));

const WUPAQ_API_BASE_URL = "https://envios.wupaq.com";

const initCoverageMap = () => {
  const mapEl = document.getElementById("wupaq-map");
  if (!mapEl || typeof L === "undefined" || mapEl.dataset.ready === "true") return;
  mapEl.dataset.ready = "true";

  const hub = { label: "CDMX", lat: 19.4326, lng: -99.1332, hub: true };
  const cities = [
    hub,
    { label: "Monterrey", lat: 25.6866, lng: -100.3161 },
    { label: "Guadalajara", lat: 20.6597, lng: -103.3496 },
    { label: "Tijuana", lat: 32.5149, lng: -117.0382 },
    { label: "Puebla", lat: 19.0414, lng: -98.2063 },
    { label: "Merida", lat: 20.9674, lng: -89.5926 },
    { label: "Cancun", lat: 21.1619, lng: -86.8515 },
    { label: "Queretaro", lat: 20.5888, lng: -100.3899 },
    { label: "Leon", lat: 21.125, lng: -101.6826 },
    { label: "Hermosillo", lat: 29.0729, lng: -110.9626 },
    { label: "Veracruz", lat: 19.1738, lng: -96.1342 },
    { label: "Chihuahua", lat: 28.6353, lng: -106.0691 },
  ];

  const map = L.map(mapEl, {
    attributionControl: true,
    dragging: false,
    scrollWheelZoom: false,
    doubleClickZoom: false,
    boxZoom: false,
    keyboard: false,
    zoomControl: false,
    touchZoom: false,
  }).setView([22.8, -102.2], 5.18);

  L.tileLayer("https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png", {
    attribution: '&copy; OpenStreetMap &copy; CARTO',
    maxZoom: 19,
  }).addTo(map);

  const curve = (from, to) => {
    const points = [];
    const dx = to.lng - from.lng;
    const dy = to.lat - from.lat;
    const bend = 0.18;
    const cx = (from.lng + to.lng) / 2 - dy * bend;
    const cy = (from.lat + to.lat) / 2 + dx * bend;
    for (let i = 0; i <= 32; i += 1) {
      const t = i / 32;
      const lng = (1 - t) * (1 - t) * from.lng + 2 * (1 - t) * t * cx + t * t * to.lng;
      const lat = (1 - t) * (1 - t) * from.lat + 2 * (1 - t) * t * cy + t * t * to.lat;
      points.push([lat, lng]);
    }
    return points;
  };

  cities.filter((city) => !city.hub).forEach((city) => {
    L.polyline(curve(hub, city), {
      color: "#858FED",
      weight: 1.5,
      opacity: 0.72,
      dashArray: "3 7",
      lineCap: "round",
    }).addTo(map);
  });

  cities.forEach((city, index) => {
    const icon = L.divIcon({
      className: "",
      html: `<div class="map-marker${city.hub ? " hub" : ""}" style="--delay:${index * 140}ms"><span class="map-label">${city.label}</span></div>`,
      iconSize: [1, 1],
      iconAnchor: [0, 0],
    });
    L.marker([city.lat, city.lng], { icon, interactive: false }).addTo(map);
  });
};

initCoverageMap();

quoteForm?.addEventListener("input", (event) => {
  const target = event.target;
  if (target.name === "origin" || target.name === "dest") {
    target.value = target.value.replace(/\D/g, "").slice(0, 5);
  }
});

const formatQuotePrice = (price) =>
  new Intl.NumberFormat("es-MX", {
    style: "currency",
    currency: "MXN",
    maximumFractionDigits: 2,
  }).format(Number(price));

quoteForm?.addEventListener("submit", async (event) => {
  event.preventDefault();
  quoteForm.querySelector("button")?.blur();
  const form = new FormData(quoteForm);
  const origin = String(form.get("origin") || "");
  const dest = String(form.get("dest") || "");
  const length = Number(form.get("length"));
  const width = Number(form.get("width"));
  const height = Number(form.get("height"));
  const weight = Number(form.get("weight"));
  const valid =
    origin.length === 5 &&
    dest.length === 5 &&
    length >= 1 &&
    width >= 1 &&
    height >= 1 &&
    weight > 0 &&
    weight <= 100;

  if (!valid) {
    results.innerHTML = '<div class="quote-result"><small>Completa origen, destino, medidas y peso para cotizar.</small></div>';
    return;
  }

  const volumetricWeight = Math.ceil((length * width * height) / 5000);
  const finalWeight = Math.max(Math.ceil(weight), volumetricWeight);

  results.innerHTML = '<div class="quote-result"><small>Calculando tarifas...</small></div>';

  try {
    const response = await fetch("/api/quote", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded",
        Accept: "application/json",
      },
      body: new URLSearchParams({
        from: origin,
        to: dest,
        weight: String(finalWeight),
      }),
    });

    const data = await response.json();

    if (!response.ok || data.error || data.status === "error") {
      results.innerHTML = `<div class="quote-result"><small>${data.message || "Error al obtener cotizaciones."}</small></div>`;
      return;
    }

    if (!Array.isArray(data)) {
      results.innerHTML = '<div class="quote-result"><small>La respuesta de cotizacion no fue valida.</small></div>';
      return;
    }

    const quotes = data
      .filter((item) => item.price && Number(item.price) > 0)
      .sort((a, b) => Number(a.price) - Number(b.price));

    if (!quotes.length) {
      results.innerHTML = '<div class="quote-result"><small>No se encontraron servicios disponibles.</small></div>';
      return;
    }

    const volumetricNote =
      finalWeight > Math.ceil(weight)
        ? `<div class="quote-result note"><small>Peso volumetrico aplicado: ${finalWeight} kg.</small></div>`
        : "";

    results.innerHTML =
      volumetricNote +
      quotes
        .map((item) => {
          const carrierName = item.courier_name || item.courier || "Paqueteria";
          const service = item.service_slug || item.service || "Servicio disponible";
          const estimate = item.service_estimate_date || "";
          const extended = item.extended === true || item.extended === "true" ? " · Zona extendida" : "";
          const logo = item.carrier_logo || `${WUPAQ_API_BASE_URL}/api/carrier_logo/${item.carrier_id}`;

          return `
            <div class="quote-result">
              <img src="${logo}" alt="${carrierName}">
              <small>${carrierName} · ${service}${estimate ? ` · ${estimate}` : ""}${extended}</small>
              <strong>${formatQuotePrice(item.price)}</strong>
            </div>
          `;
        })
        .join("");
  } catch (error) {
    console.error("Quote error", error);
    results.innerHTML = '<div class="quote-result"><small>Ocurrio un error al comunicarse con el servidor.</small></div>';
  }
});

const KATEGORI = [
  { icon: "🚗", label: "Servis Mobil" },
  { icon: "🏍️", label: "Servis Motor" },
  { icon: "🛞", label: "Ganti Ban" },
  { icon: "🎨", label: "Body Repair" },
  { icon: "🔋", label: "Aki & Listrik" },
  { icon: "🧰", label: "Spare Part" },
];

const BENGKEL = [
  {
    nama: "AHASS Sengkaling",
    kategori: "motor",
    rating: 4.8,
    ulasan: 312,
    lokasi: "Dau, Malang · 2.1 km",
    harga: 75000,
    verified: true,
    deskripsi: "Spesialis servis motor matic & manual dengan teknisi tersertifikasi, dilengkapi AC ruang tunggu.",
    img: "https://images.unsplash.com/photo-1599256871439-eb40a5325464?q=80&w=600&auto=format&fit=crop",
  },
  {
    nama: "Auto Jaya Motor",
    kategori: "mobil",
    rating: 4.6,
    ulasan: 188,
    lokasi: "Lowokwaru, Malang · 3.4 km",
    harga: 150000,
    verified: true,
    deskripsi: "Bengkel mobil umum dengan layanan tune-up, balancing, dan ganti oli kerja sama berbagai merek oli.",
    img: "https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?q=80&w=600&auto=format&fit=crop",
  },
  {
    nama: "Berkah Motor",
    kategori: "motor",
    rating: 4.7,
    ulasan: 96,
    lokasi: "Klojen, Malang · 1.5 km",
    harga: 60000,
    verified: false,
    deskripsi: "Layanan servis rutin dan kelistrikan motor, proses cepat dengan estimasi waktu yang transparan.",
    img: "https://images.unsplash.com/photo-1571068316344-75bc76f77890?q=80&w=600&auto=format&fit=crop",
  },
  {
    nama: "Garda Speed Garage",
    kategori: "mobil",
    rating: 4.9,
    ulasan: 245,
    lokasi: "Sukun, Malang · 4.0 km",
    harga: 200000,
    verified: true,
    deskripsi: "Spesialis kaki-kaki dan body repair mobil dengan garansi pengerjaan hingga 30 hari.",
    img: "https://images.unsplash.com/photo-1632823469850-1b7b1e8b7178?q=80&w=600&auto=format&fit=crop",
  },
  {
    nama: "Anwar Jaya Mobil",
    kategori: "mobil",
    rating: 4.5,
    ulasan: 152,
    lokasi: "Blimbing, Malang · 2.8 km",
    harga: 120000,
    verified: false,
    deskripsi: "Bengkel keluarga dengan layanan servis berkala dan pengecekan gratis sebelum perbaikan.",
    img: "https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=600&auto=format&fit=crop",
  },
  {
    nama: "Rapid Wheel Service",
    kategori: "khusus",
    rating: 4.4,
    ulasan: 64,
    lokasi: "Kedungkandang, Malang · 5.2 km",
    harga: 90000,
    verified: true,
    deskripsi: "Layanan spooring, balancing, dan ganti ban untuk mobil maupun motor, antrian online tersedia.",
    img: "https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?q=80&w=600&auto=format&fit=crop",
  },
];

let state = {
  ratingMin: 3.0,
  jenis: { mobil: true, motor: true, khusus: true },
  sort: "rekomendasi",
  page: 1,
  perPage: 4,
};

function formatHarga(n) {
  return "Mulai Rp" + n.toLocaleString("id-ID");
}

function bintang(rating) {
  return `★ <strong>${rating.toFixed(1)}</strong>`;
}

function buatKartuBengkel(b) {
  const div = document.createElement("div");
  div.className = "bengkel-card";
  div.innerHTML = `
    <img class="bengkel-card__img" src="${b.img}" alt="Foto ${b.nama}" loading="lazy">
    <div class="bengkel-card__body">
      <div class="bengkel-card__top">
        <div>
          <span class="bengkel-card__name">${b.nama}</span>
          ${b.verified ? '<span class="badge-verified">✓ Terverifikasi</span>' : ""}
        </div>
      </div>
      <div class="bengkel-card__rating">${bintang(b.rating)} <span>· ${b.ulasan} ulasan</span> <span>· 📍 ${b.lokasi}</span></div>
      <p class="bengkel-card__desc">${b.deskripsi}</p>
      <div class="bengkel-card__actions">
        <span class="bengkel-card__price">${formatHarga(b.harga)}</span>
        <button class="btn btn--outline btn--sm" type="button">Detail</button>
        <button class="btn btn--primary btn--sm" type="button">Booking</button>
      </div>
    </div>
  `;
  return div;
}

function renderKategori() {
  const grid = document.getElementById("categoryGrid");
  if (!grid) return;
  grid.innerHTML = "";
  KATEGORI.forEach((k) => {
    const card = document.createElement("div");
    card.className = "category-card";
    card.innerHTML = `<div class="category-card__icon">${k.icon}</div><span>${k.label}</span>`;
    card.addEventListener("click", () => gotoPage("bengkel"));
    grid.appendChild(card);
  });
}

function renderBerandaList() {
  const wrap = document.getElementById("bengkelListBeranda");
  if (!wrap) return;
  wrap.innerHTML = "";
  BENGKEL.slice(0, 3).forEach((b) => wrap.appendChild(buatKartuBengkel(b)));
}

function dataTersaring() {
  let data = BENGKEL.filter((b) => state.jenis[b.kategori] && b.rating >= state.ratingMin);

  if (state.sort === "rating") {
    data = data.slice().sort((a, b) => b.rating - a.rating);
  } else if (state.sort === "harga") {
    data = data.slice().sort((a, b) => a.harga - b.harga);
  }
  return data;
}

function renderListing() {
  const data = dataTersaring();
  const totalPage = Math.max(1, Math.ceil(data.length / state.perPage));
  if (state.page > totalPage) state.page = totalPage;

  const start = (state.page - 1) * state.perPage;
  const pageData = data.slice(start, start + state.perPage);

  const wrap = document.getElementById("bengkelListFull");
  if (!wrap) return;
  wrap.innerHTML = "";
  if (pageData.length === 0) {
    wrap.innerHTML = '<p style="color:var(--muted);padding:24px 0;">Tidak ada bengkel yang cocok dengan filter ini. Coba ubah filter kamu.</p>';
  } else {
    pageData.forEach((b) => wrap.appendChild(buatKartuBengkel(b)));
  }

  const resultCount = document.getElementById("resultCount");
  if (resultCount) {
    resultCount.textContent = `Menampilkan ${pageData.length} dari ${data.length} bengkel`;
  }
  renderPagination(totalPage);
}

function renderPagination(totalPage) {
  const pag = document.getElementById("pagination");
  if (!pag) return;
  pag.innerHTML = "";
  for (let i = 1; i <= totalPage; i++) {
    const btn = document.createElement("button");
    btn.textContent = i;
    if (i === state.page) btn.classList.add("is-active");
    btn.addEventListener("click", () => {
      state.page = i;
      renderListing();
    });
    pag.appendChild(btn);
  }
}

function initFilterControls() {
  document.querySelectorAll('[data-filter]').forEach((cb) => {
    cb.addEventListener("change", (e) => {
      state.jenis[e.target.dataset.filter] = e.target.checked;
      state.page = 1;
      renderListing();
    });
  });

  document.querySelectorAll("#ratingChips .chip").forEach((chip) => {
    chip.addEventListener("click", () => {
      document.querySelectorAll("#ratingChips .chip").forEach((c) => c.classList.remove("is-active"));
      chip.classList.add("is-active");
      state.ratingMin = parseFloat(chip.dataset.rating);
      state.page = 1;
      renderListing();
    });
  });

  const defaultChip = document.querySelector('#ratingChips .chip[data-rating="3.0"]');
  if (defaultChip) {
    defaultChip.classList.add("is-active");
  }

  const sortSelect = document.getElementById("sortSelect");
  if (sortSelect) {
    sortSelect.addEventListener("change", (e) => {
      state.sort = e.target.value;
      state.page = 1;
      renderListing();
    });
  }

  const resetButton = document.getElementById("resetFilter");
  if (resetButton) {
    resetButton.addEventListener("click", () => {
      state = { ratingMin: 3.0, jenis: { mobil: true, motor: true, khusus: true }, sort: "rekomendasi", page: 1, perPage: 4 };
      document.querySelectorAll('[data-filter]').forEach((cb) => (cb.checked = true));
      document.querySelectorAll("#ratingChips .chip").forEach((c) => c.classList.remove("is-active"));
      const chip = document.querySelector('#ratingChips .chip[data-rating="3.0"]');
      if (chip) chip.classList.add("is-active");
      if (sortSelect) sortSelect.value = "rekomendasi";
      const filterMin = document.getElementById("filterMin");
      const filterMax = document.getElementById("filterMax");
      if (filterMin) filterMin.value = "";
      if (filterMax) filterMax.value = "";
      renderListing();
    });
  }
}

function gotoPage(name) {
  document.querySelectorAll(".page").forEach((p) => p.classList.remove("is-active"));
  const target = document.getElementById("page-" + name);
  if (target) target.classList.add("is-active");

  document.querySelectorAll(".navlink").forEach((a) => {
    a.classList.toggle("is-active", a.dataset.nav === name);
  });

  const navlinks = document.getElementById("navlinks");
  if (navlinks) navlinks.classList.remove("is-open");
  window.scrollTo({ top: 0, behavior: "auto" });
}

function initNavigasi() {
  document.querySelectorAll("[data-nav]").forEach((el) => {
    el.addEventListener("click", (e) => {
      e.preventDefault();
      gotoPage(el.dataset.nav);
    });
  });

  const navtoggle = document.getElementById("navtoggle");
  if (navtoggle) {
    navtoggle.addEventListener("click", () => {
      const navlinks = document.getElementById("navlinks");
      if (navlinks) navlinks.classList.toggle("is-open");
    });
  }
}

function initSearchForms() {
  const formBeranda = document.getElementById("searchForm");
  if (formBeranda) {
    formBeranda.addEventListener("submit", (e) => {
      e.preventDefault();
      const lokasi = document.getElementById("searchLokasi").value.trim();
      const listingLokasi = document.getElementById("listingLokasi");
      if (listingLokasi) listingLokasi.value = lokasi;
      gotoPage("bengkel");
      renderListing();
    });
  }

  const formListing = document.getElementById("searchFormListing");
  if (formListing) {
    formListing.addEventListener("submit", (e) => {
      e.preventDefault();
      state.page = 1;
      renderListing();
    });
  }
}

function initNewsletterForms() {
  document.querySelectorAll(".newsletter").forEach((form) => {
    const input = form.querySelector("input[type='email']");
    if (!input) return;

    const feedback = form.querySelector(".newsletter__feedback") || document.createElement("p");
    if (!form.querySelector(".newsletter__feedback")) {
      feedback.className = "newsletter__feedback";
      feedback.setAttribute("aria-live", "polite");
      form.appendChild(feedback);
    }

    const defaultPlaceholder = input.dataset.placeholder || "Masukkan email kamu";
    const successPlaceholder = input.dataset.successPlaceholder || "Terima kasih, sudah terdaftar!";

    input.addEventListener("input", () => {
      input.style.borderColor = "";
      feedback.textContent = "";
      feedback.classList.remove("is-error", "is-success");
      input.placeholder = defaultPlaceholder;
    });

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      const email = input.value.trim();
      const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);

      if (!valid) {
        input.style.borderColor = "#e0432f";
        input.placeholder = "Masukkan email yang valid";
        feedback.textContent = "Format email tidak valid.";
        feedback.classList.remove("is-success");
        feedback.classList.add("is-error");
        return;
      }

      input.style.borderColor = "";
      input.value = "";
      input.placeholder = successPlaceholder;
      feedback.textContent = "Berhasil mendaftar newsletter.";
      feedback.classList.remove("is-error");
      feedback.classList.add("is-success");
    });
  });
}

document.addEventListener("DOMContentLoaded", () => {
  renderKategori();
  renderBerandaList();
  renderListing();
  initFilterControls();
  initNavigasi();
  initSearchForms();
  initNewsletterForms();
});

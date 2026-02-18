// ==============================
//  NAVBAR ACTIVE & UNDERLINE ANIMATION
// ==============================
const navItems = document.querySelectorAll('.nav-item');
const navIndicator = document.querySelector('.nav-indicator');

function updateIndicator(element) {
  if (!element || !navIndicator) return;
  const link = element.querySelector('a');
  if (!link) return;

  const linkRect = link.getBoundingClientRect();
  const navRect = element.parentElement.getBoundingClientRect();

  navIndicator.style.width = `${linkRect.width}px`;
  navIndicator.style.left = `${linkRect.left - navRect.left}px`;
}

navItems.forEach(item => {
  item.addEventListener('click', () => {
    navItems.forEach(i => i.classList.remove('active'));
    item.classList.add('active');
    updateIndicator(item);
  });
});

// Deteksi halaman aktif otomatis berdasar URL
window.addEventListener('DOMContentLoaded', () => {
  const currentPage = window.location.pathname.split("/").pop();
  let matchedItem = null;

  navItems.forEach(item => {
    const link = item.querySelector("a");
    const href = link.getAttribute("href");
    if (href === currentPage || (href === 'index.php' && currentPage === '')) {
      matchedItem = item;
      navItems.forEach(i => i.classList.remove("active"));
      item.classList.add("active");
    }
  });

  requestAnimationFrame(() => {
    const activeItem = matchedItem || document.querySelector('.nav-item.active');
    if (activeItem) updateIndicator(activeItem);
  });
});

window.addEventListener('resize', () => {
  const activeItem = document.querySelector('.nav-item.active');
  if (activeItem) updateIndicator(activeItem);
});


// ==============================
//  INFINITE CAROUSEL + AUTOPLAY (PAUSE SAAT HOVER)
// ==============================
const carousels = document.querySelectorAll('.carousel-container');

carousels.forEach(container => {
  const carousel = container.querySelector('.carousel');
  const prevBtn = container.querySelector('.prev-btn');
  const nextBtn = container.querySelector('.next-btn');
  if (!carousel || !prevBtn || !nextBtn) return;

  const originals = Array.from(carousel.children);
  const totalCards = originals.length;
  let cardWidth = originals[0].offsetWidth + 20;

  function ensureEnoughClones() {
    const containerWidth = container.offsetWidth;
    cardWidth = originals[0].offsetWidth + 20;
    const visible = Math.ceil(containerWidth / cardWidth);
    const minTotal = totalCards * 2 + visible;

    if (carousel.children.length >= minTotal) return;
    let i = 0;
    while (carousel.children.length < minTotal) {
      const clone = originals[i % totalCards].cloneNode(true);
      carousel.appendChild(clone);
      i++;
    }
  }
  ensureEnoughClones();

  let currentIndex = 0;
  let isTransitioning = false;
  let autoSlide;

  function goTo(index) {
    if (isTransitioning) return;
    isTransitioning = true;

    carousel.style.transition = "transform 0.45s ease";
    carousel.style.transform = `translateX(-${index * cardWidth}px)`;

    setTimeout(() => {
      const loopPoint = totalCards;
      if (index >= loopPoint) {
        carousel.style.transition = "none";
        currentIndex = 0;
        carousel.style.transform = `translateX(0px)`;
      } else if (index < 0) {
        carousel.style.transition = "none";
        currentIndex = loopPoint - 1;
        carousel.style.transform = `translateX(-${currentIndex * cardWidth}px)`;
      }
      isTransitioning = false;
    }, 460);
  }

  function next() { currentIndex++; goTo(currentIndex); }
  function prev() { currentIndex--; goTo(currentIndex); }

  prevBtn.addEventListener('click', () => { prev(); restartAuto(); });
  nextBtn.addEventListener('click', () => { next(); restartAuto(); });

  function startAuto() {
    stopAuto();
    autoSlide = setInterval(next, 3000);
  }

  function stopAuto() {
    if (autoSlide) clearInterval(autoSlide);
  }

  function restartAuto() {
    stopAuto();
    startAuto();
  }

  container.addEventListener('mouseenter', stopAuto);
  container.addEventListener('mouseleave', startAuto);

  window.addEventListener('resize', () => {
    carousel.style.transition = "none";
    ensureEnoughClones();
    carousel.style.transform = `translateX(-${currentIndex * (originals[0].offsetWidth + 20)}px)`;
  });

  startAuto();
});


// ==============================
//  VIDEO POPUP DENGAN DESKRIPSI & BACKGROUND BLUR (VERSI FIXED)
// ==============================

const popup = document.getElementById('video-popup');
const popupTitle = document.getElementById('popup-title');
const popupDesc = document.getElementById('popup-desc');
const closeBtn = document.getElementById('close-popup');
const videoFrame = document.querySelector('.video-frame'); // ✅ kontainer untuk video/iframe

if (popup && closeBtn && videoFrame) {
  document.addEventListener('click', e => {
    const card = e.target.closest('.video-card');
    if (!card) return;

    const videoUrl = card.dataset.video;
    const videoTitle = card.dataset.title || 'Video Edukasi';
    const videoDesc = card.dataset.desc || 'Deskripsi tidak tersedia.';

    // tampilkan popup
    popup.style.display = 'flex';
    popup.classList.add('show'); // opsional untuk animasi CSS
    document.body.style.overflow = 'hidden'; // cegah scroll

    popupTitle.textContent = videoTitle;
    popupDesc.textContent = videoDesc;

    // hapus isi lama dulu (biar tidak ganda)
    videoFrame.innerHTML = '';

    // tampilkan video baru
    if (videoUrl.endsWith('.mp4') || videoUrl.endsWith('.webm') || videoUrl.endsWith('.mkv')) {
      videoFrame.innerHTML = `
        <video controls autoplay style="width:100%;border-radius:12px;">
          <source src="${videoUrl}" type="video/mp4">
          Browser kamu tidak mendukung tag video.
        </video>`;
    } else if (videoUrl.includes('youtube.com') || videoUrl.includes('youtu.be')) {
      const embedUrl = videoUrl.replace('watch?v=', 'embed/');
      videoFrame.innerHTML = `
        <iframe width="100%" height="400" src="${embedUrl}" frameborder="0" allowfullscreen></iframe>`;
    }
  });

  closeBtn.addEventListener('click', () => {
    popup.style.display = 'none';
    popup.classList.remove('show');
    document.body.style.overflow = ''; // kembalikan scroll
    videoFrame.innerHTML = ''; // hapus isi popup
  });
}


// ==============================
//  FADE-IN ON SCROLL EFFECT
// ==============================
const fadeElements = document.querySelectorAll('.carousel-section, .edukasi-section, .footer');

function handleScrollAnimation() {
  const triggerBottom = window.innerHeight * 0.85;
  fadeElements.forEach(el => {
    const elTop = el.getBoundingClientRect().top;
    if (elTop < triggerBottom) el.classList.add('show');
    else el.classList.remove('show');
  });
}

window.addEventListener('scroll', handleScrollAnimation);
window.addEventListener('load', handleScrollAnimation);


// ==============================
//  PENCARIAN EDUKASI (REALTIME FILTER + INFO ANIMASI + FIXED SIZE)
// ==============================
const searchInput = document.getElementById('searchInput');
const resultInfo = document.getElementById('result-info');
const cards = document.querySelectorAll('.edu-card');

if (searchInput) {
  searchInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter') {
      const filter = searchInput.value.trim().toLowerCase();
      let visibleCount = 0;

      cards.forEach(card => {
        const title = card.dataset.title?.toLowerCase() || '';
        const desc = card.dataset.desc?.toLowerCase() || '';

        if (title.includes(filter) || desc.includes(filter)) {
          card.style.display = 'block';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });

      // Tampilkan teks hasil pencarian
      if (filter === '') {
        resultInfo.textContent = '';
        resultInfo.classList.remove('show');
      } else {
        resultInfo.textContent = visibleCount > 0
          ? `Menampilkan ${visibleCount} hasil untuk "${filter}"`
          : `Tidak ditemukan hasil untuk "${filter}"`;

        resultInfo.classList.add('show');
      }
    }
  });
}

let clickCount = 0;
let clickTimer = null;
const logo = document.getElementById('adminLogo');

if (logo) {
  logo.addEventListener('click', () => {
    clickCount++;

    // Animasi klik ringan setiap klik
    const img = logo.querySelector('img');
    img.style.transition = 'transform 0.2s ease';
    img.style.transform = 'scale(0.9)';
    setTimeout(() => img.style.transform = 'scale(1)', 150);

    // Reset hitungan klik setelah 3 detik
    if (clickTimer) clearTimeout(clickTimer);
    clickTimer = setTimeout(() => (clickCount = 0), 3000);

    // Kalau sudah klik 5x dalam 3 detik
    if (clickCount >= 5) {
      clickCount = 0;

      // Efek rahasia saat mode admin aktif
      img.style.transition = 'transform 0.6s ease';
      img.style.transform = 'scale(1.3) rotate(360deg)';

      // Tampilkan pesan kecil (opsional)
      const hint = document.createElement('div');
      hint.textContent = '🔐 Mode Admin Aktif...';
      hint.style.position = 'fixed';
      hint.style.top = '20px';
      hint.style.left = '50%';
      hint.style.transform = 'translateX(-50%)';
      hint.style.background = 'rgba(0,0,0,0.7)';
      hint.style.color = '#fff';
      hint.style.padding = '10px 20px';
      hint.style.borderRadius = '10px';
      hint.style.fontSize = '1rem';
      hint.style.zIndex = '10000';
      hint.style.opacity = '0';
      hint.style.transition = 'opacity 0.5s ease';
      document.body.appendChild(hint);
      setTimeout(() => hint.style.opacity = '1', 100);
      setTimeout(() => hint.style.opacity = '0', 1800);
      setTimeout(() => hint.remove(), 2200);

      // Redirect ke halaman login admin setelah animasi
      setTimeout(() => {
        window.location.href = 'login_admin.php';
      }, 1200);
    }
  });
}

function logoutAdmin() {
  if (confirm("Apakah kamu yakin ingin logout dari mode admin?")) {
    window.location.href = "logout.php"; // arahkan ke file logout nanti
  }
}

// ==============================
//  HAPUS EDUKASI (Popup Fix)
// ==============================
document.addEventListener('DOMContentLoaded', () => {
  const deleteModeBtn = document.getElementById('deleteModeBtn');
  const deleteActions = document.getElementById('deleteActions');
  const eduCards = document.querySelectorAll('.edu-card-link');
  const popupDelete = document.getElementById('popup-edukasi');
  const yesDelete = document.getElementById('btn-ya-edukasi');
  const noDelete = document.getElementById('btn-tidak-edukasi');
  const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
  const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');

  if (!deleteModeBtn) return;

  let deleteMode = false;
  let selectedIds = [];

  // Toggle mode hapus
  deleteModeBtn.addEventListener('click', e => {
    e.stopPropagation();
    deleteMode = !deleteMode;
    deleteActions.style.display = deleteMode ? 'flex' : 'none';
    document.querySelectorAll('.check-circle').forEach(c => {
      c.style.display = deleteMode ? 'flex' : 'none';
    });

    if (!deleteMode) {
      selectedIds = [];
      eduCards.forEach(card => card.classList.remove('selected'));
    }
  });

  // Klik kartu (supaya popup gak ilang)
  eduCards.forEach(card => {
    card.addEventListener('click', e => {
      if (!deleteMode) return;
      e.preventDefault();        // 🔒 cegah buka halaman
      e.stopPropagation();       // 🔒 cegah event nembus ke dokumen
      card.classList.toggle('selected');
      const id = card.dataset.id;
      if (card.classList.contains('selected')) selectedIds.push(id);
      else selectedIds = selectedIds.filter(v => v !== id);
    });
  });

  // Tombol "Hapus"
  confirmDeleteBtn?.addEventListener('click', e => {
    e.preventDefault();
    e.stopPropagation();
    if (selectedIds.length === 0) {
      alert('Pilih minimal satu konten yang ingin dihapus.');
      return;
    }

    // tampilkan popup dengan animasi
    popupDelete.style.display = 'flex';
    popupDelete.classList.add('show');

    const box = popupDelete.querySelector('.popup-box');
    box.style.animation = 'none';
    box.offsetHeight;
    box.style.animation = 'fadeIn 0.3s ease forwards';
  });

  // Tombol "Tidak" (tutup popup)
  noDelete?.addEventListener('click', e => {
    e.preventDefault();
    e.stopPropagation();
    popupDelete.style.display = 'none';
    popupDelete.classList.remove('show');
  });

  // Tombol "Ya" (hapus)
  yesDelete?.addEventListener('click', e => {
    e.preventDefault();
    e.stopPropagation();
    popupDelete.style.display = 'none';
    popupDelete.classList.remove('show');
    if (selectedIds.length > 0) {
      window.location.href = 'hapus_edukasi.php?ids=' + selectedIds.join(',');
    }
  });

  // Tombol "Batal"
  cancelDeleteBtn?.addEventListener('click', e => {
    e.preventDefault();
    e.stopPropagation();
    deleteMode = false;
    deleteActions.style.display = 'none';
    document.querySelectorAll('.check-circle').forEach(c => (c.style.display = 'none'));
    eduCards.forEach(card => card.classList.remove('selected'));
    selectedIds = [];
  });
});


  // ==============================
  //  BAGIAN HAPUS VIDEO
  // ==============================
  let idVideoTerhapus = null;

  function hapusVideo(id, event) {
    event.stopPropagation();
    idVideoTerhapus = id;

    const popup = document.getElementById('popup-video');
    popup.style.display = 'flex';
    popup.classList.add('show');

    const box = popup.querySelector('.popup-box');
    box.style.animation = 'none';
    box.offsetHeight;
    box.style.animation = 'scaleUp 0.35s ease forwards';
  }

  window.hapusVideo = hapusVideo; // 🔧 biar bisa dipanggil dari HTML (onclick)

  const popupVideo = document.getElementById('popup-video');
  if (popupVideo) {
    const btnYa = document.getElementById('btn-ya-video');
    const btnTidak = document.getElementById('btn-tidak-video');

    btnTidak.addEventListener('click', () => {
      popupVideo.style.display = 'none';
      popupVideo.classList.remove('show');
      idVideoTerhapus = null;
    });

    btnYa.addEventListener('click', () => {
      if (!idVideoTerhapus) return;
      fetch('hapus_video.php?id=' + idVideoTerhapus)
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          location.reload();
        })
        .catch(err => alert('Gagal menghapus video: ' + err.message))
        .finally(() => {
          popupVideo.style.display = 'none';
          popupVideo.classList.remove('show');
          idVideoTerhapus = null;
        });
    });
  }
;
// ===== Animasi Gambar Tentang Kami =====
document.addEventListener("DOMContentLoaded", () => {
  const animImgs = document.querySelectorAll(".anim-img");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
      } else {
        entry.target.classList.remove("show");
      }
    });
  }, { threshold: 0.2 });

  animImgs.forEach(img => observer.observe(img));

  // efek zoom halus dinamis
  setInterval(() => {
    animImgs.forEach((img, i) => {
      if (img.classList.contains("show")) {
        img.style.transform = `scale(${1 + Math.sin(Date.now() / 1000 + i) * 0.2})`;
      }
    });
  }, 10);
});

document.addEventListener("DOMContentLoaded", () => {
  // Ambil API key dari config.js (file terpisah yang tidak di-upload ke GitHub)
  const apiKey = typeof CONFIG !== 'undefined' ? CONFIG.OPENWEATHER_API_KEY : '';
  const lat = -8.2003; // koordinat Pantai Sedahan
  const lon = 110.6459;

  // elemen untuk menampilkan hasil
  const cuacaEl = document.querySelector(".cuaca");
  const suhuEl  = document.querySelector(".suhu");
  const anginEl = document.querySelector(".angin");
  const ombakEl = document.querySelector(".ombak");

  // fungsi ambil data cuaca
  function updateCuaca() {
    fetch(`https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&appid=${apiKey}&units=metric&lang=id`)
      .then(res => res.json())
      .then(data => {
        console.log(data);

        if (data.cod !== 200) throw new Error(data.message);

        const cuaca = data.weather[0].description;
        const suhu  = data.main.temp.toFixed(1);
        const angin = data.wind.speed.toFixed(2);
        const ombak = angin <= 10 ? "Tenang" : angin <= 20 ? "Sedang" : "Tinggi";

        cuacaEl.textContent = `Cuaca: ${cuaca}`;
        suhuEl.textContent  = `Suhu: ${suhu}°C`;
        anginEl.textContent = `Angin: ${angin} KM/jam`;
        ombakEl.textContent = `Ombak: ${ombak}`;
      })
      .catch(err => {
        console.error("Gagal mengambil data cuaca:", err);
        cuacaEl.textContent = "Cuaca: -";
        suhuEl.textContent  = "Suhu: -";
        anginEl.textContent = "Angin: -";
        ombakEl.textContent = "Ombak: -";
      });
  }

  // Jalankan pertama kali
  updateCuaca();

  // Update setiap 15 menit
  setInterval(updateCuaca, 15 * 60 * 1000);
});

document.addEventListener("DOMContentLoaded", () => {
  const simpanBtn = document.getElementById("simpanBtn");
  const unggahBtn = document.getElementById("unggahBtn");
  const batalBtn = document.getElementById("batalBtn");
  const preview = document.getElementById("previewContent");

  // === Tombol SIMPAN (preview map) ===
  simpanBtn.addEventListener("click", () => {
    const nama = document.getElementById("namaPantai").value.trim();
    const alamat = document.getElementById("alamatPantai").value.trim();
    let link = document.getElementById("linkMap").value.trim();

    if (!nama || !alamat || !link) {
      preview.innerHTML = `<p style="color:#c9302c;font-weight:600;">⚠️ Harap isi semua field terlebih dahulu!</p>`;
      return;
    }


// 🔹 Konversi otomatis link Google Maps ke embed
if (link.includes("maps.app.goo.gl")) {
  link = `https://www.google.com/maps?q=${encodeURIComponent(nama + ' ' + alamat)}&output=embed`;
} else if (link.includes("google.com/maps")) {
  if (!link.includes("output=embed")) {
    link = link.split("?")[0] + "?output=embed";
  }
} else {
  link = `https://www.google.com/maps?q=${encodeURIComponent(link)}&output=embed`;
}


    preview.innerHTML = `
      <h4 style="color:#0a3c8a;font-weight:700;">${nama}</h4>
      <p style="margin:4px 0 10px;">${alamat}</p>
      <iframe src="${link}" allowfullscreen="" loading="lazy"></iframe>
    `;
  });

  // === Tombol UNGGAH (simulasi submit ke zona-aman.php) ===
  unggahBtn.addEventListener("click", () => {
    alert("✅ Data peta berhasil diunggah!");
    window.location.href = "zona-aman.php";
  });

  // === Tombol BATAL (reset & balik) ===
  batalBtn.addEventListener("click", () => {
    if (confirm("Apakah kamu yakin ingin membatalkan input data?")) {
      document.getElementById("namaPantai").value = "";
      document.getElementById("alamatPantai").value = "";
      document.getElementById("linkMap").value = "";
      preview.innerHTML = `<p class="placeholder">Belum ada data peta yang dimasukkan.</p>`;
      window.location.href = "zona-aman.php";
    }
  });
});
window.addEventListener("scroll", () => {
  const hero = document.querySelector(".hero");
  const heroImage = document.querySelector(".hero-image");

  if (!hero || !heroImage) return;

  // Pastikan efek hanya aktif saat masih di dalam hero section
  const rect = hero.getBoundingClientRect();
  const windowHeight = window.innerHeight;

  if (rect.top <= windowHeight && rect.bottom >= 0) {
    const scrollPos = window.pageYOffset - hero.offsetTop;
    heroImage.style.transform = `translateY(${scrollPos * 0.4}px)`;
  }
});

window.addEventListener("scroll", () => {
  const navbar = document.querySelector(".navbar");
  if (window.scrollY > 50) {
    navbar.classList.add("scrolled");
  } else {
    navbar.classList.remove("scrolled");
  }
});

document.addEventListener("DOMContentLoaded", () => {
  const section = document.querySelector(".lifeguard-carousel");
  if (!section) return;

  const cards = Array.from(document.querySelectorAll(".lifeguard-card"));
  const nextBtn = section.querySelector(".next");
  const prevBtn = section.querySelector(".prev");

  if (!cards.length || !nextBtn || !prevBtn) return;

  let index = 0;
  let autoSlide;

  const updateCards = () => {
    const total = cards.length;

    cards.forEach((card, i) => {
      card.className = "lifeguard-card";
      const pos = (i - index + total) % total;

      if (pos === 0) card.classList.add("active");
      else if (pos === 1) card.classList.add("next");
      else if (pos === total - 1) card.classList.add("prev");
      else if (pos === 2) card.classList.add("right-hidden");
      else if (pos === total - 2) card.classList.add("left-hidden");
      else card.style.opacity = "0";
    });
  };

  const nextSlide = () => {
    index = (index + 1) % cards.length;
    updateCards();
  };

  const prevSlide = () => {
    index = (index - 1 + cards.length) % cards.length;
    updateCards();
  };

  nextBtn.addEventListener("click", nextSlide);
  prevBtn.addEventListener("click", prevSlide);

  // Auto-slide setiap 4 detik
  const startAutoSlide = () => {
    stopAutoSlide(); // pastikan tidak dobel
    autoSlide = setInterval(nextSlide, 4000);
  };

  const stopAutoSlide = () => {
    if (autoSlide) clearInterval(autoSlide);
  };

  // hentikan auto-slide kalau user klik tombol
  nextBtn.addEventListener("mouseenter", stopAutoSlide);
  prevBtn.addEventListener("mouseenter", stopAutoSlide);
  section.addEventListener("mouseenter", stopAutoSlide);
  section.addEventListener("mouseleave", startAutoSlide);

  updateCards();
  startAutoSlide();
});

// ==============================
// LAPOR SEKARANG PAGE
// ==============================
document.addEventListener("DOMContentLoaded", () => {
  const kabupatenSelect = document.getElementById("kabupatenSelect");
  const rsList = document.getElementById("rsList");

  if (!kabupatenSelect || !rsList) return; // biar gak error di halaman lain

  const dataRS = {
    gunungkidul: [
      { nama: "RSUD Wonosari", telp: "(0274) 391007" },
      { nama: "RS Islam Gunungkidul", telp: "0274-2910151" },
      { nama: "RS Bethesda Wonosari", telp: "0852 9291 2828" },
      { nama: "RS Pelita Husada", telp: "(0274) 393444" },
      { nama: "RS PKU Muhammadiyah Wonosari", telp: "(0274) 393379" },
    ],
    sleman: [
      { nama: "RSUD Sleman", telp: "(0274) 868440" },
      { nama: "RS Panti Nugroho", telp: "(0274) 888079" },
      { nama: "RS Mitra Paramedika", telp: "(0274) 4340155" },
      { nama: "RS Hermina Sleman", telp: "(0274) 999222" },
      { nama: "RS JIH Yogyakarta", telp: "(0274) 4463535" },
    ],
    bantul: [
      { nama: "RSUD Panembahan Senopati", telp: "(0274) 367381" },
      { nama: "RS PKU Muhammadiyah Bantul", telp: "(0274) 367394" },
      { nama: "RS Nur Hidayah", telp: "(0274) 367674" },
      { nama: "RS Elisabeth Bantul", telp: "(0274) 367123" },
    ],
    kulonprogo: [
      { nama: "RSUD Wates", telp: "(0274) 773169" },
      { nama: "RS Kharisma Paramedika", telp: "(0274) 773879" },
      { nama: "RS Rizki Amalia", telp: "(0274) 778557" },
      { nama: "RS Nyi Ageng Serang", telp: "(0274) 777800" },
    ],
    yogyakarta: [
      { nama: "RSUP Dr. Sardjito", telp: "(0274) 631190" },
      { nama: "RS Bethesda Yogyakarta", telp: "(0274) 586688" },
      { nama: "RS Panti Rapih", telp: "(0274) 563333" },
      { nama: "RS PKU Muhammadiyah Yogyakarta", telp: "(0274) 553118" },
      { nama: "RS Siloam Yogyakarta", telp: "(0274) 8000100" },
    ],
  };

  const renderRS = (kabupaten) => {
    const rumahSakit = dataRS[kabupaten];
    rsList.innerHTML = rumahSakit
      .map(
        (rs) => `
        <div class="rs-item">
          <span>${rs.nama}</span>
          <span class="dots">:</span>
          <a href="tel:${rs.telp.replace(/[^0-9]/g, '')}">${rs.telp}</a>
        </div>
      `
      )
      .join("");
  };

  kabupatenSelect.addEventListener("change", (e) => renderRS(e.target.value));

  // Default tampil Gunungkidul
  renderRS("gunungkidul");
});

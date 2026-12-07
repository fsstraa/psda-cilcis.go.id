/**
 * ------------------------------------------------------------------------------
 * 2. HERO BANNER & AUTO-SLIDER (MAKSIMAL 5 FOTO, ROTASI 2 DETIK)
 * ------------------------------------------------------------------------------
 */
function renderHeroContent() {
  const h = currentPSDAData.hero;
  if (!h) return;

  const heroBadge = document.getElementById('heroBadge');
  const heroTagline = document.getElementById('heroTagline');
  const heroDeskripsi = document.getElementById('heroDeskripsi');

  if (heroBadge) heroBadge.textContent = h.badge;
  if (heroTagline) heroTagline.textContent = h.tagline;
  if (heroDeskripsi) heroDeskripsi.textContent = h.deskripsi;
}

function initHeroSlider() {
  const container = document.getElementById('heroSliderContainer');
  if (!container || !currentPSDAData.hero || !currentPSDAData.hero.sliderImages) return;

  container.innerHTML = '';
  // Batasi maksimal 5 foto
  const images = currentPSDAData.hero.sliderImages.slice(0, 5);
  if (images.length === 0) return;

  images.forEach((item, index) => {
    const slide = document.createElement('div');
    slide.className = `hero-slide ${index === 0 ? 'active' : ''}`;
    slide.innerHTML = `
      <img src="${escapeHtml(item.url)}" alt="${escapeHtml(item.judul)}" class="w-full h-full object-cover" onerror="handleImgError(this)">
      <div class="absolute bottom-8 right-8 hidden md:block bg-black/60 backdrop-blur-md px-4 py-2.5 rounded-2xl border border-white/10 text-white max-w-sm">
        <p class="text-xs font-bold text-jabar-gold">${escapeHtml(item.judul)}</p>
        <p class="text-[11px] text-slate-300 mt-0.5">${escapeHtml(item.keterangan || '')}</p>
      </div>
    `;
    container.appendChild(slide);
  });

  currentHeroSlideIndex = 0;

  const dots = document.getElementById('heroSlideIndicators');
  if (dots) {
    dots.innerHTML = '';
    images.forEach((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.setAttribute('aria-label', `Foto ${i + 1}`);
      b.className = `h-2.5 rounded-full transition-all ${i === 0 ? 'w-6 bg-jabar-gold' : 'w-2.5 bg-white/60'}`;
      b.onclick = () => { setHeroSlide(i); startHeroAutoSlide(); };
      dots.appendChild(b);
    });
  }

  container.onmouseenter = () => { if (heroSlideTimer) clearInterval(heroSlideTimer); };
  container.onmouseleave = () => startHeroAutoSlide();
  startHeroAutoSlide();
}

function setHeroSlide(index) {
  const container = document.getElementById('heroSliderContainer');
  if (!container) return;
  const slides = container.querySelectorAll('.hero-slide');
  if (!slides.length || index >= slides.length) return;
  slides[currentHeroSlideIndex].classList.remove('active');
  currentHeroSlideIndex = index;
  slides[currentHeroSlideIndex].classList.add('active');
  const dots = document.querySelectorAll('#heroSlideIndicators button');
  dots.forEach((d, i) => {
    d.className = `h-2.5 rounded-full transition-all ${i === index ? 'w-6 bg-jabar-gold' : 'w-2.5 bg-white/60'}`;
  });
}

function startHeroAutoSlide() {
  if (heroSlideTimer) clearInterval(heroSlideTimer);
  heroSlideTimer = setInterval(() => {
    const container = document.getElementById('heroSliderContainer');
    const slides = container ? container.querySelectorAll('.hero-slide') : [];
    if (slides.length < 2) return;
    setHeroSlide((currentHeroSlideIndex + 1) % slides.length);
  }, 4500);
}

// Gambar pengganti agar tidak pernah tampil ikon gambar rusak
const FALLBACK_IMG_SVG = 'data:image/svg+xml;utf8,' + encodeURIComponent(
  '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="450" viewBox="0 0 800 450"><rect width="800" height="450" fill="#e2e8f0"/><text x="400" y="230" font-family="Arial" font-size="28" fill="#64748b" text-anchor="middle">UPTD PSDA CILCIS</text></svg>'
);


/**
 * ------------------------------------------------------------------------------
 * 3. EFEK ANIMASI PARTIKEL AIR (CANVAS)
 * ------------------------------------------------------------------------------
 */
function initWaterParticleCanvas() {
  const canvas = document.getElementById('particleCanvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  let width = (canvas.width = canvas.parentElement.offsetWidth);
  let height = (canvas.height = canvas.parentElement.offsetHeight);

  window.addEventListener('resize', () => {
    if (!canvas.parentElement) return;
    width = canvas.width = canvas.parentElement.offsetWidth;
    height = canvas.height = canvas.parentElement.offsetHeight;
  });

  const bubbles = [];
  const bubbleCount = 40;

  for (let i = 0; i < bubbleCount; i++) {
    bubbles.push({
      x: Math.random() * width,
      y: Math.random() * height,
      radius: Math.random() * 3 + 1,
      speedY: Math.random() * 0.8 + 0.3,
      alpha: Math.random() * 0.4 + 0.1
    });
  }

  function animateParticles() {
    ctx.clearRect(0, 0, width, height);

    bubbles.forEach((b) => {
      b.y -= b.speedY;
      b.x += Math.sin(b.y * 0.02) * 0.4;

      if (b.y < -10) {
        b.y = height + 10;
        b.x = Math.random() * width;
      }

      ctx.beginPath();
      ctx.arc(b.x, b.y, b.radius, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(125, 211, 252, ${b.alpha})`;
      ctx.fill();
    });

    requestAnimationFrame(animateParticles);
  }

  animateParticles();
}


function renderBerandaTMAMini() {
  const grid = document.getElementById('berandaTMAMiniGrid');
  if (!grid || !currentPSDAData.monitoringTMA) return;
  grid.innerHTML = '';
  currentPSDAData.monitoringTMA.forEach((pos) => {
    const st = hitungStatusTMA(pos.tinggi, pos.ambang);
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.onclick = () => switchPublicView('tma');
    btn.className = `text-left p-4 rounded-2xl bg-white border ${st.border} shadow-sm hover:shadow-md transition-all`;
    btn.innerHTML = `
      <p class="text-[11px] font-bold text-slate-500 truncate">${escapeHtml(pos.namaPos)}</p>
      <p class="mt-1 text-2xl font-black ${st.textColor}">${escapeHtml(pos.tinggi)} <span class="text-xs font-bold text-slate-400">cm</span></p>
      <span class="mt-1 inline-block text-[10px] font-black px-2 py-0.5 rounded-full ${st.bg} ${st.badgeColor}">${escapeHtml(pos.status)}</span>`;
    grid.appendChild(btn);
  });
}


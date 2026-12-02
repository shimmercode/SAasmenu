
/* ========== T04 Tan Cafe App — Data from fixtures ========== */

/* SVG icon set */
const ICONS = {
  bean: '<svg viewBox="0 0 24 24"><path d="M12 2C7 2 4 6 4 12s4 10 8 10 8-4 8-10S17 2 12 2z"/><path d="M12 2c2 3 3 6 3 10s-1 7-3 10"/></svg>',
  'iced-cup': '<svg viewBox="0 0 24 24"><path d="M5 4h14l-1.5 14a2 2 0 0 1-2 1.8H8.5a2 2 0 0 1-2-1.8L5 4z"/><path d="M5 8h14"/><path d="M12 4V2"/><circle cx="9" cy="11" r="1" fill="currentColor"/></svg>',
  tea: '<svg viewBox="0 0 24 24"><path d="M4 7h14v7a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4V7z"/><path d="M18 10h2a2 2 0 0 1 0 4h-2"/><path d="M8 3c0 1 1 2 1 3M12 3c0 1 1 2 1 3M16 3c0 1 1 2 1 3"/></svg>',
  smoothie: '<svg viewBox="0 0 24 24"><path d="M8 2h8l-1 8a6 6 0 0 1-6 0L8 2z"/><path d="M7 12h10l-1 8a2 2 0 0 1-2 1.8h-4a2 2 0 0 1-2-1.8L7 12z"/><path d="M10 6h4"/></svg>',
  croissant: '<svg viewBox="0 0 24 24"><path d="M4 18c4-8 12-8 16 0-4-2-12-2-16 0z"/><path d="M7 15c2-4 8-4 10 0"/><path d="M9 13c1-2 5-2 6 0"/></svg>',
  cake: '<svg viewBox="0 0 24 24"><path d="M4 18h16v3H4z"/><path d="M6 14h12l-1-4H7l-1 4z"/><path d="M12 10V6M9 8l3-4 3 4"/></svg>'
};
const ALLERGEN_ICONS = {
  milk:'<svg viewBox="0 0 24 24"><path d="M8 2h8l-1 8a4 4 0 0 1-8 0L8 2z"/><path d="M7 12h10v8a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2v-8z"/></svg>',
  egg:'<svg viewBox="0 0 24 24"><ellipse cx="12" cy="13" rx="7" ry="9"/><path d="M9 10c1-1 3-1 4 0"/></svg>',
  gluten:'<svg viewBox="0 0 24 24"><path d="M12 2v20M7 4c2 2 2 4 0 6M17 4c-2 2-2 4 0 6M7 14c2 2 2 4 0 6M17 14c-2 2-2 4 0 6"/></svg>',
  nuts:'<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 9c1 2 3 3 5 3M9 14c2-1 4-1 6 0"/></svg>',
  peanut:'<svg viewBox="0 0 24 24"><ellipse cx="9" cy="12" rx="5" ry="8" transform="rotate(-30 9 12)"/><ellipse cx="15" cy="12" rx="5" ry="8" transform="rotate(30 15 12)"/></svg>',
  soy:'<svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="5"/><circle cx="8" cy="15" r="4"/><circle cx="16" cy="15" r="4"/></svg>',
  fish:'<svg viewBox="0 0 24 24"><path d="M2 12c4-4 8-4 12 0 4 4 6 4 8 4-2 0-4 0-8-4"/><circle cx="17" cy="10" r="1" fill="currentColor"/></svg>',
  shellfish:'<svg viewBox="0 0 24 24"><path d="M12 2c-4 4-4 10 0 14 4-4 4-10 0-14z"/><path d="M7 7c2 1 4 1 5 0M7 11c2 1 4 1 5 0M7 15c2 1 4 1 5 0"/></svg>',
  sesame:'<svg viewBox="0 0 24 24"><ellipse cx="12" cy="12" rx="4" ry="8"/><ellipse cx="12" cy="12" rx="7" ry="10" fill="none" stroke="currentColor" stroke-dasharray="2 2"/></svg>'
};
const ALLERGEN_LABELS = {milk:'لبنیات',egg:'تخم‌مرغ',gluten:'گلوتن',nuts:'آجیل',peanut:'بادام‌زمینی',soy:'سویا',fish:'ماهی',shellfish:'سخت‌پوستان',sesame:'کنجد'};

/* Helpers */
const fmt = n => n.toLocaleString('fa-IR');
const byId = id => document.getElementById(id);

/* Data state */
let activeData = null;
let currentDataset = 'atelier';

/* Load data from fixtures */
async function loadData(dataset) {
  const url = dataset === 'atelier' 
    ? 'fixtures/atelier-coffee.json'
    : 'fixtures/blackstone-grill.json';
  try {
    const response = await fetch(url);
    if (!response.ok) throw new Error(`HTTP ${response.status}`);
    return await response.json();
  } catch (err) {
    console.error(`Failed to load ${url}:`, err);
    return null;
  }
}

/* Render chips */
function renderChips() {
  const el = byId('chips');
  const cats = activeData.categories;
  el.innerHTML = cats.map((c,i) =>
    `<div class="chip${i===0?' active':''}" data-cat="${c.id}" onclick="scrollToCategory('${c.id}')">
      <div class="chip-icon">${ICONS[c.icon]||ICONS.bean}</div>
      <div class="chip-label">${c.name}</div>
    </div>`
  ).join('');
}

/* Render featured */
function renderFeatured() {
  const featured = activeData.products.filter(p => p.featured).slice(0, 8);
  byId('featuredGrid').innerHTML = featured.map(p => `
    <div class="featured-card" onclick="openSheet('${p.id}')">
      <div class="featured-img">
        <img src="${p.photo}" alt="${p.name}" loading="lazy">
      </div>
      <div class="featured-info">
        <div class="featured-name">${p.name}</div>
        <div class="featured-desc">${p.description}</div>
        <div class="featured-price">${fmt(p.price)} تومان</div>
      </div>
    </div>
  `).join('');
}

/* Render categories */
function renderCategories() {
  const container = byId('categorySections');
  container.innerHTML = activeData.categories.map(cat => {
    const products = activeData.products.filter(p => p.category_id === cat.id);
    return `
      <section class="cat-section" data-cat="${cat.id}">
        <h2 class="cat-title" id="cat-${cat.id}">${cat.name}</h2>
        <div class="product-grid">
          ${products.map(p => `
            <div class="product-row ${p.available?'':'unavailable'}" id="p-${p.id}" onclick="openSheet('${p.id}')">
              <div class="product-row-img"><img src="${p.photo}" alt="${p.name}" loading="lazy"></div>
              <div class="product-row-info">
                <div class="product-row-name">${p.name}</div>
                <div class="product-row-desc">${p.description}</div>
                <div class="product-row-meta">
                  <span class="status-dot ${p.available?'':'off'}"></span>
                  <span>${p.available?'موجود':'ناموجود'}</span>
                  ${p.allergens.length ? '<span>·</span><span>'+p.allergens.map(a=>ALLERGEN_LABELS[a]||a).join('، ')+'</span>' : ''}
                </div>
              </div>
              <div class="product-row-price">${fmt(p.price)}</div>
            </div>
          `).join('')}
        </div>
      </section>
    `;
  }).join('');
}

/* Render venue info */
function renderVenue() {
  const v = activeData.restaurant;
  byId('venueName').textContent = v.name_fa;
  byId('heroImg').src = activeData.products[0]?.photo || '';
  
  byId('venueInfoList').innerHTML = `
    <div class="product-row"><div class="product-row-info"><div class="product-row-name">آدرس</div><div class="product-row-desc">${v.address}</div></div></div>
    <div class="product-row"><div class="product-row-info"><div class="product-row-name">ساعت کار</div><div class="product-row-desc">${v.hours}</div></div></div>
    <div class="product-row"><div class="product-row-info"><div class="product-row-name">تلفن</div><div class="product-row-desc" dir="ltr">${v.phone}</div></div></div>
  `;
  
  byId('contactList').innerHTML = `
    <div class="product-row"><div class="product-row-info"><div class="product-row-name">اینستاگرام</div><div class="product-row-desc" dir="ltr">${v.social.instagram}</div></div></div>
  `;
}

/* Scroll to category */
function scrollToCategory(catId) {
  const el = byId('cat-' + catId);
  if (el) {
    el.scrollIntoView({behavior:'smooth', block:'start'});
  }
}

/* Scroll spy */
function initScrollSpy() {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const catId = entry.target.dataset.cat;
        document.querySelectorAll('.chip').forEach(chip => {
          chip.classList.toggle('active', chip.dataset.cat === catId);
        });
      }
    });
  }, {
    rootMargin: '-200px 0px -60% 0px',
    threshold: 0
  });
  
  document.querySelectorAll('.cat-section').forEach(section => {
    observer.observe(section);
  });
}

/* Detail sheet */
function openSheet(productId) {
  const p = activeData.products.find(x => x.id === productId);
  if (!p) return;
  
  // Update URL hash
  history.replaceState(null, '', '#p-' + p.id);
  
  byId('sheetImg').src = p.photo;
  byId('sheetImg').alt = p.name;
  byId('sheetImg').onclick = () => openLightbox(p.photo);
  byId('sheetName').textContent = p.name;
  byId('sheetDesc').textContent = p.description;
  byId('sheetPrice').textContent = fmt(p.price) + ' تومان';

  // Gallery (show main photo + a few related from same category)
  const related = activeData.products
    .filter(x => x.category_id === p.category_id && x.id !== p.id)
    .slice(0, 3);
  byId('sheetGallery').innerHTML = [p, ...related].map((item, i) =>
    `<div class="gallery-thumb${i===0?' active':''}" onclick="openLightbox('${item.photo}')">
      <img src="${item.photo}" alt="${item.name}">
    </div>`
  ).join('');

  let html = '';
  // Status
  html += `<div class="sheet-block"><div class="sheet-block-title">وضعیت</div>
    <span class="status-pill ${p.available?'available':'unavailable'}">
      <span class="status-dot ${p.available?'':'off'}"></span>
      ${p.available?'موجود':'ناموجود'}
    </span></div>`;
  // Ingredients
  if (p.ingredients && p.ingredients.length) {
    html += `<div class="sheet-block"><div class="sheet-block-title">مواد تشکیل‌دهنده</div>
      <div class="ingredient-chips">${p.ingredients.map(i=>`<span class="ingredient-chip">${i}</span>`).join('')}</div></div>`;
  }
  // Allergens
  if (p.allergens && p.allergens.length) {
    html += `<div class="sheet-block"><div class="sheet-block-title">مواد حساسیت‌زا</div>
      <div class="allergen-chips">${p.allergens.map(a=>`<span class="allergen-chip">${ALLERGEN_ICONS[a]||''} ${ALLERGEN_LABELS[a]||a}</span>`).join('')}</div></div>`;
  }
  // Variants
  const variants = [{label:'سایز عادی',price_delta:0},{label:'سایز بزرگ',price_delta:30000}];
  html += `<div class="sheet-block"><div class="sheet-block-title">اندازه‌ها</div>
    <div class="variant-chips">${variants.map(v=>`<span class="variant-chip">${v.label}${v.price_delta?' <span class="delta">+'+fmt(v.price_delta)+'</span>':''}</span>`).join('')}</div></div>`;

  byId('sheetBody').innerHTML = html;
  byId('sheetOverlay').classList.add('open');
  byId('sheet').classList.add('open');
  document.body.style.overflow = 'hidden';
}

function closeSheet() {
  byId('sheetOverlay').classList.remove('open');
  byId('sheet').classList.remove('open');
  document.body.style.overflow = '';
  history.replaceState(null, '', window.location.pathname);
}

byId('sheetOverlay').addEventListener('click', closeSheet);
byId('sheetClose').addEventListener('click', closeSheet);
byId('sheetCloseBtn').addEventListener('click', closeSheet);
document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeSheet(); closeLightbox(); }});

/* Lightbox */
function openLightbox(src) {
  byId('lightboxImg').src = src;
  byId('lightbox').classList.add('open');
}
function closeLightbox() {
  byId('lightbox').classList.remove('open');
  byId('lightboxImg').src = '';
}
byId('lightboxClose').addEventListener('click', closeLightbox);

/* Dataset switching */
async function switchDataset(ds) {
  currentDataset = ds;
  activeData = await loadData(ds);
  if (!activeData) {
    byId('venueName').textContent = 'خطا در بارگذاری داده';
    return;
  }
  
  document.querySelectorAll('.ds-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.ds === ds);
  });
  
  renderVenue();
  renderChips();
  renderFeatured();
  renderCategories();
  
  // Re-init scroll spy
  setTimeout(initScrollSpy, 100);
  
  // Check for hash navigation
  if (window.location.hash.startsWith('#p-')) {
    const pid = window.location.hash.substring(3);
    setTimeout(() => openSheet(pid), 300);
  }
}

/* Floating nav */
document.querySelectorAll('.fnav-item').forEach(item => {
  item.addEventListener('click', () => {
    document.querySelectorAll('.fnav-item').forEach(x=>x.classList.remove('active'));
    item.classList.add('active');
    const target = byId(item.dataset.target);
    if (target) target.scrollIntoView({behavior:'smooth'});
  });
});

/* Init */
document.querySelectorAll('.ds-btn').forEach(btn => {
  btn.addEventListener('click', () => switchDataset(btn.dataset.ds));
});

// Load initial dataset
switchDataset('atelier');

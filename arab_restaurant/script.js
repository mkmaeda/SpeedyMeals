function showTab(key, btn) {
  document.querySelectorAll('.menu-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('panel-' + key).classList.add('active');
  btn.classList.add('active');
  initReveal();
}

function initReveal() {
  const els = document.querySelectorAll('.reveal:not(.in-view)');
  if (!els.length) return;
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('in-view'); obs.unobserve(e.target); }
    });
  }, { threshold: 0.08 });
  els.forEach(el => obs.observe(el));
}

function initNavbar() {
  const nav = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });
}

function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
  });
}

async function uploadToServer(file, slot) {
  const formData = new FormData();
  formData.append('image', file);
  formData.append('slot', slot);

  const res  = await fetch('upload.php', { method: 'POST', body: formData });
  const data = await res.json();
  return data; 
}

function showToast(msg, isError = false) {
  let toast = document.getElementById('sm-toast');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'sm-toast';
    toast.style.cssText = `
      position:fixed; bottom:1.5rem; right:1.5rem; z-index:9999;
      padding:.75rem 1.4rem; border-radius:10px; font-size:.85rem;
      font-family:'Nunito',sans-serif; font-weight:600;
      box-shadow:0 4px 20px rgba(0,0,0,.5); transition:opacity .3s;
    `;
    document.body.appendChild(toast);
  }
  toast.textContent = msg;
  toast.style.background  = isError ? '#8B0000' : '#1A6B5C';
  toast.style.color       = '#F5EFE0';
  toast.style.opacity     = '1';
  clearTimeout(toast._timer);
  toast._timer = setTimeout(() => { toast.style.opacity = '0'; }, 3000);
}

function initHeroUpload() {
  const input   = document.getElementById('hero-file-input');
  const preview = document.getElementById('hero-preview');
  const heroBg  = document.querySelector('.hero-bg');
  const label   = document.querySelector('.upload-hero-box p:last-of-type');

  if (!input) return;

  input.addEventListener('change', async function () {
    const file = this.files[0];
    if (!file) return;

    const localUrl = URL.createObjectURL(file);
    preview.src = localUrl;
    preview.style.display = 'block';
    heroBg.style.backgroundImage =
      `linear-gradient(160deg, rgba(14,14,14,.72) 30%, rgba(139,0,0,.4)), url('${localUrl}')`;

    if (label) label.textContent = '⏳ Saving...';
    showToast('⏳ Uploading hero image...');

    const result = await uploadToServer(file, 'hero');

    if (result.success) {
      showToast('✅ Hero image saved! It will persist on reload.');
      if (label) label.textContent = `✅ Saved as: ${result.filename}`;
      heroBg.style.backgroundImage =
        `linear-gradient(160deg, rgba(14,14,14,.72) 30%, rgba(139,0,0,.4)), url('${result.url}')`;
    } else {
      showToast('❌ ' + (result.error || 'Upload failed.'), true);
      if (label) label.textContent = '❌ Upload failed — check server/folder permissions.';
    }
  });
}

function initCardUploads() {
  document.querySelectorAll('.menu-card-img-placeholder input[type="file"]').forEach(input => {
    input.addEventListener('change', async function () {
      const file = this.files[0];
      if (!file) return;

      const placeholder = this.closest('.menu-card-img-placeholder');
      const slot = placeholder.dataset.slot || placeholder.dataset.name || 'misc';

      const localUrl = URL.createObjectURL(file);
      const imgEl = document.createElement('img');
      imgEl.src       = localUrl;
      imgEl.className = 'menu-card-img';
      imgEl.alt       = placeholder.dataset.name || 'Dish';
      placeholder.replaceWith(imgEl);

      showToast(`⏳ Saving photo for ${slot}...`);

      const result = await uploadToServer(file, slot);

      if (result.success) {
        imgEl.src = result.url; 
        showToast(`✅ Photo saved for ${slot}!`);
      } else {
        showToast('❌ ' + (result.error || 'Upload failed.'), true);
      }
    });
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initReveal();
  initNavbar();
  initSmoothScroll();
  initHeroUpload();
  initCardUploads();
});
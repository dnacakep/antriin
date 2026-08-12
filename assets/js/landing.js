(() => {
  const form = document.getElementById('venue-form');
  if (!form) return;

  const logoInput = document.getElementById('f-logo');
  const logoHint = document.getElementById('logo-hint');
  let logoDataUrl = null;

  logoInput.addEventListener('change', () => {
    const file = logoInput.files[0];
    if (!file) return;
    if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
      logoHint.textContent = '⚠️ Format harus PNG/JPG/WebP';
      return;
    }
    if (file.size > 2 * 1024 * 1024) {
      logoHint.textContent = '⚠️ Maksimal 2MB';
      return;
    }
    const reader = new FileReader();
    reader.onload = (e) => {
      logoDataUrl = e.target.result;
      logoHint.textContent = '✅ Logo siap — ' + file.name;
    };
    reader.readAsDataURL(file);
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg = document.getElementById('form-msg');
    const btn = document.getElementById('btn-register');
    msg.className = 'form-msg';
    btn.disabled = true;
    btn.textContent = '⏳ Mendaftarkan…';

    try {
      const res = await fetch(window.APP_BASE + '/api/venue.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          name: document.getElementById('f-name').value.trim(),
          address: document.getElementById('f-address').value.trim(),
          phone: document.getElementById('f-phone').value.trim(),
          description: document.getElementById('f-desc').value.trim(),
          logo: logoDataUrl,
          theme_color: document.getElementById('f-theme').value,
          password: document.getElementById('f-password').value,
        }),
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal mendaftar');
      msg.className = 'form-msg success';
      msg.textContent = `✅ ${data.venue.name} berhasil terdaftar! Mengalihkan ke dashboard…`;
      setTimeout(() => { location.href = window.APP_BASE + '/admin.php?venue=' + data.venue.slug; }, 1200);
    } catch (err) {
      msg.className = 'form-msg error';
      msg.textContent = '❌ ' + err.message;
    } finally {
      btn.disabled = false;
      btn.textContent = '🚀 Daftarkan Sekarang — Gratis';
    }
  });
})();

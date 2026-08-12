(() => {
  const KEY = 'antriin_cookie_consent';
  const banner = document.getElementById('cookie-banner');
  if (!banner) return;

  // Konsumsi pilihan: atur consent mode & tampilkan/sembunyikan slot iklan
  function applyConsent(choice) {
    window.adsConsent = choice === 'accepted';
    if (!window.adsConsent) {
      // Pengguna menolak → jangan render iklan pihak ketiga
      document.querySelectorAll('.ad-slot').forEach(el => {
        el.classList.add('consent-declined');
      });
    }
  }

  let stored = null;
  try { stored = localStorage.getItem(KEY); } catch (e) {}

  if (stored) {
    applyConsent(stored); // terapkan pilihan lama
    return; // banner tidak perlu tampil lagi
  }

  // Belum pernah memilih → tampilkan setelah delay singkat
  setTimeout(() => banner.classList.add('show'), 1200);

  const done = (choice) => {
    try { localStorage.setItem(KEY, choice); } catch (e) {}
    applyConsent(choice);
    banner.classList.remove('show');
  };

  document.getElementById('cookie-accept').addEventListener('click', () => done('accepted'));
  document.getElementById('cookie-decline').addEventListener('click', () => done('declined'));
})();

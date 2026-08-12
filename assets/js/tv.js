(() => {
  const API = window.APP_BASE + '/api/queue.php';
  const SLUG = window.VENUE_SLUG;

  let lastCalled = null;
  let audioCtx = null;
  let soundOn = true;
  let idleState = false;

  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  // Palet warna aksen per loket (warna index diambil modulo)
  const PALETTE = ['#38bdf8', '#a78bfa', '#34d399', '#fbbf24', '#fb7185', '#2dd4bf', '#f472b6', '#60a5fa'];

  // ---------- Jam ----------
  function tickClock() {
    const now = new Date();
    $('tv-clock').textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long' })
      + ' · ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
  }
  tickClock();
  setInterval(tickClock, 1000);

  // ---------- Suara ----------
  function ensureAudio() {
    try {
      audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
      if (audioCtx.state === 'suspended') audioCtx.resume();
    } catch (e) {}
  }
  function beep() {
    if (!soundOn) return;
    ensureAudio();
    try {
      if (!audioCtx || audioCtx.state !== 'running') return;
      const notes = [880, 1108.73];
      notes.forEach((freq, i) => {
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'sine';
        osc.frequency.value = freq;
        gain.gain.setValueAtTime(0.0001, audioCtx.currentTime + i * 0.22);
        gain.gain.exponentialRampToValueAtTime(0.35, audioCtx.currentTime + i * 0.22 + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + i * 0.22 + 0.2);
        osc.connect(gain).connect(audioCtx.destination);
        osc.start(audioCtx.currentTime + i * 0.22);
        osc.stop(audioCtx.currentTime + i * 0.22 + 0.22);
      });
    } catch (e) {}
  }

  // Tombol suara
  $('tv-sound').addEventListener('click', () => {
    soundOn = !soundOn;
    $('tv-sound').textContent = soundOn ? '🔊' : '🔇';
    $('tv-sound').classList.toggle('off', !soundOn);
    if (soundOn) { ensureAudio(); beep(); }
  });

  // ---------- Kiosk / Fullscreen ----------
  function enterFullscreen() {
    const el = document.documentElement;
    const req = el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen;
    try {
      const p = req ? req.call(el) : null;
      if (p && typeof p.catch === 'function') p.catch(() => {});
    } catch (e) {}
    ensureAudio();
    $('tv-kiosk-overlay').classList.add('hidden');
  }
  $('tv-fullscreen').addEventListener('click', enterFullscreen);
  $('tv-kiosk-start').addEventListener('click', enterFullscreen);

  if (window.TV_KIOSK) {
    // Tampilkan overlay sekali untuk memenuhi syarat user-gesture (autoplay + fullscreen)
    $('tv-kiosk-overlay').classList.remove('hidden');
    // Sembunyikan kursor setelah idle 3 detik
    let cursorTimer;
    const hideCursor = () => document.body.classList.add('hide-cursor');
    const showCursor = () => { document.body.classList.remove('hide-cursor'); clearTimeout(cursorTimer); cursorTimer = setTimeout(hideCursor, 3000); };
    ['mousemove', 'mousedown', 'touchstart', 'keydown'].forEach(ev => window.addEventListener(ev, showCursor, { passive: true }));
    showCursor();
    // F11 juga bisa fullscreen
    window.addEventListener('keydown', (e) => { if (e.key === 'F11') { e.preventDefault(); enterFullscreen(); } });
  } else {
    // Non-kiosk: izinkan suara setelah interaksi pertama
    window.addEventListener('pointerdown', ensureAudio, { once: true });
    window.addEventListener('keydown', ensureAudio, { once: true });
  }

  // ---------- Ticker ----------
  function buildTicker() {
    const text = window.TV_TICKER_TEXT || 'Selamat datang — silakan ambil nomor antrian';
    // Duplikasi konten agar animasi marquee mulus
    $('tv-ticker').innerHTML =
      '<span>' + esc(text) + '</span><span aria-hidden="true">' + esc(text) + '</span>';
  }
  buildTicker();

  // ---------- Iklan idle (lazy-load saat idle benar-benar tampil) ----------
  let idleAdLoaded = false;
  function ensureIdleAd() {
    if (idleAdLoaded) return;
    const cfg = window.ADS_CONFIG || {};
    if (!cfg.client || !cfg.slot_tv) {
      // Belum dikonfigurasi: tampilkan placeholder elegan
      document.getElementById('tv-idle-ad').innerHTML =
        '<div class="ad-slot ad-placeholder ad-placeholder-dark ad-wide">'
        + '<span>Iklan</span><small>Ruang iklan kamu — isi konfigurasi AdSense di config.php</small>'
        + '</div>';
      idleAdLoaded = true;
      return;
    }
    // Loader sudah dimuat di <head>; inject unit + push hanya saat idle tampil
    const unit = document.createElement('ins');
    unit.className = 'adsbygoogle';
    unit.style.display = 'block';
    unit.setAttribute('data-ad-client', esc(cfg.client));
    unit.setAttribute('data-ad-slot', esc(cfg.slot_tv));
    unit.setAttribute('data-ad-format', 'auto');
    unit.setAttribute('data-full-width-responsive', 'true');
    document.getElementById('tv-idle-ad').appendChild(unit);
    (window.adsbygoogle = window.adsbygoogle || []).push({});
    idleAdLoaded = true;
  }

  // ---------- Render ----------
  function render(data) {
    const countersEl = $('tv-counters');
    const waitingEl = $('tv-waiting');

    const serving = data.counters.filter(c => c.current);
    const main = serving.length ? serving[0] : null;
    const hasWaiting = data.waiting.length > 0;

    // Toggle layar idle vs live
    const idle = !main && !hasWaiting;
    if (idle !== idleState) {
      idleState = idle;
      $('tv-idle').classList.toggle('hidden', !idle);
      $('tv-live').classList.toggle('hidden', idle);
      if (idle) ensureIdleAd(); // muat iklan hanya saat layar idle terlihat
    }

    if (!idle) {
      const now = $('tv-now');
      const sub = $('tv-counter-name');
      if (main) {
        const num = String(main.current).replace(/([A-Z]+)(\d+)/, '$1 $2');
        if (lastCalled !== main.current) {
          lastCalled = main.current;
          beep();
          $('tv-calling').classList.remove('flash');
          void $('tv-calling').offsetWidth;
          $('tv-calling').classList.add('flash');
        }
        now.textContent = num;
        sub.textContent = 'Loket ' + main.name + ' — Silakan menuju loket';
      } else {
        now.textContent = '—';
        sub.textContent = 'Menunggu panggilan pertama…';
        lastCalled = null;
      }

      // Kartu per loket dengan warna aksen berbeda
      countersEl.innerHTML = data.counters.map((c, i) => {
        const color = PALETTE[i % PALETTE.length];
        return `
          <div class="tv-counter-card ${c.current ? 'active' : ''}" style="--acc:${color}">
            <div class="tv-cc-prefix">${esc(c.prefix)}</div>
            <div class="tv-cc-body">
              <div class="tv-cc-name">${esc(c.name)}</div>
              <div class="tv-cc-number">${esc(c.current || '—')}</div>
              <div class="tv-cc-status ${c.current ? 'pulse' : ''}">${c.current ? 'Melayani' : (c.next ? 'Next: ' + esc(c.next) : 'Idle')}</div>
            </div>
          </div>`;
      }).join('');

      waitingEl.innerHTML = data.waiting.map(w => `
        <div class="tv-wait-item"><b>${esc(w.number)}</b><small>${esc(w.counter)}</small></div>`).join('')
        || '<div class="tv-wait-item" style="color:#64748b">Belum ada yang menunggu</div>';
    }

    $('tv-status').textContent = 'Terhubung · ' + new Date().toLocaleTimeString('id-ID');
  }

  // ---------- Polling ----------
  async function poll() {
    try {
      const res = await fetch(API + '?action=board&venue=' + SLUG);
      const data = await res.json();
      if (data.ok) render(data);
    } catch (e) {
      $('tv-status').textContent = '⚠️ Terputus — mencoba lagi…';
    }
  }
  poll();
  setInterval(poll, 3000);
})();

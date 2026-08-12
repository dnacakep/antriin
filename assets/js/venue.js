(() => {
  const API = window.APP_BASE + '/api/queue.php';
  const SLUG = window.VENUE_SLUG;
  let myQueue = null; // { id, number, counter_id, ... }
  let boardCache = null;

  const $ = (id) => document.getElementById(id);
  const stepTake = $('step-take');
  const stepTicket = $('step-ticket');

  // ---------- Ambil antrian ----------
  $('take-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const msg = $('take-msg');
    const btn = e.target.querySelector('button[type=submit]');
    msg.className = 'form-msg';
    btn.disabled = true;

    const selected = document.querySelector('input[name=counter]:checked');
    try {
      const res = await fetch(API + '?action=take', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          venue: SLUG,
          counter_id: selected ? selected.value : null,
          name: $('c-name').value.trim(),
          phone: $('c-phone').value.trim(),
        }),
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal mengambil antrian');

      myQueue = data.queue;
      showTicket(myQueue);
      localStorage.setItem('myqueue_' + SLUG, JSON.stringify(myQueue));
    } catch (err) {
      msg.className = 'form-msg error';
      msg.textContent = '❌ ' + err.message;
    } finally {
      btn.disabled = false;
    }
  });

  // ---------- Tampilkan tiket ----------
  function showTicket(q) {
    stepTake.classList.add('hidden');
    stepTicket.classList.remove('hidden');
    $('t-counter').textContent = q.counter;
    $('t-number').textContent = q.number.replace(/([A-Z]+)(\d+)/, '$1 $2');
    $('t-pos').textContent = q.position + ' orang';
    $('t-eta').textContent = '± ' + q.eta_minutes + ' mnt';
    $('t-bar').style.width = Math.max(5, 100 - (q.position * 12)) + '%';
    const wa = $('t-wa');
    const msg = `Halo! Saya ambil antrian nomor ${q.number} di ${q.counter}. Pantau giliran saya di link ini: ${window.location.origin}${window.location.pathname}?queue=${q.id}`;
    wa.href = 'https://wa.me/?text=' + encodeURIComponent(msg);
    $('t-hint').textContent = q.position > 0
      ? `🟡 Masih ada ${q.position} orang di depanmu — bisa santai dulu!`
      : '🟢 Kamu berikutnya — siap-siap ke loket!';
    scrollToTicket();
  }

  function scrollToTicket() {
    stepTicket.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  // ---------- Ambil antrian lain ----------
  $('btn-another').addEventListener('click', () => {
    myQueue = null;
    stepTicket.classList.add('hidden');
    stepTake.classList.remove('hidden');
    $('take-form').reset();
    $('take-msg').className = 'form-msg';
  });

  // ---------- Polling status antrianku ----------
  async function pollMyQueue() {
    if (!myQueue) return;
    try {
      const res = await fetch(API + '?action=status&venue=' + SLUG + '&queue_id=' + myQueue.id);
      const data = await res.json();
      if (!data.ok) return;
      const q = data.queue;
      $('t-pos').textContent = q.position + ' orang';
      $('t-eta').textContent = q.eta_minutes > 0 ? '± ' + q.eta_minutes + ' mnt' : '–';
      $('t-bar').style.width = Math.max(5, 100 - (q.position * 12)) + '%';

      if (q.status === 'called' || q.status === 'serving') {
        $('t-hint').textContent = '🔔 GILIRANMU TIBA! Segera menuju ' + q.counter + '!';
        $('t-hint').style.color = 'var(--theme)';
        $('t-number').classList.add('ticket-pulse');
      } else if (q.status === 'done') {
        $('t-hint').textContent = '✅ Antrian selesai. Terima kasih!';
        stopPolling();
      } else if (q.status === 'skipped' || q.status === 'canceled') {
        $('t-hint').textContent = '⚠️ Antrian dilewati/batal. Hubungi petugas.';
        $('t-hint').style.color = 'var(--danger)';
      } else {
        $('t-hint').textContent = q.position > 0
          ? `🟡 Masih ada ${q.position} orang di depanmu — bisa santai dulu!`
          : '🟢 Kamu berikutnya — siap-siap ke loket!';
      }
    } catch (e) { /* polling offline — abaikan */ }
  }

  // ---------- Papan live ----------
  async function pollBoard() {
    try {
      const res = await fetch(API + '?action=board&venue=' + SLUG);
      const data = await res.json();
      if (!data.ok) return;
      boardCache = data;

      // Kartu loket
      const cur = document.getElementById('live-current');
      cur.innerHTML = data.counters.map(c => {
        const isCalling = !!c.current;
        return `<div class="live-counter-card ${isCalling ? 'calling' : ''}">
          <div class="lc-label">${isCalling ? '<span class="lc-pulse"></span>DIPANGGIL' : 'LOKET'}</div>
          <div class="lc-name">${esc(c.name)}</div>
          <div class="lc-number">${esc(c.current || '—')}</div>
          <div class="lc-next">Berikutnya: ${esc(c.next || '–')}</div>
        </div>`;
      }).join('');

      // Daftar menunggu
      const wait = document.getElementById('live-waiting');
      wait.innerHTML = data.waiting.map(w => {
        const isMe = myQueue && myQueue.number === w.number;
        return `<span class="waiting-chip ${isMe ? 'me' : ''}">
          <b>${esc(w.number)}</b><small>${esc(w.counter)}</small>${isMe ? ' ✨' : ''}
        </span>`;
      }).join('') || '<p class="muted">Tidak ada antrian yang menunggu. 🎉</p>';
    } catch (e) { /* abaikan */ }
  }

  function esc(s) {
    return String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  }

  // Restore dari localStorage jika ada queue aktif
  const saved = localStorage.getItem('myqueue_' + SLUG);
  if (saved) {
    try {
      const q = JSON.parse(saved);
      myQueue = q;
      showTicket(q);
    } catch (e) {}
  }

  // Restore dari link WA (?queue=id) — buka tiket di perangkat lain
  const urlQueue = new URLSearchParams(location.search).get('queue');
  if (urlQueue && !myQueue) {
    (async () => {
      try {
        const res = await fetch(API + '?action=status&venue=' + SLUG + '&queue_id=' + urlQueue);
        const data = await res.json();
        if (data.ok && data.queue) {
          myQueue = data.queue;
          showTicket(data.queue);
        }
      } catch (e) {}
    })();
  }

  pollBoard();
  setInterval(pollBoard, 5000);
  pollMyQueue();
  let polling = setInterval(pollMyQueue, 5000);
  function stopPolling() { clearInterval(polling); }
})();

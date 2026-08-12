(() => {
  const API = window.APP_BASE + '/api/admin.php';
  const SLUG = window.VENUE_SLUG;
  const isLogged = document.body.dataset.logged === '1';
  const $ = (id) => document.getElementById(id);
  const esc = (s) => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  // ---------- Login ----------
  const loginForm = $('login-form');
  if (loginForm) {
    loginForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const msg = $('login-msg');
      msg.className = 'form-msg';
      try {
        const res = await fetch(API + '?action=login', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ venue: SLUG, password: $('a-pass').value }),
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.error || 'Login gagal');
        location.reload();
      } catch (err) {
        msg.className = 'form-msg error';
        msg.textContent = '❌ ' + err.message;
      }
    });
    return;
  }

  if (!isLogged) return;

  // ---------- Logout ----------
  $('btn-logout').addEventListener('click', async () => {
    await fetch(API + '?action=logout', { method: 'POST' });
    location.reload();
  });

  // ---------- Render state ----------
  function render(data) {
    // Stats
    $('st-waiting').textContent = data.stats.waiting;
    $('st-active').textContent = data.stats.active;
    $('st-done').textContent = data.stats.done;
    $('st-total').textContent = data.stats.total;

    // Kartu loket
    const grid = $('admin-counters');
    grid.innerHTML = data.counters.map(c => {
      const cur = data.current.find(q => q.counter_id === c.id);
      const nextQ = data.waiting.find(q => q.counter_id === c.id);
      const isLive = !!cur;
      const statusLabel = cur ? (cur.status === 'serving' ? 'MELAYANI' : 'DIPANGGIL') : 'IDLE';
      return `
        <div class="admin-counter ${isLive ? 'calling' : ''}" id="ac-${c.id}">
          <div class="ac-head">
            <span class="ac-prefix">${esc(c.prefix)}</span>
            <span class="ac-name">${esc(c.name)}</span>
            <span class="ac-badge ${isLive ? 'live' : ''}">${statusLabel}</span>
          </div>
          <div class="ac-current ${cur ? '' : 'idle'}">${cur ? esc(cur.number) : 'Belum ada panggilan'}</div>
          <div class="ac-next">Berikutnya: ${nextQ ? esc(nextQ.number) : '—'}</div>
          <div class="ac-actions">
            ${cur ? `
              <button class="btn btn-primary btn-sm" data-act="recall" data-id="${cur.id}">🔊 Panggil Ulang</button>
              <button class="btn btn-success btn-sm" data-act="done" data-id="${cur.id}">✅ Selesai</button>
            ` : `
              <button class="btn btn-primary btn-sm" data-act="call" data-counter="${c.id}" ${nextQ ? '' : 'disabled'}>📢 Panggil Berikutnya</button>
              <span></span>
            `}
          </div>
        </div>`;
    }).join('');

    // Tabel menunggu
    const tbody = $('admin-waiting');
    tbody.innerHTML = data.waiting.map((q, i) => `
      <tr>
        <td><b>${esc(q.number)}</b></td>
        <td>${esc(q.counter_name)}</td>
        <td>${esc(q.customer_name)}</td>
        <td>${esc(q.phone || '—')}</td>
        <td>${new Date(q.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</td>
        <td>
          <button class="btn btn-ghost btn-sm" data-act="call" data-counter="${q.counter_id}" ${data.current.some(c => c.counter_id === q.counter_id) ? 'disabled' : ''}>📢 Panggil</button>
          <button class="btn btn-danger-ghost btn-sm" data-act="skip" data-id="${q.id}">Lewati</button>
        </td>
      </tr>`).join('') || '<tr><td colspan="6" style="text-align:center;color:var(--muted)">Tidak ada antrian menunggu 🎉</td></tr>';

    // Kelola loket
    const mgmt = $('counter-manage-list');
    mgmt.innerHTML = data.counters.map(c => `
      <div class="cm-row">
        <div><b>${esc(c.prefix)}</b> — ${esc(c.name)} <small>(${esc(c.sort_order)})</small></div>
        <button class="btn btn-danger-ghost btn-sm" data-act="del-counter" data-id="${c.id}">Hapus</button>
      </div>`).join('');
    $('panel-counters').classList.remove('hidden');
  }

  // ---------- Polling state ----------
  async function poll() {
    try {
      const res = await fetch(API + '?action=state&venue=' + SLUG);
      const data = await res.json();
      if (data.ok) render(data);
      else if (res.status === 401) location.reload();
    } catch (e) { /* abaikan */ }
  }

  // ---------- Delegasi aksi ----------
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-act]');
    if (!btn) return;
    const act = btn.dataset.act;
    const body = {};

    if (act === 'call') body.counter_id = parseInt(btn.dataset.counter, 10);
    else if (act === 'recall' || act === 'done' || act === 'skip') body.queue_id = parseInt(btn.dataset.id, 10);
    else if (act === 'del-counter') body.counter_id = parseInt(btn.dataset.id, 10);

    btn.disabled = true;
    try {
      const res = await fetch(API + '?action=' + act, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(body),
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal');
      poll(); // refresh cepat
    } catch (err) {
      alert('❌ ' + err.message);
      btn.disabled = false;
    }
  });

  // ---------- Modal tambah loket ----------
  const addBtn = $('btn-add-counter');
  const modal = $('modal-add-counter');
  addBtn.addEventListener('click', () => {
    modal.classList.remove('hidden');
    $('mc-name').focus();
  });
  $('mc-cancel').addEventListener('click', () => modal.classList.add('hidden'));

  $('mc-save').addEventListener('click', async () => {
    const msg = $('mc-msg');
    msg.className = 'form-msg';
    try {
      const res = await fetch(API + '?action=add-counter', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ venue: SLUG, name: $('mc-name').value.trim(), prefix: $('mc-prefix').value.trim() }),
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.error || 'Gagal');
      modal.classList.add('hidden');
      $('mc-name').value = '';
      $('mc-prefix').value = '';
      poll();
    } catch (err) {
      msg.className = 'form-msg error';
      msg.textContent = '❌ ' + err.message;
    }
  });

  poll();
  setInterval(poll, 5000);
})();

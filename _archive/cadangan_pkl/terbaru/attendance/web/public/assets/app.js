// Small helpers for UI enhancements

export function setActiveNav(id) {
  try {
    document.querySelectorAll('.nav-link[data-nav]').forEach(a => {
      a.classList.toggle('active', a.dataset.nav === id);
    });
  } catch (e) {}
}

export function enableAutoRefresh(intervalMs = 10000) {
  const chk = document.querySelector('#autoRefresh');
  if (!chk) return;
  let timer = null;
  const start = () => {
    if (timer) clearInterval(timer);
    timer = setInterval(() => {
      const url = new URL(window.location.href);
      url.searchParams.set('t', Date.now());
      fetch(url, { headers: { 'X-Requested-With': 'fetch' }})
        .then(r => r.text())
        .then(html => {
          // Replace only table container
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, 'text/html');
          const newTable = doc.querySelector('#tableContainer');
          const curTable = document.querySelector('#tableContainer');
          if (newTable && curTable) curTable.innerHTML = newTable.innerHTML;
        })
        .catch(() => {});
    }, intervalMs);
  };
  const icon = document.getElementById('arIcon');
  const txt = document.getElementById('arText');
  const applyUi = (on) => {
    if (icon) icon.classList.toggle('auto-refresh-active', on);
    if (txt) txt.textContent = on ? 'Muat otomatis ON' : 'Muat otomatis';
  };
  // restore saved state
  try {
    const saved = localStorage.getItem('autoRefresh') === '1';
    if (saved) { chk.checked = true; start(); applyUi(true); }
  } catch (e) {}
  chk.addEventListener('change', () => {
    const on = chk.checked;
    if (on) start(); else if (timer) clearInterval(timer);
    try { localStorage.setItem('autoRefresh', on ? '1' : '0'); } catch (e) {}
    applyUi(on);
  });
}

export function bindCopyUid() {
  document.querySelectorAll('[data-uid]').forEach(el => {
    el.addEventListener('click', () => {
      const uid = el.dataset.uid;
      navigator.clipboard?.writeText(uid);
      el.classList.add('text-success');
      setTimeout(() => el.classList.remove('text-success'), 800);
    });
  });
}

export function pollUnknownUids(endpoint, tableBodySelector, prefillInputSelector, opts = 5000) {
  const tbody = document.querySelector(tableBodySelector);
  const prefill = document.querySelector(prefillInputSelector);
  if (!tbody) return;
  const options = typeof opts === 'number' ? { intervalMs: opts } : (opts || {});
  const intervalMs = options.intervalMs ?? 5000;
  const autoFillChk = options.autoFillCheckbox ? document.querySelector(options.autoFillCheckbox) : null;
  const focusEl = options.focusSelector ? document.querySelector(options.focusSelector) : null;
  let lastFirst = '';
  async function refresh() {
    try {
      const r = await fetch(endpoint, { headers: { 'Accept': 'application/json' }});
      const js = await r.json();
      if (!js.ok) return;
      tbody.innerHTML = js.items.map(it => `
        <tr>
          <td><code>${it.uid_hex}</code></td>
          <td>${it.last_ts}</td>
          <td>${it.cnt}</td>
          <td><button type="button" class="btn btn-sm btn-outline-primary" data-fill-uid="${it.uid_hex}">Pakai</button></td>
        </tr>`).join('');
      tbody.querySelectorAll('[data-fill-uid]').forEach(btn => {
        btn.addEventListener('click', () => {
          if (prefill) { prefill.value = btn.dataset.fillUid; prefill.dataset.autofilled = '1'; }
          focusEl?.focus();
        });
      });
      const first = js.items?.[0]?.uid_hex || '';
      if (first && autoFillChk && autoFillChk.checked) {
        const canReplace = !prefill?.value || prefill.dataset.autofilled === '1' || prefill.value === lastFirst;
        if (canReplace) {
          prefill.value = first;
          prefill.dataset.autofilled = '1';
          focusEl?.focus();
        }
      }
      lastFirst = first;
    } catch (e) {}
  }
  setInterval(refresh, intervalMs);
  refresh();
}

function applyContrastByTheme(theme) {
  const contrast = theme === 'dark' ? 'high' : 'normal';
  document.documentElement.setAttribute('data-contrast', contrast);
  try { localStorage.setItem('contrast', contrast); } catch (e) {}
}

// Theme handling
export function initTheme() {
  let theme = 'light';
  try {
    const saved = localStorage.getItem('theme');
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    theme = saved || (prefersDark ? 'dark' : 'light');
  } catch (e) {}
  document.documentElement.setAttribute('data-theme', theme);
  applyContrastByTheme(theme);
}

export function initThemeToggle() {
  const btn = document.getElementById('themeToggle');
  if (!btn) return;
  const ico = btn.querySelector('i');
  const txt = btn.querySelector('span');
  const apply = (t) => {
    document.documentElement.setAttribute('data-theme', t);
    try { localStorage.setItem('theme', t); } catch (e) {}
    applyContrastByTheme(t);
    if (ico && txt) {
      if (t === 'dark') { ico.className = 'bi bi-sun me-1'; txt.textContent = 'Terang'; }
      else { ico.className = 'bi bi-moon-stars me-1'; txt.textContent = 'Gelap'; }
    }
  };
  // init
  let cur = document.documentElement.getAttribute('data-theme') || 'light';
  apply(cur);
  btn.addEventListener('click', () => {
    cur = (document.documentElement.getAttribute('data-theme') === 'dark') ? 'light' : 'dark';
    apply(cur);
  });
}

// High contrast handling
export function initContrast() {
  const theme = document.documentElement.getAttribute('data-theme') || 'light';
  applyContrastByTheme(theme);
}

export function initContrastToggle() {
  const theme = document.documentElement.getAttribute('data-theme') || 'light';
  applyContrastByTheme(theme);
}

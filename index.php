<?php
// =========================
// WWW Explorer — Mas Anam Ganteng
// (No-Auto Theme, List Left Align, Mobile Header Polished)
// =========================

$CURRENT_DIR = __DIR__;
$SHOW_HIDDEN = false;

function humanSize($bytes) {
  $units = ['B','KB','MB','GB','TB']; $i=0;
  while ($bytes>=1024 && $i<count($units)-1){ $bytes/=1024; $i++; }
  return sprintf(($i?'%.2f %s':'%d %s'), $bytes, $units[$i]);
}
function extOf($f){ return strtolower(pathinfo($f, PATHINFO_EXTENSION)); }

function iconSVG($name){
  $icons = [
    'folder'=>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"/></svg>',
    'file'  =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>',
    'code'  =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 18l6-6-6-6"/><path d="M8 6L2 12l6 6"/></svg>',
    'img'   =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>',
    'pdf'   =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h9l5-5V8z"/><path d="M14 2v6h6"/></svg>',
    'zip'   =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M12 6v2m0 2v2m0 2v2m0 2v2"/></svg>',
    'audio' =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>',
    'video' =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="15" height="14" rx="2"/><path d="M22 7l-4 2v6l4 2z"/></svg>',
    'doc'   =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h9l5-5V8z"/><path d="M9 13h6M9 17h6M9 9h3"/></svg>',
    'json'  =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 3c2 0 3 2 3 4v4c0 2 1 4 3 4"/><path d="M19 3c-2 0-3 2-3 4"/></svg>',
    'link'  =>'<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 1 0-7-7l-1 1"/><path d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 1 0 7 7l1-1"/></svg>',
    'up'    =>'<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5"/><path d="M5 12l7-7 7 7"/></svg>',
  ];
  return $icons[$name] ?? $icons['file'];
}

$items = [];
foreach (scandir($CURRENT_DIR) as $f) {
  if ($f==='.'||$f==='..') continue;
  if (!$SHOW_HIDDEN && str_starts_with($f,'.')) continue;
  $path = $CURRENT_DIR.DIRECTORY_SEPARATOR.$f;
  $isDir = is_dir($path);
  $size  = $isDir ? 0 : @filesize($path);
  $mtime = @filemtime($path) ?: 0;
  $ext   = $isDir ? '' : extOf($f);
  $type  = $isDir ? 'folder' : 'file';
  if (!$isDir){
    if (in_array($ext,['php','js','ts','jsx','tsx','html','css','scss','less','vue'])) $type='code';
    elseif (in_array($ext,['jpg','jpeg','png','gif','webp','svg','bmp','ico','avif'])) $type='img';
    elseif ($ext==='pdf') $type='pdf';
    elseif (in_array($ext,['zip','rar','7z','tar','gz'])) $type='zip';
    elseif (in_array($ext,['mp3','wav','ogg','flac','m4a'])) $type='audio';
    elseif (in_array($ext,['mp4','mkv','webm','mov','avi'])) $type='video';
    elseif (in_array($ext,['doc','docx','odt','rtf','txt','md'])) $type='doc';
    elseif ($ext==='json') $type='json';
  }
  $items[] = [
    'name'=>$f,
    'href'=>rawurlencode($f).($isDir?'/':''),
    'type'=>$type,'is_dir'=>$isDir,
    'size'=>$size,'size_h'=>$isDir?'-':humanSize($size),
    'mtime'=>$mtime,'mtime_h'=>$mtime?date('Y-m-d H:i',$mtime):'-'
  ];
}
usort($items,function($a,$b){
  if ($a['is_dir']!==$b['is_dir']) return $a['is_dir']?-1:1;
  return strnatcasecmp($a['name'],$b['name']);
});

$relPath = '';
if (!empty($_SERVER['REQUEST_URI'])) {
  $relPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)??'', '/');
}
$crumbs = array_filter(explode('/',$relPath));
?>
<!doctype html>
<html lang="id" data-theme="dark"><!-- default DARK, toggle Light/Dark -->
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Explorer — Mas Anam Ganteng</title>
<meta name="color-scheme" content="light dark">
<style>
/* ========= THEME: Light & Dark (no auto) ========= */
:root{ --radius:16px; --blur:10px; }
html[data-theme="light"]{
  color-scheme:light;
  --bg:#f9fafb; --bg-soft:#ffffff; --card:#ffffff;
  --text:#0f172a; --muted:#475569;
  --border:#e5e7eb; --shadow:0 10px 28px rgba(2,6,23,.06);
  --accent:#6d28d9; --accent-2:#059669; --ring:rgba(109,40,217,.25);
  --blur:6px;
}
html[data-theme="dark"]{
  color-scheme:dark;
  --bg:#0b0c10; --bg-soft:rgba(255,255,255,.04); --card:rgba(255,255,255,.06);
  --text:#e6e6e6; --muted:#b5b8bf;
  --border:rgba(255,255,255,.08); --shadow:0 10px 30px rgba(0,0,0,.35);
  --accent:#7c5cff; --accent-2:#00e0b8; --ring:rgba(124,92,255,.45);
}

/* ===== Background & Header ===== */
body{
  margin:0;
  font:15px/1.5 ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;
  background:
    radial-gradient(1200px 600px at 20% 0%, rgba(124,92,255,.12), transparent 60%),
    radial-gradient(1000px 500px at 100% 100%, rgba(0,224,184,.12), transparent 60%),
    var(--bg);
  color:var(--text);
  -webkit-tap-highlight-color: transparent;
}
html[data-theme="light"] body{
  background:
    radial-gradient(1200px 600px at 20% 0%, rgba(109,40,217,.06), transparent 60%),
    radial-gradient(1000px 500px at 100% 100%, rgba(5,150,105,.06), transparent 60%),
    var(--bg);
}
.header{
  position:sticky; top:0; z-index:20;
  backdrop-filter:saturate(140%) blur(var(--blur));
  -webkit-backdrop-filter:saturate(140%) blur(var(--blur));
  padding:12px 12px 8px; border-bottom:1px solid var(--border);
  background:linear-gradient(180deg, rgba(0,0,0,.35), rgba(0,0,0,0));
}
html[data-theme="light"] .header{
  background:linear-gradient(180deg, rgba(255,255,255,.85), rgba(255,255,255,.65));
}

/* ===== Layout ===== */
*{box-sizing:border-box} html,body{height:100%}
.wrap{max-width:1200px;margin:0 auto;padding:0 10px}
.topbar{display:grid;grid-template-columns:1fr auto;align-items:center;gap:10px}
.brand{display:flex;align-items:center;gap:10px;font-weight:800;letter-spacing:.3px;font-size:18px;min-height:44px}
.brand .logo{
  width:36px;height:36px;border-radius:11px;display:grid;place-items:center;color:#fff;
  background:linear-gradient(135deg,var(--accent),var(--accent-2)); box-shadow:var(--shadow)
}
/* Actions (ikon-only di mobile, label di desktop) */
.actions{display:flex;align-items:center;gap:8px}

/* Icon buttons */
.btn-icon{
  display:inline-grid; place-items:center;
  width:44px; height:44px; border-radius:12px;
  border:1px solid var(--border); background:var(--card); color:var(--text);
  cursor:pointer; user-select:none; box-shadow:var(--shadow);
}
.btn-icon:hover{ box-shadow:0 0 0 3px var(--ring), var(--shadow); }
.btn-icon:active{ transform: translateY(1px); }

.select,.btn{
  display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:12px;border:1px solid var(--border);
  background:var(--card);color:var(--text);cursor:pointer;user-select:none;text-align:left;min-height:44px;
}
.select select{appearance:none;background:transparent;border:none;color:inherit;font:inherit;padding-right:18px;outline:none;cursor:pointer}
.select:hover,.btn:hover{box-shadow:0 0 0 3px var(--ring)}

/* Controls block */
.controls{margin-top:10px;display:grid;grid-template-columns:1fr auto;gap:8px;align-items:center}
.search{position:relative;min-width:220px}
.search input{
  width:100%;padding:12px 44px;border-radius:999px;border:1px solid var(--border);
  background:var(--card);color:var(--text);outline:none;box-shadow:inset 0 0 0 1.5px transparent,var(--shadow);
  min-height:44px;
}
.search svg{position:absolute;left:12px;top:50%;transform:translateY(-50%);opacity:.7}
.kbd{position:absolute;right:12px;top:50%;transform:translateY(-50%);font-size:12px;color:var(--muted);border:1px solid var(--border);padding:2px 6px;border-radius:6px;background:var(--bg-soft)}

.breadcrumbs{margin-top:8px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;color:var(--muted);font-size:13px}
.bc a{color:inherit;text-decoration:none;padding:6px 10px;border-radius:999px;background:var(--bg-soft);border:1px solid var(--border)}
.bc .sep{opacity:.6}

/* Grid & Card */
.grid{
  max-width:1200px;margin:18px auto;padding:0 12px;
  display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px
}
.card{
  position:relative;border:1px solid var(--border);border-radius:var(--radius);
  background:linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
  backdrop-filter:blur(var(--blur));-webkit-backdrop-filter:blur(var(--blur));
  padding:12px;text-decoration:none;color:inherit;transition:transform .15s, box-shadow .15s, border-color .15s;box-shadow:var(--shadow);
  text-align:left; -webkit-tap-highlight-color: transparent;
}
.card:hover{transform:translateY(-3px);border-color:var(--ring)}
.thumb{
  height:110px;border-radius:12px;border:1px solid var(--border);display:grid;place-items:center;margin-bottom:8px;
  background:radial-gradient(200px 100px at 60% 0%, rgba(124,92,255,.18), transparent 60%), var(--bg-soft);overflow:hidden
}
.thumb .ext{
  font-size:12px;position:absolute;top:10px;right:10px;padding:4px 8px;border-radius:999px;background:var(--bg-soft);border:1px solid var(--border);color:var(--muted)
}
.thumb img{width:100%;height:100%;object-fit:cover;display:block}
.meta{display:flex;align-items:center;justify-content:space-between;gap:8px}
.name{font-weight:700;font-size:14px;line-height:1.25;word-break:break-word}
.info{display:flex;gap:10px;color:var(--muted);font-size:12px}

/* LIST VIEW — rata kiri */
.list .grid{display:block}
.list .card{
  display:grid;
  grid-template-columns:40px 1fr auto auto; /* icon | name | size | date */
  align-items:center;gap:12px;padding:10px 12px;margin-bottom:10px;text-align:left;
}
.list .thumb{height:40px;margin:0;border-radius:10px}
.list .meta{grid-column:2 / 3; justify-content:flex-start; gap:10px}
.list .name{font-size:15px;text-align:left}
.list .info{grid-column:3 / 5; justify-content:flex-start; gap:20px}
.tag{font-size:11px;color:var(--muted);padding:4px 8px;border:1px solid var(--border);border-radius:999px;background:var(--bg-soft)}

/* Footer */
.footer{max-width:1200px;margin:8px auto 24px;padding:0 12px;color:var(--muted);display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px}
.badge-up{display:inline-flex;align-items:center;gap:6px;padding:6px 10px;border-radius:999px;border:1px dashed var(--border);color:var(--muted);background:var(--bg-soft)}
a.clean{color:inherit;text-decoration:none}

/* ===== MOBILE (≤ 640px) ===== */
@media (max-width: 640px){
  .wrap{padding:0 8px}
  .brand{font-size:16px}
  .brand .logo{width:32px;height:32px}
  .topbar{grid-template-columns:1fr auto}
  .actions{gap:6px}
  .controls{grid-template-columns:1fr; gap:8px}         /* search full width, sort turun */
  .breadcrumbs{font-size:12px; gap:6px}
  .bc a{padding:5px 8px}
  .grid{grid-template-columns:repeat(auto-fill,minmax(150px,1fr)); gap:10px; padding:0 8px}
  .thumb{height:92px}
  .name{font-size:13.5px}
  .info{font-size:11.5px}
  /* List: tumpuk info di bawah nama */
  .list .card{ grid-template-columns:36px 1fr; align-items:flex-start; }
  .list .thumb{height:36px}
  .list .meta{grid-column:2; align-items:center}
  .list .info{ grid-column:2; margin-top:4px; gap:12px; font-size:12px }
  .badge-up{display:none}
}

/* iOS safe area */
@supports(padding:max(0px)){
  .header{padding-top: max(10px, env(safe-area-inset-top));}
  .wrap{padding-left: max(10px, env(safe-area-inset-left)); padding-right: max(10px, env(safe-area-inset-right));}
}
</style>
</head>
<body>
<header class="header">
  <div class="wrap">
    <div class="topbar">
      <div class="brand">
        <div class="logo">⚡</div>
        <div>Mas Anam Ganteng</div>
      </div>

      <!-- ACTIONS: ikon-only di mobile -->
      <div class="actions">
        <button class="btn-icon" id="themeToggle" aria-label="Ganti tema (Light/Dark)" title="Ganti tema (Light/Dark)">🌓</button>
        <button class="btn-icon" id="viewToggle" aria-label="Ganti tampilan Grid/List" title="Ganti tampilan Grid/List">🔳</button>
      </div>
    </div>

    <!-- Controls: search full width, sort di kanan (desktop) & turun (mobile) -->
    <div class="controls">
      <div class="search">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="11" cy="11" r="7" stroke-width="2"/><path d="M21 21l-4.3-4.3" stroke-width="2"/></svg>
        <input id="searchInput" placeholder="Cari project/file… (nama, ekstensi)" autocomplete="off" inputmode="search">
        <span class="kbd">/</span>
      </div>
      <div class="select" title="Urutkan">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 6h18M3 12h18M3 18h18" stroke-width="2"/></svg>
        <select id="sortSelect" aria-label="Sortir">
          <option value="name">Nama</option>
          <option value="date">Tanggal</option>
          <option value="size">Ukuran</option>
        </select>
      </div>
    </div>

    <nav class="breadcrumbs">
      <span class="bc"><a class="clean" href="/">Home</a></span>
      <span class="bc sep">/</span>
      <span class="bc"><a class="clean" href="#">www</a></span>
      <?php if (!empty($crumbs)): ?>
        <span class="bc sep">/</span>
        <?php foreach ($crumbs as $i=>$c): ?>
          <span class="bc"><span class="clean"><?= htmlspecialchars($c) ?></span></span>
          <?php if ($i < count($crumbs)-1): ?><span class="bc sep">/</span><?php endif; ?>
        <?php endforeach; ?>
      <?php endif; ?>
      <span class="badge-up"><?= iconSVG('up') ?> Tekan <b>/</b> untuk fokus pencarian</span>
    </nav>
  </div>
</header>

<main class="grid wrap" id="grid" role="list"></main>

<footer class="footer">
  <div id="countInfo">0 item</div>
  <div id="sizeInfo">Total: -</div>
</footer>

<script>
// ====== DATA ======
const DATA = <?php echo json_encode($items, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;

// ====== STATE ======
let viewMode  = localStorage.getItem('viewMode')  || (matchMedia('(max-width: 640px)').matches ? 'list' : 'grid'); // default list di mobile
let themeMode = localStorage.getItem('themeMode') || 'dark'; // light|dark
let sortBy    = localStorage.getItem('sortBy')    || 'name';
let query     = new URLSearchParams(location.search).get('q') || '';

// ====== EL ======
const grid = document.getElementById('grid');
const countInfo = document.getElementById('countInfo');
const sizeInfo  = document.getElementById('sizeInfo');
const searchInput = document.getElementById('searchInput');
const viewToggle  = document.getElementById('viewToggle');
const sortSelect  = document.getElementById('sortSelect');
const themeToggle = document.getElementById('themeToggle');

// ====== THEME (no auto) ======
function applyTheme(){
  document.documentElement.setAttribute('data-theme', themeMode);
  // ganti ikon sesuai tema untuk feedback visual
  themeToggle.textContent = themeMode === 'dark' ? '🌙' : '🌞';
}
themeToggle.addEventListener('click', ()=>{
  themeMode = themeMode === 'dark' ? 'light' : 'dark';
  localStorage.setItem('themeMode', themeMode);
  applyTheme();
});
applyTheme();

// ====== VIEW ======
function applyView(){
  if (viewMode==='list') {
    document.body.classList.add('list');
    viewToggle.textContent = '📃';
    viewToggle.title = 'Tampilan: List';
    viewToggle.setAttribute('aria-label','Tampilan: List');
  } else {
    document.body.classList.remove('list');
    viewToggle.textContent = '🔳';
    viewToggle.title = 'Tampilan: Grid';
    viewToggle.setAttribute('aria-label','Tampilan: Grid');
  }
  localStorage.setItem('viewMode', viewMode);
}
viewToggle.addEventListener('click', ()=>{
  viewMode = viewMode==='grid' ? 'list' : 'grid';
  applyView(); render();
});
applyView();

// ====== SORT ======
sortSelect.value = sortBy;
sortSelect.addEventListener('change', ()=>{
  sortBy = sortSelect.value;
  localStorage.setItem('sortBy', sortBy);
  render();
});

// ====== SEARCH ======
searchInput.value = query;
searchInput.addEventListener('input', ()=>{
  query = searchInput.value;
  const url = new URL(location.href);
  if (query) url.searchParams.set('q', query); else url.searchParams.delete('q');
  history.replaceState(null,'',url);
  render();
});
window.addEventListener('keydown', (e)=>{
  if (e.key==='/' && document.activeElement!==searchInput){
    e.preventDefault(); searchInput.focus(); searchInput.select();
  }
});

// ====== ICONS ======
function iconFor(type){
  const icons = {
    folder:`<?= iconSVG('folder') ?>`,
    code:`<?= iconSVG('code') ?>`,
    img:`<?= iconSVG('img') ?>`,
    pdf:`<?= iconSVG('pdf') ?>`,
    zip:`<?= iconSVG('zip') ?>`,
    audio:`<?= iconSVG('audio') ?>`,
    video:`<?= iconSVG('video') ?>`,
    doc:`<?= iconSVG('doc') ?>`,
    json:`<?= iconSVG('json') ?>`,
    link:`<?= iconSVG('link') ?>`,
    file:`<?= iconSVG('file') ?>`
  };
  return icons[type] || icons.file;
}

// ====== RENDER ======
function filteredSorted(){
  let arr = DATA.slice();
  const q = query.trim().toLowerCase();
  if (q) arr = arr.filter(it => it.name.toLowerCase().includes(q) || (it.type||'').toLowerCase().includes(q));
  arr.sort((a,b)=>{
    if (a.is_dir!==b.is_dir) return a.is_dir?-1:1;
    if (sortBy==='name') return a.name.localeCompare(b.name,undefined,{numeric:true,sensitivity:'base'});
    if (sortBy==='size') return (a.size||0)-(b.size||0);
    if (sortBy==='date') return (a.mtime||0)-(b.mtime||0);
    return 0;
  });
  return arr;
}

function render(){
  const arr = filteredSorted();
  grid.innerHTML = '';
  let total=0, cnt=0;

  arr.forEach(item=>{
    const a = document.createElement('a');
    a.href = item.href;
    a.className = 'card';
    a.setAttribute('role','listitem');
    a.target = item.is_dir ? '_self' : '_blank';
    const isImg = item.type==='img';
    a.innerHTML = `
      <div class="thumb">
        ${isImg ? `<img src="${item.href}" alt="">` : `${iconFor(item.type)}`}
        <span class="ext">${item.is_dir ? 'DIR' : (item.name.includes('.') ? item.name.split('.').pop().toUpperCase() : item.type.toUpperCase())}</span>
      </div>
      <div class="meta">
        <div class="name" title="${item.name}">${item.name}</div>
        <span class="tag">${item.is_dir?'Folder':item.type.toUpperCase()}</span>
      </div>
      <div class="info">
        <span>📦 ${item.size_h}</span>
        <span>🕒 ${item.mtime_h}</span>
      </div>
    `;
    grid.appendChild(a);
    if (!item.is_dir) total += (item.size||0);
    cnt++;
  });

  countInfo.textContent = `${cnt} item`;
  sizeInfo.textContent = `Total file: ${formatBytes(total)}`;
}

function formatBytes(bytes){
  const u=['B','KB','MB','GB','TB']; let i=0;
  while(bytes>=1024 && i<u.length-1){ bytes/=1024; i++; }
  return (i?bytes.toFixed(2):bytes) + ' ' + u[i];
}

render();
</script>
</body>
</html>

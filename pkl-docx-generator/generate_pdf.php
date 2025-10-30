<?php
// Generate PDF (and HTML) from Markdown report with neat print styles.
// Source: ../attendance/docs/LAPORAN_PKL.md
// Output: output/LAPORAN_PKL.html and output/LAPORAN_PKL.pdf (if wkhtmltopdf available)

ini_set('display_errors', 1);
error_reporting(E_ALL);

$baseDir = __DIR__;
$sourceMd = realpath($baseDir . '/../attendance/docs/LAPORAN_PKL.md');
$outDir   = $baseDir . '/output';
$outHtml  = $outDir . '/LAPORAN_PKL.html';
$outPdf   = $outDir . '/LAPORAN_PKL.pdf';

if (!is_file($sourceMd)) {
  http_response_code(500);
  echo '<h3>Gagal</h3><p>Sumber Markdown tidak ditemukan: attendance/docs/LAPORAN_PKL.md</p>';
  exit;
}
if (!is_dir($outDir)) {
  @mkdir($outDir, 0777, true);
}
if (is_dir($outDir) && !is_writable($outDir)) {
  @chmod($outDir, 0777);
}
if (!is_dir($outDir) || !is_writable($outDir)) {
  http_response_code(500);
  echo '<h3>Gagal</h3><p>Direktori output tidak tersedia/ tidak dapat ditulis: ' . htmlspecialchars($outDir) . '</p>';
  exit;
}

$md = file_get_contents($sourceMd);
// Load metadata
$cfgPath = __DIR__ . '/config.php';
$CFG = file_exists($cfgPath) ? require $cfgPath : [];

// Parse MD to nodes and render HTML
$GLOBALS['_MD_BASEDIR'] = dirname($sourceMd);
$nodes = parse_markdown_min($md);
// Remove duplicate preliminary sections (we will render polished versions)
$nodes = filter_nodes($nodes, [
  'HALAMAN JUDUL',
  'HALAMAN PERSETUJUAN',
  'PERNYATAAN ORISINALITAS',
]);

$htmlBody  = render_html($nodes);
// Build polished prelim pages + body
$htmlPre   = build_cover_html($CFG) . '<div class="page-break"></div>'
          . build_approval_html($CFG) . '<div class="page-break"></div>'
          . build_originality_html($CFG) . '<div class="page-break"></div>';
$html  = wrap_html($htmlPre . $htmlBody);

file_put_contents($outHtml, $html);

// Try to generate PDF using wkhtmltopdf if available
$wkhtmlRaw = function_exists('shell_exec') ? @shell_exec('which wkhtmltopdf 2>/dev/null') : '';
$wkhtml = is_string($wkhtmlRaw) ? trim($wkhtmlRaw) : '';
$pdfOk = false;
if ($wkhtml !== '') {
  $cmd = escapeshellarg($wkhtml)
    . ' --page-size A4 --margin-top 30mm --margin-bottom 30mm --margin-left 40mm --margin-right 30mm'
    . ' --encoding UTF-8 --footer-right "[page]/[toPage]" --footer-font-size 9 '
    . escapeshellarg($outHtml) . ' ' . escapeshellarg($outPdf) . ' 2>&1';
  $out = shell_exec($cmd);
  $pdfOk = is_file($outPdf) && filesize($outPdf) > 0;
}

// Fallback: try headless Chrome/Chromium if wkhtmltopdf is not available
if (!$pdfOk) {
  $chromeRaw = function_exists('shell_exec') ? @shell_exec('which google-chrome 2>/dev/null || which chromium 2>/dev/null || which chromium-browser 2>/dev/null') : '';
  $chrome = is_string($chromeRaw) ? trim($chromeRaw) : '';
  if ($chrome !== '') {
    $cmd = escapeshellarg($chrome)
      . ' --headless --disable-gpu --no-sandbox '
      . ' --print-to-pdf=' . escapeshellarg($outPdf) . ' '
      . escapeshellarg('file://' . $outHtml) . ' 2>&1';
    $out = shell_exec($cmd);
    $pdfOk = is_file($outPdf) && filesize($outPdf) > 0;
  }
}

echo '<h3>Berhasil</h3>';
echo '<p>HTML dibuat: <a href="output/LAPORAN_PKL.html" target="_blank">output/LAPORAN_PKL.html</a></p>';
if ($pdfOk) {
  echo '<p>PDF dibuat: <a href="output/LAPORAN_PKL.pdf" target="_blank">output/LAPORAN_PKL.pdf</a></p>';
} else {
  echo '<p><strong>Catatan:</strong> wkhtmltopdf/Chrome headless tidak tersedia. Anda dapat membuka HTML lalu Print → Save as PDF untuk hasil rapi (aktifkan Headers & Footers untuk nomor halaman).</p>';
}
echo '<p><a class="btn btn-primary" href="index.php">Kembali</a></p>';

// ================= Markdown -> Nodes =================
function parse_markdown_min(string $md): array {
  $lines = preg_split("/\r?\n/", $md);
  $nodes = [];
  $inCode = false; $codeBuf = []; $paraBuf = [];
  $i = 0; $count = count($lines);
  while ($i < $count) {
    $line = $lines[$i];
    if (preg_match('/^```/', $line)) { // code fence
      if ($inCode) { $nodes[] = ['type'=>'code_block','lines'=>$codeBuf]; $codeBuf=[]; $inCode=false; }
      else { if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];$paraBuf=[];} $inCode=true; }
      $i++; continue;
    }
    if ($inCode) { $codeBuf[] = $line; $i++; continue; }

    if (preg_match('/^\s*---\s*$/', $line)) { // page break marker
      if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];$paraBuf=[];}
      $nodes[] = ['type'=>'page_break']; $i++; continue;
    }

    // Image line
    if (preg_match('/^\s*!\[(.*?)\]\(([^)]+)\)\s*$/', $line, $m)) {
      if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];$paraBuf=[];}
      $nodes[]=['type'=>'image','alt'=>trim($m[1]),'src'=>trim($m[2])]; $i++; continue;
    }

    // Table start (robust GFM table detection, supports rows without leading/trailing |)
    if (preg_match('/^\s*\|?.*\|.*$/', $line)) {
      $next = $lines[$i+1] ?? '';
      if (preg_match('/^\s*\|?\s*(:?-{3,}:?\s*\|)+\s*:?-{3,}:?\s*\|?\s*$/', $next)) {
        $headerLine = $line; $i += 2; $rows=[];
        while ($i<$count && preg_match('/^\s*\|?.*\|.*$/',$lines[$i])) { $rows[]=$lines[$i]; $i++; }
        if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];$paraBuf=[];}
        $headers = md_table_split_row($headerLine);
        $data = []; foreach ($rows as $r){$data[] = md_table_split_row($r);} $nodes[]=['type'=>'table','headers'=>$headers,'rows'=>$data];
        continue;
      }
      // Fallback: pipe-separated rows without explicit separator line
      $next2 = $lines[$i+1] ?? '';
      if (preg_match('/\|/', $line) && preg_match('/\|/', $next2)) {
        $headerLine = $line; $i += 1; $rows=[];
        while ($i<$count && preg_match('/\|/', $lines[$i])) { $rows[]=$lines[$i]; $i++; }
        if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];$paraBuf=[];}
        $headers = md_table_split_row($headerLine);
        $data = []; foreach ($rows as $r){$data[] = md_table_split_row($r);} $nodes[]=['type'=>'table','headers'=>$headers,'rows'=>$data];
        continue;
      }
    }

    if (preg_match('/^(#{1,6})\s+(.*)$/', $line, $m)) {
      if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];$paraBuf=[];}
      $nodes[]=['type'=>'heading','level'=>strlen($m[1]),'text'=>trim($m[2])]; $i++; continue;
    }

    if (preg_match('/^\s*[-*+]\s+(.*)$/', $line, $m)) {
      if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];$paraBuf=[];}
      $nodes[]=['type'=>'list_item','text'=>trim($m[1])]; $i++; continue;
    }

    if (trim($line)==='') { if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];$paraBuf=[];} $i++; continue; }
    $paraBuf[]=$line; $i++;
  }
  if ($inCode && $codeBuf){$nodes[]=['type'=>'code_block','lines'=>$codeBuf];}
  if ($paraBuf){$nodes[]=['type'=>'paragraph','text'=>rtrim(join(' ',$paraBuf))];}
  return $nodes;
}
function md_table_split_row(string $line): array {
  $s = trim($line); if ($s!=='' && $s[0]=='|') $s=substr($s,1); if ($s!=='' && substr($s,-1)=='|') $s=substr($s,0,-1);
  $parts = explode('|',$s); $cells=[]; foreach($parts as $p){$cells[]=trim($p);} return $cells;
}

// ================= Nodes -> HTML =================
function format_inline_html(string $s): string {
  $out = '';
  $offset = 0;
  $pattern = '/(\*|_)([^*_]+)\1/';
  while (preg_match($pattern, $s, $m, PREG_OFFSET_CAPTURE, $offset)) {
    $start = $m[0][1];
    $len = strlen($m[0][0]);
    $before = substr($s, $offset, $start - $offset);
    $inner = $m[2][0];
    $out .= htmlspecialchars($before, ENT_QUOTES, 'UTF-8');
    $out .= '<em>'.htmlspecialchars($inner, ENT_QUOTES, 'UTF-8').'</em>';
    $offset = $start + $len;
  }
  $out .= htmlspecialchars(substr($s, $offset), ENT_QUOTES, 'UTF-8');
  return $out;
}

function render_html(array $nodes): string {
  $body='';
  foreach ($nodes as $n) {
    switch ($n['type']) {
      case 'heading':
        $lvl = (int)$n['level']; $tag = 'h'.min(6,max(1,$lvl));
        $txt = format_inline_html((string)$n['text']);
        $body .= "<{$tag}>$txt</{$tag}>\n"; break;
      case 'paragraph':
        $raw = (string)($n['text'] ?? '');
        if (preg_match('/^\[\[(GAMBAR|PANDUAN|ISI)\]\]/', $raw)) {
          $txt = htmlspecialchars($raw, ENT_QUOTES, 'UTF-8');
          $body .= "<p class=\"img-note\">$txt</p>\n";
        } else {
          $txt = format_inline_html($raw);
          $body .= "<p>$txt</p>\n";
        }
        break;
      case 'list_item':
        // group consecutive items into <ul>
        $body .= list_accumulate($n); break;
      case 'code_block':
        $code = htmlspecialchars(join("\n", $n['lines']), ENT_QUOTES, 'UTF-8');
        $body .= "<pre><code>$code</code></pre>\n"; break;
      case 'page_break':
        $body .= '<div class="page-break"></div>'."\n"; break;
      case 'table':
        $body .= build_table_html($n['headers'] ?? [], $n['rows'] ?? []); break;
      case 'image':
        $body .= build_image_html($n['src'] ?? '', $n['alt'] ?? ''); break;
    }
  }
  // wrap lists markers
  $body = finalize_lists($body);

return $body;
}

function base_styles(): string {
  return <<<CSS
/* A4 margin: Left 4 cm, Top/Right/Bottom 3 cm */
@page { size: A4; margin: 30mm 30mm 30mm 40mm; }
body { font-family: 'Times New Roman', serif; font-size: 12pt; line-height: 1.5; color: #111; }
h1,h2,h3 { font-weight: 700; margin: 18pt 0 10pt; color: #111; }
h1 { font-size: 20pt; text-align: center; text-transform: uppercase; letter-spacing: 0.5px; }
h2 { font-size: 16pt; margin-top: 16pt; }
h3 { font-size: 14pt; margin-top: 12pt; text-transform: uppercase; text-align: center; }
p { text-align: justify; margin: 0 0 10pt; text-indent: 1.25cm; }
/* Do not indent the first paragraph after headings or in special pages */
h1 + p, h2 + p, h3 + p, .approval p, .originality p, .cover p, .cover .cover-desc { text-indent: 0; }
ul { margin: 0 0 10pt 18pt; }
pre { background: #f7f7f7; padding: 8pt; border-radius: 4pt; overflow-x: auto; }
code { font-family: 'Courier New', monospace; font-size: 10.5pt; }
.page-break { page-break-before: always; }
table { border-collapse: collapse; width: 100%; margin: 8pt 0 16pt; table-layout: fixed; }
th, td { border: 1px solid #333; padding: 6pt 8pt; vertical-align: top; word-break: break-word; }
tr, td, th { page-break-inside: avoid; }
th { background: #f0f0f0; font-weight: 700; }
img { display: block; max-width: 100%; height: auto; margin: 8pt auto; }
.img-note { color: #d00; font-style: italic; }

/* Cover & approvals */
.cover { text-align: center; margin-top: 20mm; }
.cover .cover-title { font-size: 22pt; font-weight: 700; letter-spacing: 0.5px; }
.cover .cover-subtitle { font-size: 16pt; margin-top: 8mm; text-transform: uppercase; }
.cover .cover-desc { margin-top: 6mm; }
.cover .cover-authors { margin-top: 18mm; }
.cover .author { margin-top: 3mm; }
.cover .cover-inst { margin-top: 25mm; }
.cover .program, .cover .faculty, .cover .univ { font-size: 12pt; }
.cover .program, .cover .faculty, .cover .univ { text-transform: uppercase; }
.cover .year { margin-top: 10mm; font-size: 12pt; }

.approval h2, .originality h2 { text-align: center; text-transform: uppercase; }
.approval p { text-align: left; }
table.ttd { border: none; }
table.ttd td { border: none; }
CSS;
}

// Simple UL accumulation: we use placeholder markers and then wrap them
function list_accumulate($n): string { static $buf=''; $txt = format_inline_html((string)$n['text']); return "<!--LI-->$txt<!--/LI-->\n"; }
function finalize_lists(string $html): string {
  if (strpos($html, '<!--LI-->') === false) return $html;
  $parts = preg_split('/(<!--LI-->.*?<!--\/LI-->)/s', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
  $out=''; $in=false;
  foreach ($parts as $p) {
    if (preg_match('/^<!--LI-->(.*?)<!--\/LI-->$/s', $p, $m)) {
      if (!$in) { $out.='<ul>'; $in=true; }
      $out.='<li>'.$m[1].'</li>';
    } else {
      if ($in) { $out.='</ul>'; $in=false; }
      $out.=$p;
    }
  }
  if ($in) $out.='</ul>';
  return $out;
}

function build_table_html(array $headers, array $rows): string {
  $h=''; foreach ($headers as $c){ $h.='<th>'.htmlspecialchars($c,ENT_QUOTES,'UTF-8').'</th>'; }
  $r=''; foreach ($rows as $row){ $r.='<tr>'; foreach ($row as $c){ $r.='<td>'.htmlspecialchars($c,ENT_QUOTES,'UTF-8').'</td>'; } $r.='</tr>'; }
  return '<table><thead><tr>'.$h.'</tr></thead><tbody>'.$r.'</tbody></table>';
}

function build_image_html(string $src, string $alt): string {
  $path = resolve_image_path($src);
  if ($path && is_readable($path)) {
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    $mime = 'image/png'; if (in_array($ext,['jpg','jpeg'])) $mime='image/jpeg'; elseif ($ext==='gif') $mime='image/gif';
    $data = base64_encode(file_get_contents($path));
    return '<figure><img src="data:'.$mime.';base64,'.$data.'" alt="'.htmlspecialchars($alt,ENT_QUOTES,'UTF-8').'"/></figure>';
  }
  return '<p><em>[Gambar tidak ditemukan: '.htmlspecialchars($src,ENT_QUOTES,'UTF-8').']</em></p>';
}

function resolve_image_path(string $src): ?string {
  if ($src==='' ) return null;
  if ($src[0]=='/' && is_readable($src)) return $src;
  $base = $GLOBALS['_MD_BASEDIR'] ?? __DIR__;
  $p = realpath($base . DIRECTORY_SEPARATOR . $src); if ($p && is_readable($p)) return $p;
  $root = realpath(__DIR__ . '/..'); if ($root){ $p2 = realpath($root . DIRECTORY_SEPARATOR . $src); if ($p2 && is_readable($p2)) return $p2; }
  return null;
}
function wrap_html(string $body): string {
  $css = base_styles();
  return "<!doctype html><html lang=\"id\"><head><meta charset=\"utf-8\"><meta name=\"viewport\" content=\"width=device-width, initial-scale=1\"><title>Laporan PKL</title><style>$css</style></head><body>".$body."</body></html>";
}

function filter_nodes(array $nodes, array $removeHeadings): array {
  $out = [];
  $skip = false; $skipLevel = 0;
  foreach ($nodes as $n) {
    if ($n['type'] === 'heading') {
      $text = strtoupper(trim($n['text'] ?? ''));
      if (in_array($text, $removeHeadings, true)) {
        $skip = true; $skipLevel = (int)($n['level'] ?? 1);
        continue;
      }
      if ($skip && (int)($n['level'] ?? 1) <= $skipLevel) {
        $skip = false; $skipLevel = 0; // end of skipped block
      }
    }
    if ($skip) continue;
    $out[] = $n;
  }
  return $out;
}

function build_cover_html(array $cfg): string {
  $title  = htmlspecialchars($cfg['report_title'] ?? 'LAPORAN PKL', ENT_QUOTES, 'UTF-8');
  $name   = htmlspecialchars($cfg['student_name'] ?? '', ENT_QUOTES, 'UTF-8');
  $nim    = htmlspecialchars($cfg['student_id'] ?? '', ENT_QUOTES, 'UTF-8');
  $program= htmlspecialchars($cfg['program'] ?? '', ENT_QUOTES, 'UTF-8');
  $faculty= htmlspecialchars($cfg['faculty'] ?? '', ENT_QUOTES, 'UTF-8');
  $univ   = htmlspecialchars($cfg['university'] ?? '', ENT_QUOTES, 'UTF-8');
  $year   = htmlspecialchars($cfg['year'] ?? '', ENT_QUOTES, 'UTF-8');
  // Optional logos (left/right) if provided in config
  $logoLeft = $cfg['logo_left'] ?? '';
  $logoRight = $cfg['logo_right'] ?? '';
  $logoLeftHtml = '';
  $logoRightHtml = '';
  if ($logoLeft) {
    $lp = resolve_image_path($logoLeft);
    if ($lp && is_readable($lp)) {
      $ext = strtolower(pathinfo($lp, PATHINFO_EXTENSION));
      $mime = 'image/png'; if (in_array($ext,['jpg','jpeg'])) $mime='image/jpeg'; elseif ($ext==='gif') $mime='image/gif';
      $data = base64_encode(file_get_contents($lp));
      $logoLeftHtml = '<img style="height:22mm; float:left; margin-top:0;" src="data:'.$mime.';base64,'.$data.'" alt="logo-left"/>';
    }
  }
  if ($logoRight) {
    $rp = resolve_image_path($logoRight);
    if ($rp && is_readable($rp)) {
      $ext = strtolower(pathinfo($rp, PATHINFO_EXTENSION));
      $mime = 'image/png'; if (in_array($ext,['jpg','jpeg'])) $mime='image/jpeg'; elseif ($ext==='gif') $mime='image/gif';
      $data = base64_encode(file_get_contents($rp));
      $logoRightHtml = '<img style="height:22mm; float:right; margin-top:0;" src="data:'.$mime.';base64,'.$data.'" alt="logo-right"/>';
    }
  }
  return <<<HTML
<section class="cover">
  <div class="cover-logos" style="height:24mm;">
    $logoLeftHtml
    $logoRightHtml
  </div>
  <div class="cover-upper">
    <div class="cover-title">LAPORAN PRAKTEK KERJA LAPANGAN</div>
    <div class="cover-subtitle">$title</div>
    <div class="cover-desc">Diajukan untuk memenuhi persyaratan kelulusan<br/>Mata kuliah Praktek Kerja Lapangan</div>
  </div>
  <div class="cover-authors">
    <div class="by">Oleh :</div>
    <div class="author">$name &nbsp;&nbsp; $nim</div>
  </div>
  <div class="cover-inst">
    <div class="program">PROGRAM STUDI $program</div>
    <div class="faculty">$faculty</div>
    <div class="univ">$univ</div>
    <div class="year">$year</div>
  </div>
</section>
HTML;
}

function build_approval_html(array $cfg): string {
  $name   = htmlspecialchars($cfg['student_name'] ?? '', ENT_QUOTES, 'UTF-8');
  $nim    = htmlspecialchars($cfg['student_id'] ?? '', ENT_QUOTES, 'UTF-8');
  $program= htmlspecialchars($cfg['program'] ?? '', ENT_QUOTES, 'UTF-8');
  $super  = htmlspecialchars($cfg['supervisor_name'] ?? '', ENT_QUOTES, 'UTF-8');
  $nidn   = htmlspecialchars($cfg['supervisor_nidn'] ?? '', ENT_QUOTES, 'UTF-8');
  $head   = htmlspecialchars($cfg['head_of_program'] ?? '', ENT_QUOTES, 'UTF-8');
  $headn  = htmlspecialchars($cfg['head_nidn'] ?? '', ENT_QUOTES, 'UTF-8');
  $city   = htmlspecialchars($cfg['city'] ?? '', ENT_QUOTES, 'UTF-8');
  $date   = htmlspecialchars($cfg['approval_date'] ?: '', ENT_QUOTES, 'UTF-8');
  $title  = htmlspecialchars($cfg['report_title'] ?? '', ENT_QUOTES, 'UTF-8');
  $compSup= htmlspecialchars($cfg['company_supervisor_name'] ?? '', ENT_QUOTES, 'UTF-8');
  $compTit= htmlspecialchars($cfg['company_supervisor_title'] ?? 'Pembimbing Lapangan', ENT_QUOTES, 'UTF-8');
  return <<<HTML
<section class="approval">
  <h2>HALAMAN PERSETUJUAN LAPORAN PRAKTEK KERJA LAPANGAN</h2>
  <p><strong>Nama</strong>: $name &nbsp;&nbsp; <strong>NIM</strong>: $nim<br/>
     <strong>Jurusan</strong>: $program<br/>
     <strong>Judul Praktek Kerja Lapangan</strong>: $title</p>
  <p style="margin-top:10mm;">$city, $date</p>
  <table class="ttd" style="width:100%;">
    <tr>
      <td style="width:50%; text-align:center; vertical-align:top;">
        Menyetujui<br/>Dosen Pembimbing<br/><br/><br/><br/>
        <u>$super</u><br/>NIDN. $nidn
      </td>
      <td style="width:50%; text-align:center; vertical-align:top;">
        $compTit<br/><br/><br/><br/><br/>
        <u>$compSup</u><br/>
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; padding-top:14mm;">
        Mengetahui<br/>Ketua Jurusan $program<br/><br/><br/><br/>
        <u>$head</u><br/>NIDN. $headn
      </td>
    </tr>
  </table>
</section>
HTML;
}

function build_originality_html(array $cfg): string {
  $name   = htmlspecialchars($cfg['student_name'] ?? '', ENT_QUOTES, 'UTF-8');
  $nim    = htmlspecialchars($cfg['student_id'] ?? '', ENT_QUOTES, 'UTF-8');
  $city   = htmlspecialchars($cfg['city'] ?? '', ENT_QUOTES, 'UTF-8');
  $date   = htmlspecialchars($cfg['approval_date'] ?: '', ENT_QUOTES, 'UTF-8');
  return <<<HTML
<section class="originality">
  <h2>PERNYATAAN ORISINALITAS</h2>
  <p>Saya menyatakan dengan penuh tanggung jawab bahwa, sejauh pengetahuan saya, laporan PKL ini tidak memuat karya ilmiah yang diajukan oleh orang lain dalam kegiatan akademik di perguruan tinggi. Selain itu, tidak ada karya atau pendapat yang telah ditulis atau diterbitkan oleh orang lain, kecuali secara jelas disebutkan dalam laporan ini dan tercantum dalam daftar pustaka. Segala sumber referensi yang digunakan telah saya sertakan dengan benar sesuai dengan kaidah penulisan yang berlaku.</p>
  <p style="margin-top:10mm;">$city, $date</p>
  <p><strong>$name</strong><br/>NIM $nim</p>
</section>
HTML;
}

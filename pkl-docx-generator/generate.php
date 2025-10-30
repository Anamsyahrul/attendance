<?php
// Generator DOCX sederhana dari Markdown, tanpa dependensi eksternal.
// Membaca: ../attendance/docs/LAPORAN_PKL.md
// Menulis: output/LAPORAN_PKL.docx

ini_set('display_errors', 1);
error_reporting(E_ALL);

$baseDir = __DIR__;
$sourceMd = realpath($baseDir . '/../attendance/docs/LAPORAN_PKL.md');
$outDir   = $baseDir . '/output';
$outFile  = $outDir . '/LAPORAN_PKL.docx';

if (!is_file($sourceMd)) {
  http_response_code(500);
  echo '<h3>Gagal</h3><p>Sumber Markdown tidak ditemukan: attendance/docs/LAPORAN_PKL.md</p>';
  exit;
}

// Pastikan direktori output tersedia dan bisa ditulis
if (!is_dir($outDir)) {
  @mkdir($outDir, 0777, true);
}
// Coba chmod jika belum writable
if (is_dir($outDir) && !is_writable($outDir)) {
  @chmod($outDir, 0777);
}
if (!is_dir($outDir) || !is_writable($outDir)) {
  http_response_code(500);
  echo '<h3>Gagal</h3><p>Direktori output tidak tersedia/ tidak dapat ditulis: ' . htmlspecialchars($outDir) . '</p>';
  exit;
}

if (!class_exists('ZipArchive')) {
  echo '<h3>Gagal</h3><p>Ekstensi PHP ZipArchive tidak tersedia.</p>';
  exit;
}

$markdown = file_get_contents($sourceMd);

// Simpan base dir markdown untuk resolusi gambar relatif
$GLOBALS['_MD_BASEDIR'] = dirname($sourceMd);

// Parser Markdown minimal: heading, list, paragraf, code block, page break (---)
$nodes = parse_markdown_min($markdown);

// Bangun berkas DOCX ke file sementara terlebih dahulu
$zip = new ZipArchive();
$tmpBase = function_exists('sys_get_temp_dir') ? sys_get_temp_dir() : $outDir;
if (!is_dir($tmpBase) || !is_writable($tmpBase)) {
  $tmpBase = $outDir; // fallback
}
$tmpDocx = rtrim($tmpBase, '/\\') . '/LAPORAN_PKL_' . uniqid() . '.docx';
if ($zip->open($tmpDocx, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
  echo '<h3>Gagal</h3><p>Tidak bisa menulis file sementara DOCX: ' . htmlspecialchars($tmpDocx) . '</p>';
  exit;
}

// Tambahkan part inti DOCX
$zip->addFromString('[Content_Types].xml', content_types_xml());
$zip->addFromString('_rels/.rels', rels_xml());
$zip->addFromString('docProps/core.xml', core_props_xml('Laporan PKL', 'PKL DOCX Generator'));
$zip->addFromString('docProps/app.xml', app_props_xml());
// Bangun document.xml dan kumpulan media/rel
$docXml = document_xml($nodes);
$zip->addFromString('word/document.xml', $docXml);
$zip->addFromString('word/styles.xml', styles_xml());
$zip->addFromString('word/numbering.xml', numbering_xml());
// Tambah rels dokumen dinamis (styles, numbering, images)
$zip->addFromString('word/_rels/document.xml.rels', document_rels_xml());

// Tambahkan media (gambar) jika ada
if (!empty($GLOBALS['_DOCX_MEDIA']) && is_array($GLOBALS['_DOCX_MEDIA'])) {
  foreach ($GLOBALS['_DOCX_MEDIA'] as $m) {
    $src = $m['src'];
    $dest = $m['dest'];
    if (is_readable($src)) {
      $zip->addFile($src, $dest);
    }
  }
}

$ok = $zip->close();
if ($ok !== true) {
  @unlink($tmpDocx);
  echo '<h3>Gagal</h3><p>ZipArchive gagal menutup berkas sementara.</p>';
  exit;
}

// Pindahkan file sementara ke output final
if (!@rename($tmpDocx, $outFile)) {
  // Jika rename gagal (misal beda filesystem), coba copy lalu hapus sumbernya
  if (!@copy($tmpDocx, $outFile)) {
    @unlink($tmpDocx);
    echo '<h3>Gagal</h3><p>Tidak dapat memindahkan file sementara ke output: ' . htmlspecialchars($outFile) . '</p>';
    exit;
  }
  @unlink($tmpDocx);
}

echo '<h3>Berhasil</h3>';
echo '<p>DOCX dibuat: <a href="output/LAPORAN_PKL.docx">output/LAPORAN_PKL.docx</a></p>';
echo '<p><a class="btn btn-primary" href="output/LAPORAN_PKL.docx">Download</a> ';
echo '<a class="btn btn-secondary" href="index.php">Kembali</a></p>';

// ================= Helpers =================

function parse_markdown_min(string $md): array {
  $lines = preg_split("/\r?\n/", $md);
  $nodes = [];
  $inCode = false;
  $codeBuf = [];
  $paraBuf = [];
  $i = 0;
  $count = count($lines);
  while ($i < $count) {
    $line = $lines[$i];
    // Code fence toggle
    if (preg_match('/^```/', $line)) {
      if ($inCode) {
        // tutup
        $nodes[] = ['type' => 'code_block', 'lines' => $codeBuf];
        $codeBuf = [];
        $inCode = false;
      } else {
        // flush paragraf sebelum mulai code
        if ($paraBuf) {
          $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
          $paraBuf = [];
        }
        $inCode = true;
      }
      $i++;
      continue;
    }
    if ($inCode) {
      $codeBuf[] = $line;
      $i++;
      continue;
    }

    // Page break marker
    if (preg_match('/^\s*---\s*$/', $line)) {
      if ($paraBuf) {
        $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
        $paraBuf = [];
      }
      $nodes[] = ['type' => 'page_break'];
      $i++;
      continue;
    }

    // Image (standalone line): ![alt](src)
    if (preg_match('/^\s*!\[(.*?)\]\(([^)]+)\)\s*$/', $line, $m)) {
      if ($paraBuf) {
        $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
        $paraBuf = [];
      }
      $nodes[] = ['type' => 'image', 'alt' => trim($m[1]), 'src' => trim($m[2])];
      $i++;
      continue;
    }

    // Markdown Table detection (robust): header row + separator, supports rows without boundary |
    if (preg_match('/^\s*\|?.*\|.*$/', $line)) {
      $next = $lines[$i+1] ?? '';
      if (preg_match('/^\s*\|?\s*(:?-{3,}:?\s*\|)+\s*:?-{3,}:?\s*\|?\s*$/', $next)) {
        // parse table (GFM)
        $headerLine = $line;
        $i += 2; // skip separator
        $rows = [];
        // Collect row lines while match table row
        while ($i < $count && preg_match('/^\s*\|?.*\|.*$/', $lines[$i])) {
          $rows[] = $lines[$i];
          $i++;
        }
        // Flush pending paragraph
        if ($paraBuf) {
          $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
          $paraBuf = [];
        }
        // Parse cells
        $headers = md_table_split_row($headerLine);
        $data = [];
        foreach ($rows as $r) {
          $data[] = md_table_split_row($r);
        }
        $nodes[] = ['type' => 'table', 'headers' => $headers, 'rows' => $data];
        continue; // do not increment i here; we already moved pointer
      }
      // Fallback: pipe-separated rows without explicit separator line
      $next2 = $lines[$i+1] ?? '';
      if (preg_match('/\|/', $line) && preg_match('/\|/', $next2)) {
        $headerLine = $line; $i += 1; $rows=[];
        while ($i < $count && preg_match('/\|/', $lines[$i])) { $rows[] = $lines[$i]; $i++; }
        if ($paraBuf) {
          $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
          $paraBuf = [];
        }
        $headers = md_table_split_row($headerLine);
        $data = [];
        foreach ($rows as $r) { $data[] = md_table_split_row($r); }
        $nodes[] = ['type' => 'table', 'headers' => $headers, 'rows' => $data];
        continue;
      }
    }

    // Heading #, ##, ###
    if (preg_match('/^(#{1,6})\s+(.*)$/', $line, $m)) {
      if ($paraBuf) {
        $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
        $paraBuf = [];
      }
      $level = strlen($m[1]);
      $text  = trim($m[2]);
      $nodes[] = ['type' => 'heading', 'level' => $level, 'text' => $text];
      $i++;
      continue;
    }

    // List item
    if (preg_match('/^\s*[-*+]\s+(.*)$/', $line, $m)) {
      if ($paraBuf) {
        $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
        $paraBuf = [];
      }
      $nodes[] = ['type' => 'list_item', 'text' => trim($m[1])];
      $i++;
      continue;
    }

    // Blank line => flush paragraph buffer
    if (trim($line) === '') {
      if ($paraBuf) {
        $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
        $paraBuf = [];
      }
      $i++;
      continue;
    }

    // default: part of a paragraph
    $paraBuf[] = $line;
    $i++;
  }
  if ($inCode && $codeBuf) {
    $nodes[] = ['type' => 'code_block', 'lines' => $codeBuf];
    $codeBuf = [];
  }
  if ($paraBuf) {
    $nodes[] = ['type' => 'paragraph', 'text' => rtrim(join(" ", $paraBuf))];
  }
  return $nodes;
}

function md_table_split_row(string $line): array {
  // Remove boundary |
  $s = trim($line);
  if (strlen($s) && $s[0] === '|') $s = substr($s, 1);
  if (strlen($s) && substr($s, -1) === '|') $s = substr($s, 0, -1);
  $parts = explode('|', $s);
  $cells = [];
  foreach ($parts as $p) {
    $cells[] = trim($p);
  }
  return $cells;
}

function xml($s): string {
  return htmlspecialchars($s, ENT_XML1 | ENT_COMPAT, 'UTF-8');
}

function split_emphasis_segments(string $text): array {
  $segs = [];
  $offset = 0;
  $pattern = '/(\*|_)([^*_]+)\1/';
  while (preg_match($pattern, $text, $m, PREG_OFFSET_CAPTURE, $offset)) {
    $start = $m[0][1];
    $len = strlen($m[0][0]);
    if ($start > $offset) {
      $segs[] = ['i'=>false, 't'=>substr($text, $offset, $start - $offset)];
    }
    $segs[] = ['i'=>true, 't'=>$m[2][0]];
    $offset = $start + $len;
  }
  if ($offset < strlen($text)) {
    $segs[] = ['i'=>false, 't'=>substr($text, $offset)];
  }
  return $segs;
}

function build_runs_from_segments(array $segs): string {
  $out = '';
  foreach ($segs as $s) {
    $t = xml($s['t']);
    if (!empty($s['i'])) {
      $out .= '<w:r><w:rPr><w:i/></w:rPr><w:t xml:space="preserve">'.$t.'</w:t></w:r>';
    } else {
      $out .= '<w:r><w:t xml:space="preserve">'.$t.'</w:t></w:r>';
    }
  }
  return $out;
}

function content_types_xml(): string {
  return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Default Extension="png" ContentType="image/png"/>
  <Default Extension="jpg" ContentType="image/jpeg"/>
  <Default Extension="jpeg" ContentType="image/jpeg"/>
  <Default Extension="gif" ContentType="image/gif"/>
  <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
  <Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>
  <Override PartName="/word/numbering.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.numbering+xml"/>
  <Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>
  <Override PartName="/docProps/app.xml" ContentType="application/vnd.openxmlformats-officedocument.extended-properties+xml"/>
 </Types>
XML;
}

function rels_xml(): string {
  return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>
XML;
}

function document_rels_xml(): string {
  // Base rels for styles and numbering
  $rels = [
    ['id' => 'rId1', 'type' => 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles', 'target' => 'styles.xml'],
    ['id' => 'rId2', 'type' => 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/numbering', 'target' => 'numbering.xml'],
  ];
  // Append image rels if any
  if (!empty($GLOBALS['_DOCX_REL_MEDIA']) && is_array($GLOBALS['_DOCX_REL_MEDIA'])) {
    foreach ($GLOBALS['_DOCX_REL_MEDIA'] as $rm) {
      $rels[] = ['id' => $rm['rId'], 'type' => $rm['type'], 'target' => $rm['target']];
    }
  }
  $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\" standalone=\"yes\"?>\n";
  $xml .= '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
  foreach ($rels as $r) {
    $xml .= '<Relationship Id="'.xml($r['id']).'" Type="'.xml($r['type']).'" Target="'.xml($r['target']).'"/>';
  }
  $xml .= '</Relationships>';
  return $xml;
}

function core_props_xml_template(): string {
  return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:dcmitype="http://purl.org/dc/dcmitype/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance">
  <dc:title>XML_TITLE</dc:title>
  <dc:creator>XML_CREATOR</dc:creator>
  <cp:lastModifiedBy>XML_CREATOR</cp:lastModifiedBy>
  <dcterms:created xsi:type="dcterms:W3CDTF">XML_NOW</dcterms:created>
  <dcterms:modified xsi:type="dcterms:W3CDTF">XML_NOW</dcterms:modified>
</cp:coreProperties>
XML;
}

function app_props_xml(): string {
  return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Properties xmlns="http://schemas.openxmlformats.org/officeDocument/2006/extended-properties" xmlns:vt="http://schemas.openxmlformats.org/officeDocument/2006/docPropsVTypes">
  <Application>PKL DOCX Generator</Application>
  <DocSecurity>0</DocSecurity>
  <ScaleCrop>false</ScaleCrop>
  <LinksUpToDate>false</LinksUpToDate>
  <SharedDoc>false</SharedDoc>
  <HyperlinksChanged>false</HyperlinksChanged>
  <AppVersion>16.0000</AppVersion>
</Properties>
XML;
}

function styles_xml(): string {
  return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:style w:type="paragraph" w:default="1" w:styleId="Normal">
    <w:name w:val="Normal"/>
    <w:qFormat/>
    <w:pPr>
      <w:spacing w:line="360" w:lineRule="auto"/>
      <w:ind w:firstLine="720"/>
      <w:jc w:val="both"/>
    </w:pPr>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman" w:cs="Times New Roman"/>
      <w:sz w:val="24"/>
    </w:rPr>
  </w:style>
  <!-- Body paragraph without first-line indent (for first paragraph after a heading) -->
  <w:style w:type="paragraph" w:styleId="BodyNoIndent">
    <w:name w:val="Body No Indent"/>
    <w:basedOn w:val="Normal"/>
    <w:qFormat/>
    <w:pPr>
      <w:ind w:firstLine="0"/>
      <w:jc w:val="both"/>
    </w:pPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading1">
    <w:name w:val="heading 1"/>
    <w:basedOn w:val="Normal"/>
    <w:next w:val="Normal"/>
    <w:qFormat/>
    <w:pPr><w:keepNext/><w:spacing w:before="240" w:after="120"/><w:jc w:val="center"/></w:pPr>
    <w:rPr><w:b/><w:sz w:val="32"/><w:caps/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading2">
    <w:name w:val="heading 2"/>
    <w:basedOn w:val="Normal"/>
    <w:next w:val="Normal"/>
    <w:qFormat/>
    <w:pPr><w:spacing w:before="200" w:after="100"/></w:pPr>
    <w:rPr><w:b/><w:sz w:val="28"/><w:caps/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Heading3">
    <w:name w:val="heading 3"/>
    <w:basedOn w:val="Normal"/>
    <w:next w:val="Normal"/>
    <w:qFormat/>
    <w:pPr><w:spacing w:before="160" w:after="80"/><w:jc w:val="center"/></w:pPr>
    <w:rPr><w:b/><w:sz w:val="24"/><w:caps/></w:rPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="ListParagraph">
    <w:name w:val="List Paragraph"/>
    <w:basedOn w:val="Normal"/>
    <w:pPr>
      <w:ind w:left="720"/>
      <w:spacing w:after="100"/>
    </w:pPr>
  </w:style>
  <w:style w:type="paragraph" w:styleId="Code">
    <w:name w:val="Code"/>
    <w:basedOn w:val="Normal"/>
    <w:rPr>
      <w:rFonts w:ascii="Courier New" w:hAnsi="Courier New" w:cs="Courier New"/>
      <w:sz w:val="20"/>
    </w:rPr>
  </w:style>
</w:styles>
XML;
}

function numbering_xml(): string {
  return <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:numbering xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:abstractNum w:abstractNumId="1">
    <w:multiLevelType w:val="singleLevel"/>
    <w:lvl w:ilvl="0">
      <w:numFmt w:val="bullet"/>
      <w:lvlText w:val="•"/>
      <w:pPr><w:ind w:left="720" w:hanging="360"/></w:pPr>
      <w:rPr/>
    </w:lvl>
  </w:abstractNum>
  <w:num w:numId="1">
    <w:abstractNumId w:val="1"/>
  </w:num>
</w:numbering>
XML;
}

function document_xml(array $nodes): string {
  // Prepare globals to collect media
  $GLOBALS['_DOCX_MEDIA'] = [];
  $GLOBALS['_DOCX_REL_MEDIA'] = [];
  $mediaIndex = 1;
  $picIdCounter = 1000;
  // Build body
  $body = '';
  $afterHeading = false;
  foreach ($nodes as $n) {
    switch ($n['type']) {
      case 'heading':
        $lvl = (int)$n['level'];
        $textRaw = (string)$n['text'];
        $style = $lvl <= 1 ? 'Heading1' : ($lvl == 2 ? 'Heading2' : 'Heading3');
        $runs = build_runs_from_segments(split_emphasis_segments($textRaw));
        $body .= "<w:p><w:pPr><w:pStyle w:val=\"{$style}\"/></w:pPr>{$runs}</w:p>";
        $afterHeading = true;
        break;
      case 'paragraph':
        $raw = (string)($n['text'] ?? '');
        if (preg_match('/^\[\[(GAMBAR|PANDUAN|ISI)\]\]/', $raw)) { break; }
        $runs = build_runs_from_segments(split_emphasis_segments($raw));
        if ($afterHeading) {
          $body .= "<w:p><w:pPr><w:pStyle w:val=\"BodyNoIndent\"/></w:pPr>{$runs}</w:p>";
        } else {
          $body .= "<w:p>{$runs}</w:p>";
        }
        $afterHeading = false;
        break;
      case 'list_item':
        $runs = build_runs_from_segments(split_emphasis_segments((string)$n['text']));
        $body .= "<w:p><w:pPr><w:pStyle w:val=\"ListParagraph\"/><w:numPr><w:ilvl w:val=\"0\"/><w:numId w:val=\"1\"/></w:numPr></w:pPr>{$runs}</w:p>";
        $afterHeading = false;
        break;
      case 'table':
        $body .= build_tbl_xml($n['headers'] ?? [], $n['rows'] ?? []);
        $afterHeading = false;
        break;
      case 'code_block':
        foreach ($n['lines'] as $line) {
          $text = xml($line);
          $body .= "<w:p><w:pPr><w:pStyle w:val=\"Code\"/></w:pPr><w:r><w:t xml:space=\"preserve\">{$text}</w:t></w:r></w:p>";
        }
        $afterHeading = false;
        break;
      case 'page_break':
        $body .= '<w:p><w:r><w:br w:type="page"/></w:r></w:p>';
        $afterHeading = false;
        break;
      case 'image':
        // Resolve path
        $srcRaw = $n['src'];
        $alt = (string)($n['alt'] ?? 'Gambar');
        $src = resolve_image_path($srcRaw);
        if ($src && is_readable($src)) {
          $ext = strtolower(pathinfo($src, PATHINFO_EXTENSION));
          if (!in_array($ext, ['png','jpg','jpeg','gif'])) {
            // Unsupported; fallback to alt text
            $body .= '<w:p><w:r><w:t>'.xml('[Gambar tidak didukung: '.$srcRaw.']').'</w:t></w:r></w:p>';
            break;
          }
          $rid = 'rIdImg'.$mediaIndex;
          $mediaName = 'image'.$mediaIndex.'.'.$ext;
          $dest = 'word/media/'.$mediaName;
          $GLOBALS['_DOCX_MEDIA'][] = ['src'=>$src, 'dest'=>$dest];
          $GLOBALS['_DOCX_REL_MEDIA'][] = [
            'rId'=>$rid,
            'type'=>'http://schemas.openxmlformats.org/officeDocument/2006/relationships/image',
            'target'=>'media/'.$mediaName
          ];
          // Size
          $cx = 4000000; $cy = 3000000; // defaults (EMU)
          if ($info = @getimagesize($src)) {
            $pxW = $info[0]; $pxH = $info[1];
            $emuPerPx = 9525; // ~96 DPI
            $cx = (int)($pxW * $emuPerPx);
            $cy = (int)($pxH * $emuPerPx);
            // limit width to page width minus margins (~ 11906 - 2*1440 dxa equivalent -> EMU). Rough cap 6 inches.
            $maxCx = 6 * 914400; // 6 inches
            if ($cx > $maxCx) { $scale = $maxCx / $cx; $cx = (int)($cx*$scale); $cy = (int)($cy*$scale); }
          }
          $picIdCounter++;
          $body .= build_image_inline_xml($rid, $cx, $cy, $alt, $picIdCounter);
          $mediaIndex++;
        } else {
          $body .= '<w:p><w:r><w:t>'.xml('[Gambar tidak ditemukan: '.$srcRaw.']').'</w:t></w:r></w:p>';
        }
        break;
    }
  }

  // Section properties (A4)
  // A4 with margin: Left 4 cm, Top/Right/Bottom 3 cm
  // 1 cm ≈ 567 twips; 4 cm ≈ 2268; 3 cm ≈ 1701
  $sectPr = '<w:sectPr>'
    . '<w:pgSz w:w="11906" w:h="16838"/>'
    . '<w:pgMar w:top="1701" w:right="1701" w:bottom="1701" w:left="2268" w:header="708" w:footer="708" w:gutter="0"/>'
    . '</w:sectPr>';
  
  $xml = <<<XML
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:body>
    BODY_XML
    SECT_XML
  </w:body>
</w:document>
XML;
  $xml = str_replace('BODY_XML', $body, $xml);
  $xml = str_replace('SECT_XML', $sectPr, $xml);
  return $xml;
}

function resolve_image_path(string $src): ?string {
  // Absolute path
  if (preg_match('/^\//', $src) && is_readable($src)) return $src;
  // Relative to markdown base dir
  $base = $GLOBALS['_MD_BASEDIR'] ?? __DIR__;
  $p = realpath($base . DIRECTORY_SEPARATOR . $src);
  if ($p && is_readable($p)) return $p;
  // Also try relative to project root (htdocs)
  $root = realpath(__DIR__ . '/..');
  if ($root) {
    $p2 = realpath($root . DIRECTORY_SEPARATOR . $src);
    if ($p2 && is_readable($p2)) return $p2;
  }
  return null;
}

function build_tbl_xml(array $headers, array $rows): string {
  $xml = '<w:tbl>';
  $xml .= '<w:tblPr>'
        . '<w:tblStyle w:val="TableGrid"/>'
        . '<w:tblW w:w="0" w:type="auto"/>'
        . '<w:tblBorders>'
        . '<w:top w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
        . '<w:left w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
        . '<w:bottom w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
        . '<w:right w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
        . '<w:insideH w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
        . '<w:insideV w:val="single" w:sz="4" w:space="0" w:color="auto"/>'
        . '</w:tblBorders>'
        . '</w:tblPr>';
  // Define grid columns with equal widths to stabilize layout
  $colCount = 0;
  if (!empty($headers)) { $colCount = count($headers); }
  elseif (!empty($rows)) { $colCount = count($rows[0]); }
  if ($colCount > 0) {
    $total = 9000; // twips approx width for table area
    $colW = (int) max(1000, floor($total / $colCount));
    $xml .= '<w:tblGrid>';
    for ($i = 0; $i < $colCount; $i++) { $xml .= '<w:gridCol w:w="'.$colW.'"/>'; }
    $xml .= '</w:tblGrid>';
  }
  // Header row
  if ($headers) {
    $xml .= '<w:tr>';
    foreach ($headers as $h) {
      $xml .= '<w:tc><w:p><w:r><w:rPr><w:b/></w:rPr><w:t>'.xml($h).'</w:t></w:r></w:p></w:tc>';
    }
    $xml .= '</w:tr>';
  }
  foreach ($rows as $row) {
    $xml .= '<w:tr>';
    foreach ($row as $c) {
      $xml .= '<w:tc><w:p><w:r><w:t>'.xml($c).'</w:t></w:r></w:p></w:tc>';
    }
    $xml .= '</w:tr>';
  }
  $xml .= '</w:tbl>';
  return $xml;
}

function build_image_inline_xml(string $rid, int $cx, int $cy, string $alt, int $docPrId = 1): string {
  // Basic inline drawing with specified size
  $alt = xml($alt);
  $xml = <<<XML
<w:p>
  <w:r>
    <w:drawing>
      <wp:inline xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing" distT="0" distB="0" distL="0" distR="0">
        <wp:extent cx="$cx" cy="$cy"/>
        <wp:docPr id="$docPrId" name="Picture" descr="$alt"/>
        <a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">
          <a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">
            <pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">
              <pic:nvPicPr>
                <pic:cNvPr id="0" name="Image"/>
                <pic:cNvPicPr/>
              </pic:nvPicPr>
              <pic:blipFill>
                <a:blip r:embed="$rid" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"/>
                <a:stretch><a:fillRect/></a:stretch>
              </pic:blipFill>
              <pic:spPr>
                <a:xfrm>
                  <a:off x="0" y="0"/>
                  <a:ext cx="$cx" cy="$cy"/>
                </a:xfrm>
                <a:prstGeom prst="rect"><a:avLst/></a:prstGeom>
              </pic:spPr>
            </pic:pic>
          </a:graphicData>
        </a:graphic>
      </wp:inline>
    </w:drawing>
  </w:r>
</w:p>
XML;
  return $xml;
}

// Post-process replace placeholders in core props XML (XML_TITLE, XML_CREATOR, XML_NOW)
function core_props_xml_process_placeholders(string $xml, string $title, string $creator): string {
  $now = gmdate('Y-m-d\TH:i:s\Z');
  $xml = str_replace('XML_TITLE', xml($title), $xml);
  $xml = str_replace('XML_CREATOR', xml($creator), $xml);
  $xml = str_replace('XML_NOW', $now, $xml);
  return $xml;
}

// Override to inject processed props
function core_props_xml(string $title, string $creator): string {
  $raw = core_props_xml_template();
  return core_props_xml_process_placeholders($raw, $title, $creator);
}

<?php
// Sederhana: halaman dengan tombol untuk generate DOCX
?><!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PKL DOCX Generator</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>body{padding:2rem}</style>
  </head>
<body>
  <div class="container">
    <h1 class="mb-3">PKL DOCX Generator</h1>
    <p class="text-muted">Mengubah <code>attendance/docs/LAPORAN_PKL.md</code> menjadi berkas <code>DOCX</code> atau <code>PDF</code> yang rapi.</p>
    <div class="d-flex gap-2">
      <a class="btn btn-primary" href="generate.php">Generate DOCX</a>
      <a class="btn btn-success" href="generate_pdf.php">Generate PDF</a>
      <a class="btn btn-outline-secondary" href="../attendance/docs/LAPORAN_PKL.md" target="_blank">Lihat Markdown</a>
    </div>
    <hr>
    <p>Hasil DOCX: <code>output/LAPORAN_PKL.docx</code> — Hasil PDF/HTML: <code>output/LAPORAN_PKL.pdf</code>, <code>output/LAPORAN_PKL.html</code>.</p>
  </div>
</body>
</html>

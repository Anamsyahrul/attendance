# PKL DOCX Generator

Proyek kecil untuk menghasilkan laporan PKL (DOCX) dari berkas Markdown.

- Sumber konten: `../attendance/docs/LAPORAN_PKL.md`
- Hasil DOCX: `output/LAPORAN_PKL.docx`

Cara pakai (via browser):
- Jalankan server Apache (XAMPP/LAMPP/Laragon)
- Buka: `http://localhost/pkl-docx-generator/`
- Klik tombol Generate untuk membuat file DOCX

Catatan:
- Generator ini tidak membutuhkan Composer/eksternal lib, memanfaatkan `ZipArchive` + WordprocessingML.
- Dukungan Markdown: heading (#, ##, ###), paragraf, list (- ), pemisah halaman (---), blok kode (```).
- Gambar/mermaid diabaikan (jadi teks). Anda bisa menggantinya manual setelah DOCX dibuat.

# 🚀 Quick Start Guide - VS Code Setup

## ✅ Langkah 1: Install Extension (PENTING!)

### Cara Cepat (Recommended):
1. Tekan `Ctrl+Shift+P`
2. Ketik: `Extensions: Show Recommended Extensions`
3. Klik tombol **"Install All"** (install semua sekaligus)
4. Tunggu sampai selesai (~5-10 menit)

### Cara Manual (Satu per satu):
Tekan `Ctrl+Shift+X` lalu cari dan install:

#### 🔥 WAJIB Install:
- ✅ **PHP Intelephense** (bmewburn.vscode-intelephense-client)
- ✅ **Material Icon Theme** (pkief.material-icon-theme)
- ✅ **Auto Rename Tag** (formulahendry.auto-rename-tag)
- ✅ **Auto Close Tag** (formulahendry.auto-close-tag)

#### 🌟 Sangat Direkomendasikan:
- ⭐ **GitLens** (eamodio.gitlens)
- ⭐ **Error Lens** (usernamehw.errorlens)
- ⭐ **Better Comments** (aaron-bond.better-comments)
- ⭐ **TODO Highlight** (wayou.vscode-todo-highlight)
- ⭐ **Live Server** (ritwickdey.liveserver)

---

## ✅ Langkah 2: Aktifkan Icon Theme

1. Tekan `Ctrl+Shift+P`
2. Ketik: `Preferences: File Icon Theme`
3. Pilih **"Material Icon Theme"**
4. Icon file/folder langsung berubah cantik! 🎨

---

## ✅ Langkah 3: Reload VS Code

1. Tekan `Ctrl+Shift+P`
2. Ketik: `Developer: Reload Window`
3. VS Code akan restart dan semua konfigurasi aktif! ✨

---

## ✅ Langkah 4: Test Fitur

### Test 1: Snippet
1. Buat file baru: `test.php`
2. Ketik: `html5` lalu tekan `Tab`
3. Template HTML5 lengkap muncul! ✅

### Test 2: Auto Save
1. Edit file `test.php`
2. Tunggu 1 detik (jangan tekan `Ctrl+S`)
3. File otomatis tersimpan! ✅

### Test 3: Format On Save
1. Tulis kode berantakan:
```php
<?php
$nama="Budi";echo $nama;
?>
```
2. Tekan `Ctrl+S` atau tunggu 1 detik
3. Kode otomatis rapi! ✅

### Test 4: Terminal
1. Tekan **Ctrl+`** (backtick, tombol sebelah angka 1)
2. Terminal muncul di bawah! ✅
3. Ketik: `php -v` untuk cek versi PHP

### Test 5: Quick Open
1. Tekan `Ctrl+P`
2. Ketik nama file yang ada di project
3. File langsung terbuka! ✅

---

## 🎨 Langkah 5: Customization (Optional)

### Ganti Tema Warna
1. Tekan `Ctrl+K` lalu `Ctrl+T`
2. Pilih tema favorit (coba beberapa!)

**Rekomendasi Tema:**
- Default Dark Modern ✅ (sudah aktif)
- One Dark Pro 🌙
- Dracula Official 🧛
- Night Owl 🦉
- Monokai Pro 🎨

### Ganti Font (Optional)
1. Download & install font: [Fira Code](https://github.com/tonsky/FiraCode) atau [JetBrains Mono](https://www.jetbrains.com/lp/mono/)
2. Buka Settings: `Ctrl+,`
3. Cari: `font family`
4. Ubah jadi: `Fira Code, Consolas`

### Ubah Ukuran Font
1. Tekan `Ctrl+,`
2. Cari: `font size`
3. Ubah sesuai kenyamanan (default: 14)

---

## 📚 Langkah 6: Pelajari Shortcuts

### 5 Shortcut Paling Penting:
| No | Shortcut | Fungsi | Frekuensi |
|----|----------|--------|-----------|
| 1️⃣ | **Ctrl+`** | **Toggle Terminal** | ⭐⭐⭐⭐⭐ |
| 2️⃣ | `Ctrl+P` | Quick Open File | ⭐⭐⭐⭐⭐ |
| 3️⃣ | `Ctrl+D` | Duplikat Baris | ⭐⭐⭐⭐ |
| 4️⃣ | `Ctrl+/` | Comment Line | ⭐⭐⭐⭐ |
| 5️⃣ | `Shift+Alt+F` | Format Code | ⭐⭐⭐⭐ |

> 💡 **Tip**: Practice shortcut ini 10x sehari selama 3 hari untuk muscle memory!

---

## 🎯 Langkah 7: Workflow Harian

### Morning Routine:
```bash
1. Buka VS Code
2. Ctrl+K Ctrl+O → Buka folder project
3. Ctrl+` → Buka terminal
4. Ctrl+Shift+B → Start PHP Server (jika perlu)
5. Mulai coding! 🚀
```

### Saat Coding:
```bash
1. Ctrl+P → Quick open file
2. Ketik snippet (html5, phpclass, dll) + Tab
3. Ctrl+Space → Autocomplete
4. Ctrl+S → Save & Auto format
5. Ctrl+` → Jalankan command di terminal
```

### Before Commit:
```bash
1. Shift+Alt+F → Format all files
2. Ctrl+Shift+F → Search TODO/FIXME
3. Ctrl+Shift+G → Git panel
4. Review changes → Commit! ✅
```

---

## 🔥 Tips Pro

### 1. Multi Cursor Power
```php
// Ubah semua $user jadi $admin dalam 3 detik:
// 1. Cursor di $user
// 2. Ctrl+D (berkali-kali sampai semua ke-select)
// 3. Ketik $admin
// Done! 🎉
```

### 2. Quick Line Manipulation
```php
// Pindah baris: Alt+↑ atau Alt+↓
// Duplikat baris: Ctrl+D
// Hapus baris: Ctrl+Shift+K
// Comment baris: Ctrl+/
```

### 3. Split Editor
```bash
# Buka 2 file sekaligus:
Ctrl+\ → Split editor
Drag file ke kanan/kiri
Ctrl+1/2/3 → Switch focus
```

### 4. Zen Mode (Fokus Total)
```bash
Ctrl+K Z → Aktifkan Zen Mode
Esc Esc → Keluar Zen Mode
```

---

## 🐛 Troubleshooting

### Extension tidak muncul?
- **Solusi**: Pastikan internet aktif → Reload: `Ctrl+Shift+P` → `Developer: Reload Window`

### Autocomplete tidak muncul?
- **Solusi**: Install "PHP Intelephense" → Reload VS Code

### Format on save tidak jalan?
- **Solusi**: 
  1. Buka Settings: `Ctrl+,`
  2. Cari: `format on save`
  3. Pastikan ✅ checked
  4. Install formatter untuk bahasa yang dipakai

### Terminal tidak muncul saat Ctrl+`?
- **Solusi**: 
  - Cek keyboard: backtick (`) di sebelah angka 1
  - Atau gunakan: `Ctrl+J` → Akan muncul panel bawah

### Auto save terlalu cepat/lambat?
- **Solusi**:
  1. Buka Settings: `Ctrl+,`
  2. Cari: `auto save delay`
  3. Ubah angka (default: 1000ms = 1 detik)

---

## 📦 Package Manager (Optional)

### Untuk PHP Projects:
```bash
# Composer (Dependency manager PHP)
composer install
composer update
```

### Untuk Frontend:
```bash
# NPM (untuk Bootstrap, jQuery, dll)
npm install
npm update
```

---

## ✅ Checklist Final

Pastikan semua ini sudah ✅:

- [ ] Install semua recommended extensions
- [ ] Aktifkan Material Icon Theme
- [ ] Reload VS Code
- [ ] Test snippet: `html5` + Tab
- [ ] Test terminal: **Ctrl+`**
- [ ] Test quick open: `Ctrl+P`
- [ ] Test auto save: Edit file tanpa save manual
- [ ] Test format: Save file dengan format berantakan
- [ ] Hafal 5 shortcut utama
- [ ] Bookmark file `SHORTCUTS_CHEATSHEET.md`

---

## 🎓 Next Steps

### Untuk Pemula:
1. 📖 Baca: `SHORTCUTS_CHEATSHEET.md`
2. 🎯 Practice 5 shortcut utama setiap hari
3. 🧪 Experiment dengan snippet yang tersedia
4. 🌈 Coba berbagai tema & icon theme

### Untuk Advanced:
1. 🔧 Setup Xdebug untuk debugging
2. 🌿 Install GitLens & pelajari Git workflow
3. 📦 Setup Composer untuk PHP project
4. 🎨 Custom keybindings sesuai workflow
5. 🤖 Explore Emmet untuk HTML/CSS cepat

---

## 🆘 Butuh Bantuan?

### Resources:
- 📚 [VS Code Docs](https://code.visualstudio.com/docs)
- ⌨️ [Keyboard Shortcuts PDF](https://code.visualstudio.com/shortcuts/keyboard-shortcuts-windows.pdf)
- 🎥 [VS Code YouTube Channel](https://www.youtube.com/code)

### Files di `.vscode/`:
- `README_KONFIGURASI.md` → Dokumentasi lengkap semua konfigurasi
- `SHORTCUTS_CHEATSHEET.md` → Daftar lengkap shortcuts
- `settings.json` → Konfigurasi editor
- `snippets.code-snippets` → Code templates
- `extensions.json` → Rekomendasi extensions

---

## 🎉 Selamat!

Setup VS Code Anda sekarang sudah:
- ✅ Modern & nyaman di mata
- ✅ Produktif dengan shortcuts & snippets
- ✅ Auto save & format
- ✅ IntelliSense & autocomplete
- ✅ Git integration
- ✅ Terminal terintegrasi

**Happy Coding! 🚀✨**

---

*Last updated: January 2025*
*Dibuat dengan ❤️ untuk developer Indonesia*

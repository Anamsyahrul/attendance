# 🎨 Konfigurasi VS Code - Panduan Lengkap

## 📁 File Konfigurasi yang Telah Dibuat

### 1. **settings.json** - Pengaturan Utama
Berisi konfigurasi lengkap untuk membuat VS Code lebih nyaman dan produktif.

#### Fitur Utama:
- ✅ **Tampilan Modern** - Tema dark yang nyaman di mata
- ✅ **Font & Ukuran Optimal** - Consolas 14px dengan line height sempurna
- ✅ **Auto Save** - File otomatis tersimpan setiap 1 detik
- ✅ **Format On Save** - Kode otomatis terformat saat save
- ✅ **Minimap** - Navigasi cepat dengan minimap di kanan
- ✅ **Bracket Colorization** - Warna berbeda untuk kurung berpasangan
- ✅ **IntelliSense** - Autocomplete yang cerdas
- ✅ **PHP Optimized** - Konfigurasi khusus untuk PHP

---

### 2. **extensions.json** - Rekomendasi Extension
Daftar extension yang direkomendasikan untuk development PHP & Web.

#### Extension yang Direkomendasikan:

##### 🐘 PHP Development
- **PHP Intelephense** - IntelliSense & autocomplete PHP terbaik
- **PHP Debug** - Debug PHP dengan Xdebug
- **PHP Namespace Resolver** - Import namespace otomatis

##### 🌐 Web Development
- **HTML CSS Support** - Support lengkap HTML/CSS
- **Auto Rename Tag** - Rename tag HTML otomatis
- **Auto Close Tag** - Close tag HTML otomatis
- **CSS Peek** - Lihat definisi CSS dari HTML

##### 🗄️ Database
- **MySQL Client** - Manajemen database MySQL
- **SQLTools** - SQL query & management

##### 📊 Git
- **GitLens** - Git tools advanced
- **Git Graph** - Visualisasi git history

##### ⚡ Productivity
- **Error Lens** - Error langsung terlihat di baris kode
- **TODO Highlight** - Highlight TODO, FIXME, NOTE
- **Better Comments** - Komentar lebih berwarna
- **Indent Rainbow** - Warna berbeda tiap level indentasi
- **Color Highlight** - Preview warna di kode

##### 🎨 Theme & Icons
- **Material Icon Theme** - Icon file/folder yang cantik

#### Cara Install Extension:
1. Buka VS Code
2. Tekan `Ctrl+Shift+P`
3. Ketik: `Extensions: Show Recommended Extensions`
4. Klik "Install All"

---

### 3. **keybindings.json** - Shortcut Keyboard
Konfigurasi shortcut untuk produktivitas maksimal.

#### Shortcut Penting:

| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+Shift+E` | Buka Explorer |
| `Ctrl+Shift+F` | Buka Search |
| `Ctrl+Shift+G` | Buka Git |
| `Ctrl+B` | Toggle Sidebar |
| **Ctrl+`** | Toggle Terminal |
| `Ctrl+Shift+\`` | Terminal Baru |
| `Alt+↑/↓` | Pindah baris atas/bawah |
| `Ctrl+D` | Duplikat baris/selection |
| `Ctrl+/` | Comment/uncomment |
| `Shift+Alt+F` | Format document |
| `Ctrl+Shift+K` | Hapus baris |
| `Ctrl+Alt+↑/↓` | Multi cursor |

---

### 4. **snippets.code-snippets** - Code Snippets
Template kode siap pakai untuk PHP, HTML, SQL, dan lainnya.

#### Cara Menggunakan Snippets:
Cukup ketik prefix lalu tekan `Tab` atau `Enter`

#### PHP Snippets:
| Prefix | Deskripsi |
|--------|-----------|
| `phpbasic` | Template PHP dasar |
| `phpclass` | Template class PHP |
| `phpfunc` | Function PHP |
| `echo` | Echo statement |
| `foreach` | Foreach loop |
| `if` | If statement |

#### Database Snippets:
| Prefix | Deskripsi |
|--------|-----------|
| `phpdbconnect` | MySQL connection |
| `phpquery` | MySQL query |
| `sqlselect` | SQL SELECT |
| `sqlinsert` | SQL INSERT |
| `sqlupdate` | SQL UPDATE |
| `sqldelete` | SQL DELETE |

#### HTML Snippets:
| Prefix | Deskripsi |
|--------|-----------|
| `html5` | Template HTML5 lengkap |
| `form` | Form HTML |
| `input` | Input dengan Bootstrap |
| `bscontainer` | Bootstrap container |
| `bsrow` | Bootstrap row |
| `bscard` | Bootstrap card |

---

### 5. **tasks.json** - Task Automation
Task untuk menjalankan server, check syntax, dll.

#### Task Yang Tersedia:

1. **Start PHP Server** - `Ctrl+Shift+B`
   - Menjalankan PHP built-in server di port 8000
   
2. **Check PHP Syntax**
   - Cek syntax error file PHP yang aktif
   
3. **Open in Browser**
   - Buka file di browser

4. **Composer Install/Update**
   - Install/update dependencies composer

#### Cara Menjalankan Task:
1. Tekan `Ctrl+Shift+P`
2. Ketik: `Tasks: Run Task`
3. Pilih task yang ingin dijalankan

---

### 6. **launch.json** - Debug Configuration
Konfigurasi untuk debugging PHP dengan Xdebug.

#### Debug Configurations:
1. **Listen for Xdebug** - Debug dengan Xdebug (port 9003)
2. **Launch currently open script** - Debug file yang sedang dibuka
3. **Launch Built-in Server** - Debug dengan built-in server

---

## 🚀 Cara Mengaktifkan Semua Fitur

### 1. Install Extension yang Direkomendasikan
```bash
# Buka Command Palette
Ctrl+Shift+P

# Ketik dan pilih:
Extensions: Show Recommended Extensions

# Klik "Install All"
```

### 2. Reload VS Code
```bash
# Tekan:
Ctrl+Shift+P

# Ketik:
Developer: Reload Window
```

### 3. Setup PHP Intelephense (Optional)
Untuk hasil terbaik, disable PHP built-in:
```json
{
  "php.suggest.basic": false
}
```

### 4. Setup Xdebug untuk Debugging (Optional)
Edit `php.ini` Anda:
```ini
[XDebug]
zend_extension=xdebug
xdebug.mode=debug
xdebug.start_with_request=yes
xdebug.client_port=9003
```

---

## 💡 Tips Produktivitas

### Multi Cursor
- `Ctrl+Alt+↑/↓` - Tambah cursor di atas/bawah
- `Ctrl+D` - Select next occurrence
- `Alt+Click` - Tambah cursor di posisi klik

### Quick Search
- `Ctrl+P` - Quick open file
- `Ctrl+Shift+F` - Search in files
- `Ctrl+F` - Find in current file
- `Ctrl+H` - Find and replace

### Code Navigation
- `F12` - Go to definition
- `Alt+F12` - Peek definition
- `Shift+F12` - Find all references
- `Ctrl+Shift+O` - Go to symbol

### Terminal
- **Ctrl+`** - Toggle terminal
- `Ctrl+Shift+\`` - New terminal
- `Ctrl+PageUp/PageDown` - Switch terminal

### Panel Management
- `Ctrl+B` - Toggle sidebar
- `Ctrl+J` - Toggle bottom panel
- `Ctrl+\` - Split editor

---

## 🎨 Tema & Ikon Alternatif

### Tema Populer:
- **One Dark Pro** - Tema dark populer
- **Dracula Official** - Tema Dracula
- **Material Theme** - Material design
- **Night Owl** - Tema untuk night coding
- **Monokai Pro** - Tema premium

### Icon Theme:
- **Material Icon Theme** (Recommended ✅)
- **vscode-icons**
- **Fluent Icons**

Cara ganti tema:
1. `Ctrl+K` lalu `Ctrl+T`
2. Pilih tema yang diinginkan

---

## 🔧 Kustomisasi Lebih Lanjut

### Ubah Font
Edit di `settings.json`:
```json
{
  "editor.fontFamily": "Fira Code, Consolas",
  "editor.fontLigatures": true,
  "editor.fontSize": 14
}
```

Font yang recommended:
- **Fira Code** (dengan ligature)
- **JetBrains Mono**
- **Cascadia Code**
- **Source Code Pro**

### Ubah Warna Tema Custom
Edit di `settings.json`:
```json
{
  "workbench.colorCustomizations": {
    "editor.background": "#1e1e1e",
    "editor.foreground": "#d4d4d4"
  }
}
```

---

## 📚 Sumber Daya Tambahan

- [VS Code Docs](https://code.visualstudio.com/docs)
- [PHP Intelephense](https://intelephense.com/)
- [VS Code Keyboard Shortcuts](https://code.visualstudio.com/shortcuts/keyboard-shortcuts-windows.pdf)

---

## 🎯 Checklist Setup

- [ ] Install semua extension yang direkomendasikan
- [ ] Reload VS Code
- [ ] Test snippet (ketik `html5` lalu Tab)
- [ ] Test shortcut (`Ctrl+\`` untuk terminal)
- [ ] Test auto save (edit file, tunggu 1 detik)
- [ ] Test format on save (save file dengan format berantakan)
- [ ] (Optional) Setup Xdebug untuk debugging
- [ ] (Optional) Install font Fira Code atau JetBrains Mono

---

## 🆘 Troubleshooting

### Extension tidak muncul?
- Pastikan VS Code terkoneksi internet
- Coba reload: `Ctrl+Shift+P` → `Developer: Reload Window`

### Format on save tidak berfungsi?
- Install formatter untuk bahasa yang digunakan
- Untuk PHP: Install "PHP Intelephense"

### Autocomplete lambat?
- Tutup folder/file yang tidak perlu
- Exclude folder besar di settings (node_modules, vendor)

### Xdebug tidak berfungsi?
- Pastikan Xdebug sudah terinstall: `php -v`
- Cek port: Default 9003 (Xdebug 3) atau 9000 (Xdebug 2)

---

**Selamat coding! 🚀✨**

*Konfigurasi ini dibuat untuk memberikan pengalaman development terbaik di VS Code*

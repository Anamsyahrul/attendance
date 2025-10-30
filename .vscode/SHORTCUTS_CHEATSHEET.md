# ⌨️ VS Code Shortcuts Cheat Sheet

## 🔥 Shortcut Paling Sering Digunakan

### 📂 Navigasi & Panel
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+Shift+E` | 📁 Buka Explorer (file browser) |
| `Ctrl+Shift+F` | 🔍 Buka Search (cari di semua file) |
| `Ctrl+Shift+G` | 🌿 Buka Source Control (Git) |
| `Ctrl+Shift+D` | 🐛 Buka Debug panel |
| `Ctrl+Shift+X` | 🧩 Buka Extensions |
| `Ctrl+B` | ↔️ Toggle Sidebar (sembunyikan/tampilkan) |
| `Ctrl+J` | ↕️ Toggle Panel bawah |
| **Ctrl+`** | 💻 **Toggle Terminal** |
| `Ctrl+Shift+\`` | ➕ Buka Terminal baru |

### 📝 Editing Cepat
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+D` | 🔄 Duplikat baris/selection |
| `Ctrl+Shift+K` | ❌ Hapus baris |
| `Alt+↑` / `Alt+↓` | ⬆️⬇️ Pindah baris atas/bawah |
| `Ctrl+/` | 💬 Comment/uncomment baris |
| `Shift+Alt+A` | 💬 Block comment |
| `Ctrl+Enter` | ➕ Baris baru di bawah |
| `Ctrl+Shift+Enter` | ➕ Baris baru di atas |
| `Shift+Alt+F` | ✨ Format document |
| `Ctrl+K Ctrl+F` | ✨ Format selection |

### 🎯 Selection & Multi Cursor
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+L` | 📍 Select baris |
| `Ctrl+D` | 🎯 Select next occurrence (multi select) |
| `Ctrl+Shift+L` | 🎯 Select all occurrences |
| `Ctrl+Alt+↑` / `↓` | ✏️ Multi cursor atas/bawah |
| `Alt+Click` | ✏️ Tambah cursor di posisi klik |
| `Shift+Alt+Drag` | ⬜ Column selection |
| `Ctrl+U` | ↩️ Undo cursor position |

### 🔍 Search & Replace
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+F` | 🔍 Find di file |
| `Ctrl+H` | 🔄 Find & Replace di file |
| `Ctrl+Shift+F` | 🔍 Find di semua file |
| `Ctrl+Shift+H` | 🔄 Replace di semua file |
| `F3` / `Shift+F3` | ⏭️ Next/Previous match |
| `Alt+Enter` | 🎯 Select all matches |

### 📂 File & Editor Management
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+P` | 🚀 Quick open file |
| `Ctrl+N` | 📄 New file |
| `Ctrl+S` | 💾 Save file |
| `Ctrl+Shift+S` | 💾 Save as |
| `Ctrl+W` | ❌ Close editor |
| `Ctrl+K Ctrl+W` | ❌ Close all editors |
| `Ctrl+Tab` | 🔄 Switch editor (next) |
| `Ctrl+Shift+Tab` | 🔄 Switch editor (previous) |
| `Ctrl+\` | ⬌ Split editor |
| `Ctrl+1` / `2` / `3` | 👁️ Focus editor group |

### 🔎 Code Navigation
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+G` | 🎯 Go to line |
| `Ctrl+Shift+O` | 📑 Go to symbol dalam file |
| `Ctrl+T` | 🌐 Go to symbol di workspace |
| `F12` | 📍 Go to definition |
| `Alt+F12` | 👁️ Peek definition |
| `Shift+F12` | 🔗 Find all references |
| `Ctrl+K F12` | 👁️ Open definition to side |
| `Alt+←` / `→` | ↶↷ Navigate back/forward |

### 💡 IntelliSense & Suggestions
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+Space` | 💡 Trigger suggest |
| `Ctrl+Shift+Space` | 💡 Trigger parameter hints |
| `Tab` | ✅ Accept suggestion |
| `Esc` | ❌ Close suggestion |
| `Ctrl+.` | 💡 Quick fix |

### 🐛 Debug
| Shortcut | Fungsi |
|----------|--------|
| `F5` | ▶️ Start/Continue debugging |
| `Shift+F5` | ⏹️ Stop debugging |
| `F9` | 🔴 Toggle breakpoint |
| `F10` | ⏭️ Step over |
| `F11` | ⬇️ Step into |
| `Shift+F11` | ⬆️ Step out |
| `Ctrl+K Ctrl+I` | 👁️ Show hover |

### 📋 Command Palette & Settings
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+Shift+P` | 🎨 Command Palette |
| `Ctrl+,` | ⚙️ Open Settings |
| `Ctrl+K Ctrl+S` | ⌨️ Keyboard Shortcuts |
| `Ctrl+K Ctrl+T` | 🎨 Change theme |

### 🌿 Git (dengan GitLens)
| Shortcut | Fungsi |
|----------|--------|
| `Ctrl+Shift+G` | 🌿 Source Control |
| `Ctrl+Enter` | ✅ Commit (di SCM input) |

---

## 🎓 Tips & Tricks

### 1. Quick File Navigation
- `Ctrl+P` lalu ketik nama file → Buka file cepat
- `Ctrl+P` ketik `@` → Go to symbol
- `Ctrl+P` ketik `:` → Go to line
- `Ctrl+P` ketik `?` → Help tentang quick open

### 2. Multi Cursor Magic
```php
// Contoh: Ubah semua $user menjadi $admin
// 1. Select $user
// 2. Tekan Ctrl+D berkali-kali untuk select semua occurrence
// 3. Langsung ketik $admin
```

### 3. Line Manipulation
```php
// Duplikat baris: Ctrl+D
// Pindah baris: Alt+↑ atau Alt+↓
// Hapus baris: Ctrl+Shift+K
```

### 4. Format Code Cepat
- `Shift+Alt+F` → Format seluruh file
- Select code lalu `Ctrl+K Ctrl+F` → Format selection saja

### 5. Zen Mode (Fokus Penuh)
- `Ctrl+K Z` → Aktifkan Zen Mode (fullscreen tanpa distraksi)
- `Esc Esc` → Keluar dari Zen Mode

### 6. Split Editor
- `Ctrl+\` → Split editor
- `Ctrl+1/2/3` → Focus ke editor group
- Drag file ke samping untuk split manual

### 7. Terminal Multiple
- **Ctrl+`** → Toggle terminal
- `Ctrl+Shift+\`` → Terminal baru
- `Ctrl+PageUp/PageDown` → Switch terminal

### 8. Fold/Unfold Code
- `Ctrl+Shift+[` → Fold (collapse)
- `Ctrl+Shift+]` → Unfold (expand)
- `Ctrl+K Ctrl+0` → Fold all
- `Ctrl+K Ctrl+J` → Unfold all

---

## 🔥 Workflow Recommended

### Workflow Harian:
1. **Buka VS Code**: `Windows+R` → ketik `code` → Enter
2. **Buka Folder**: `Ctrl+K Ctrl+O`
3. **Quick Open File**: `Ctrl+P`
4. **Toggle Terminal**: **Ctrl+`**
5. **Start Server**: `Ctrl+Shift+B` (Task: Start PHP Server)

### Saat Coding:
1. Ketik `html5` + `Tab` → Template HTML
2. Ketik `phpclass` + `Tab` → Template PHP Class
3. `Ctrl+Space` → Trigger autocomplete
4. `Shift+Alt+F` → Format code
5. `Ctrl+S` → Save (otomatis format)

### Saat Debugging:
1. Set breakpoint: `F9`
2. Start debug: `F5`
3. Step through: `F10` (over) / `F11` (into)

---

## 📖 Snippet Quick Reference

### PHP:
- `phpbasic` → Template PHP basic
- `phpclass` → Class template
- `phpfunc` → Function
- `foreach` → Foreach loop
- `phpdbconnect` → MySQL connection

### HTML:
- `html5` → HTML5 template lengkap
- `form` → Form template
- `input` → Input dengan Bootstrap
- `bscontainer` → Bootstrap container
- `bscard` → Bootstrap card

### SQL:
- `sqlselect` → SELECT query
- `sqlinsert` → INSERT query
- `sqlupdate` → UPDATE query
- `sqldelete` → DELETE query

---

## 🎯 Practice Challenge

Coba shortcut ini 10x untuk muscle memory:

- [ ] `Ctrl+P` → Buka file (10x)
- [ ] **Ctrl+`** → Toggle terminal (10x)
- [ ] `Ctrl+D` → Duplikat baris (10x)
- [ ] `Alt+↑/↓` → Pindah baris (10x)
- [ ] `Ctrl+/` → Comment (10x)
- [ ] `Shift+Alt+F` → Format (10x)
- [ ] `Ctrl+Shift+E` → Explorer (10x)

---

**Selamat produktif! 🚀**

*Print atau bookmark cheatsheet ini untuk referensi cepat*

from pathlib import Path
from textwrap import wrap

from docx import Document
from docx.enum.table import WD_CELL_VERTICAL_ALIGNMENT, WD_TABLE_ALIGNMENT
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.shared import Cm, Inches, Pt
from PIL import Image, ImageDraw, ImageFont


BASE = Path(__file__).resolve().parent
OUT = BASE / "Draft Skripsi Garden Barbershop BAB I-III.docx"
IMG_DIR = BASE / "_generated_diagrams_revised"
IMG_DIR.mkdir(exist_ok=True)

ITALIC_TERMS = [
    "Android",
    "Google Spreadsheet",
    "Google Sheets API",
    "backend",
    "frontend",
    "database",
    "user friendly",
    "framework",
    "Waterfall",
    "Black Box Testing",
    "Unified Modeling Language",
    "Unified Modelling Language",
    "Use Case Diagram",
    "Activity Diagram",
    "Sequence Diagram",
    "Class Diagram",
    "Entity Relationship Diagram",
    "User Interface",
    "Application Programming Interface",
    "Point of Sale",
    "mobile",
    "real time",
    "login",
    "online",
    "API",
]

refs = [
    {
        "num": 1,
        "authors": "Y. S. Rahayu, Y. Saputra, dan D. Irawan",
        "year": "2024",
        "title": "Implementasi Metode Waterfall Pada Pengembangan Sistem Informasi Mobile E-Disarpus",
        "source": "ZONAsi: Jurnal Sistem Informasi, vol. 6, no. 2, pp. 523-533, Mei 2024.",
        "focus": "Metode Waterfall pada sistem informasi mobile.",
        "result": "Waterfall digunakan melalui analisis kebutuhan, perancangan, implementasi, pengujian, dan pemeliharaan.",
        "relevance": "Mendukung metode pengembangan sistem pada penelitian ini.",
        "diff": "Objek terdahulu e-Disarpus, sedangkan penelitian ini Garden Barbershop.",
    },
    {
        "num": 2,
        "authors": "F. Refwahajan dan A. F. Waluyo",
        "year": "2024",
        "title": "Pengembangan Sistem Aplikasi Barbershop Berbasis Android untuk Meningkatkan Efisiensi dan Efektivitas Pelayanan di Barbershop",
        "source": "Jurnal Indonesia: Manajemen Informatika dan Komunikasi, vol. 5, no. 1, pp. 427-434, Jan. 2024, doi: 10.35870/jimik.v5i1.495.",
        "focus": "Aplikasi barbershop berbasis Android.",
        "result": "Aplikasi membantu booking layanan, memilih barberman, memilih waktu layanan, dan mempermudah admin mengecek data transaksi.",
        "relevance": "Mendukung konteks aplikasi Android untuk usaha barbershop.",
        "diff": "Penelitian ini tidak berfokus pada booking, tetapi pada input pendapatan, buku kas, operasional, dan pembagian hasil.",
    },
    {
        "num": 3,
        "authors": "Uminingsih, M. N. Ichsanudin, M. Yusuf, dan Suraya",
        "year": "2022",
        "title": "Pengujian Fungsional Perangkat Lunak Sistem Informasi Perpustakaan Dengan Metode Black Box Testing Bagi Pemula",
        "source": "STORAGE: Jurnal Ilmiah Teknik dan Ilmu Komputer, vol. 1, no. 2, pp. 1-8, Mei 2022.",
        "focus": "Pengujian fungsional perangkat lunak.",
        "result": "Black Box Testing menguji fungsi, antarmuka, struktur data, akses data, performa, dan inisialisasi tanpa melihat kode program.",
        "relevance": "Menjadi dasar rencana pengujian fungsi utama sistem.",
        "diff": "Objek terdahulu sistem perpustakaan, sedangkan penelitian ini sistem internal Garden Barbershop.",
    },
    {
        "num": 4,
        "authors": "F. Mahardika, A. Zulfan, dan A. T. Suseno",
        "year": "2023",
        "title": "Implementasi Metode Waterfall pada Sistem Informasi Kepegawaian Berbasis Web",
        "source": "Blend Sains Jurnal Teknik, vol. 2, no. 2, pp. 135-143, 2023, doi: 10.56211/blendsains.v2i2.300.",
        "focus": "Waterfall dan sistem informasi untuk data yang sebelumnya dikelola dengan Excel.",
        "result": "Sistem informasi membantu mengurangi pekerjaan administratif dan meningkatkan efisiensi pengelolaan data.",
        "relevance": "Mendukung kebutuhan transisi dari pencatatan spreadsheet langsung ke sistem terstruktur.",
        "diff": "Penelitian ini menggunakan Google Spreadsheet sebagai pusat data dan laporan, bukan sekadar mengganti spreadsheet.",
    },
    {
        "num": 5,
        "authors": "Sugiyatno",
        "year": "2023",
        "title": "Pengiriman Informasi Real Time Menggunakan Teknologi Database Firebase pada Aplikasi Mobile Android",
        "source": "FAHMA: Jurnal Informatika Komputer, Bisnis dan Manajemen, vol. 21, no. 2, pp. 46-55, Mei 2023.",
        "focus": "Teknologi database real time pada aplikasi mobile Android.",
        "result": "Database Firebase dapat digunakan untuk menyampaikan informasi secara real time pada aplikasi mobile.",
        "relevance": "Mendukung pembahasan teknologi penghubung data pada aplikasi mobile.",
        "diff": "Penelitian ini memakai Google Sheets API untuk sinkronisasi laporan ke spreadsheet.",
    },
    {
        "num": 6,
        "authors": "W. Kurniawan, I. Prihandi, dan N. Husufa",
        "year": "2019",
        "title": "Prototype Firebase Authentication Menggunakan Fitur Firebase pada Aplikasi Android",
        "source": "Jurnal Satya Informatika, vol. 4, no. 1, pp. 71-78, Mei 2019.",
        "focus": "Autentikasi pengguna pada aplikasi Android.",
        "result": "Firebase Authentication membantu pengembang membangun fitur login dengan dukungan infrastruktur Google.",
        "relevance": "Mendukung kebutuhan keamanan akses dan login pada aplikasi.",
        "diff": "Penelitian ini menempatkan login sebagai bagian dari sistem pengelolaan pendapatan.",
    },
    {
        "num": 7,
        "authors": "W. Novita, Y. Fitriadi, P. R. Nopiana, dan Gusnafitri",
        "year": "2023",
        "title": "Pelatihan Laporan Keuangan dengan Google Spreadsheet dalam Rangka Meningkatkan Pengetahuan UMKM",
        "source": "Jurnal Pengabdian Masyarakat Bidang Sosial dan Humaniora, vol. 2, no. 2, pp. 217-225, Jun. 2023, doi: 10.55123/abdisoshum.v2i2.2052.",
        "focus": "Google Spreadsheet untuk laporan keuangan UMKM.",
        "result": "Google Spreadsheet membantu laporan keuangan ditampilkan dan dikontrol secara online.",
        "relevance": "Mendukung penggunaan Google Spreadsheet sebagai media laporan utama.",
        "diff": "Penelitian ini menambahkan aplikasi Android sebagai antarmuka input dan validasi data.",
    },
    {
        "num": 8,
        "authors": "M. Sadali, Y. K. Putra, dan A. W. Anugrah",
        "year": "2023",
        "title": "Rancang Bangun Sistem Point Of Sale Berbasis Mobile untuk Meningkatkan Produktivitas Usaha",
        "source": "Infotek: Jurnal Informatika dan Teknologi, vol. 6, no. 2, pp. 371-380, Jul. 2023, doi: 10.29408/jit.v6i2.16811.",
        "focus": "Sistem transaksi atau POS berbasis mobile.",
        "result": "Sistem POS mobile membantu pelaku usaha mengelola transaksi dan kalkulasi pembayaran.",
        "relevance": "Mendukung fitur input pendapatan harian dan rekap transaksi.",
        "diff": "Penelitian ini tidak membangun kasir penuh, tetapi fokus pada pendapatan capster dan laporan internal.",
    },
    {
        "num": 9,
        "authors": "H. Bahtiar, H. Mahmudah, Y. K. Putra, dan Fathurahman",
        "year": "2022",
        "title": "Pengembangan Sistem Aplikasi Barbershop Berbasis Android Untuk Menumbuh Kembangkan Usaha Barbershop",
        "source": "Infotek: Jurnal Informatika dan Teknologi, vol. 5, no. 2, pp. 374-383, Jul. 2022, doi: 10.29408/jit.v5i2.6151.",
        "focus": "Aplikasi Android pada usaha barbershop.",
        "result": "Aplikasi membantu informasi dan pemesanan jasa pangkas rambut.",
        "relevance": "Mendukung objek barbershop berbasis aplikasi Android.",
        "diff": "Penelitian ini berfokus pada pengelolaan internal, bukan layanan pelanggan atau lokasi barbershop.",
    },
]


def set_doc_style(doc):
    section = doc.sections[0]
    section.top_margin = Cm(4)
    section.left_margin = Cm(4)
    section.bottom_margin = Cm(3)
    section.right_margin = Cm(3)
    for style_name in ["Normal", "Heading 1", "Heading 2", "Heading 3", "List Paragraph"]:
        style = doc.styles[style_name]
        style.font.name = "Times New Roman"
        style._element.rPr.rFonts.set(qn("w:eastAsia"), "Times New Roman")
        style.font.size = Pt(12)


def add_runs(paragraph, text, bold=False, size=12):
    matches = []
    lower = text.lower()
    for term in sorted(ITALIC_TERMS, key=len, reverse=True):
        start = 0
        needle = term.lower()
        while True:
            idx = lower.find(needle, start)
            if idx == -1:
                break
            end = idx + len(term)
            if not any(idx < b and end > a for a, b, _ in matches):
                matches.append((idx, end, text[idx:end]))
            start = end
    matches.sort()
    pos = 0
    for a, b, segment in matches:
        if a > pos:
            run = paragraph.add_run(text[pos:a])
            run.bold = bold
            run.font.size = Pt(size)
        run = paragraph.add_run(segment)
        run.bold = bold
        run.italic = True
        run.font.size = Pt(size)
        pos = b
    if pos < len(text):
        run = paragraph.add_run(text[pos:])
        run.bold = bold
        run.font.size = Pt(size)


def format_paragraph(p, align=WD_ALIGN_PARAGRAPH.JUSTIFY, first_line=True):
    p.alignment = align
    p.paragraph_format.line_spacing = 1.5
    p.paragraph_format.space_before = Pt(0)
    p.paragraph_format.space_after = Pt(0)
    if first_line:
        p.paragraph_format.first_line_indent = Cm(1.25)


def para(doc, text, align=WD_ALIGN_PARAGRAPH.JUSTIFY, first_line=True, bold=False):
    p = doc.add_paragraph()
    format_paragraph(p, align, first_line)
    add_runs(p, text, bold=bold)
    return p


def heading(doc, text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER if text.startswith("BAB ") or text == "DAFTAR PUSTAKA" else WD_ALIGN_PARAGRAPH.LEFT
    p.paragraph_format.line_spacing = 1.5
    p.paragraph_format.space_after = Pt(0)
    add_runs(p, text, bold=True)
    return p


def bullet(doc, text):
    p = doc.add_paragraph()
    p.style = doc.styles["List Paragraph"]
    p.paragraph_format.left_indent = Cm(1.25)
    p.paragraph_format.first_line_indent = Cm(-0.5)
    p.paragraph_format.line_spacing = 1.5
    p.paragraph_format.space_after = Pt(0)
    add_runs(p, text)


def caption_table(doc, text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.line_spacing = 1.5
    p.paragraph_format.space_after = Pt(0)
    add_runs(p, text, bold=True)


def caption_figure(doc, text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.line_spacing = 1.5
    p.paragraph_format.space_after = Pt(0)
    add_runs(p, text, bold=True)


def formula(doc, text):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    p.paragraph_format.line_spacing = 1.5
    p.paragraph_format.space_after = Pt(0)
    add_runs(p, text, bold=True)


def shade(cell, fill):
    tc_pr = cell._tc.get_or_add_tcPr()
    shd = OxmlElement("w:shd")
    shd.set(qn("w:fill"), fill)
    tc_pr.append(shd)


def repeat_header(row):
    tr_pr = row._tr.get_or_add_trPr()
    tbl_header = OxmlElement("w:tblHeader")
    tbl_header.set(qn("w:val"), "true")
    tr_pr.append(tbl_header)


def cell_text(cell, text, bold=False, align=WD_ALIGN_PARAGRAPH.LEFT, size=9):
    cell.text = ""
    p = cell.paragraphs[0]
    p.alignment = align
    p.paragraph_format.line_spacing = 1.0
    p.paragraph_format.space_after = Pt(0)
    add_runs(p, str(text), bold=bold, size=size)
    cell.vertical_alignment = WD_CELL_VERTICAL_ALIGNMENT.TOP


def add_table(doc, headers, rows, font_size=9):
    table = doc.add_table(rows=1, cols=len(headers))
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    table.style = "Table Grid"
    table.autofit = True
    repeat_header(table.rows[0])
    for i, h in enumerate(headers):
        cell_text(table.rows[0].cells[i], h, bold=True, align=WD_ALIGN_PARAGRAPH.CENTER, size=font_size)
        shade(table.rows[0].cells[i], "D9EAF7")
    for row in rows:
        cells = table.add_row().cells
        for i, value in enumerate(row):
            cell_text(cells[i], value, size=font_size)
    return table


def font(size=18, bold=False):
    candidates = [
        "C:/Windows/Fonts/timesbd.ttf" if bold else "C:/Windows/Fonts/times.ttf",
        "C:/Windows/Fonts/arialbd.ttf" if bold else "C:/Windows/Fonts/arial.ttf",
    ]
    for item in candidates:
        if item and Path(item).exists():
            return ImageFont.truetype(item, size=size)
    return ImageFont.load_default()


def arrow(draw, start, end, fill="#111827", width=3):
    import math

    draw.line([start, end], fill=fill, width=width)
    x1, y1 = start
    x2, y2 = end
    angle = math.atan2(y2 - y1, x2 - x1)
    size = 11
    points = [
        (x2, y2),
        (x2 - size * math.cos(angle - math.pi / 6), y2 - size * math.sin(angle - math.pi / 6)),
        (x2 - size * math.cos(angle + math.pi / 6), y2 - size * math.sin(angle + math.pi / 6)),
    ]
    draw.polygon(points, fill=fill)


def draw_box(draw, xy, text, fill="#F8FAFC", outline="#1F4E79", title=False):
    draw.rounded_rectangle(xy, radius=12, fill=fill, outline=outline, width=3)
    f = font(20, title)
    lines = []
    for part in text.split("\n"):
        lines.extend(wrap(part, 22) or [""])
    x1, y1, x2, y2 = xy
    y = y1 + ((y2 - y1) - len(lines) * 22) / 2
    for line in lines:
        bbox = draw.textbbox((0, 0), line, font=f)
        draw.text((x1 + (x2 - x1 - bbox[2] + bbox[0]) / 2, y), line, fill="#111827", font=f)
        y += 22


def flow_image(name, boxes, width=1200, height=900):
    path = IMG_DIR / name
    img = Image.new("RGB", (width, height), "white")
    d = ImageDraw.Draw(img)
    x = 390
    y = 45
    prev = None
    for text in boxes:
        xy = (x, y, x + 420, y + 70)
        draw_box(d, xy, text)
        if prev:
            arrow(d, (600, prev[3]), (600, y))
        prev = xy
        y += 112
    img.save(path)
    return path


def architecture_image():
    path = IMG_DIR / "gambar_3_1_arsitektur.png"
    img = Image.new("RGB", (1300, 470), "white")
    d = ImageDraw.Draw(img)
    boxes = [
        ((40, 165, 270, 285), "Admin/\nPengelola"),
        ((360, 145, 610, 305), "Aplikasi Android\nInput, validasi,\ndan pengolahan"),
        ((700, 145, 950, 305), "Google Sheets API\nPenghubung data"),
        ((1040, 145, 1280, 305), "Google Spreadsheet\nBackend sederhana\ndan laporan"),
    ]
    for xy, text in boxes:
        draw_box(d, xy, text, fill="#EFF6FF", title=True)
    arrow(d, (270, 225), (360, 225))
    arrow(d, (610, 225), (700, 225))
    arrow(d, (950, 225), (1040, 225))
    d.text((475, 340), "Alur data: input data -> validasi -> sinkronisasi -> laporan online", fill="#111827", font=font(22, True))
    img.save(path)
    return path


def usecase_image():
    path = IMG_DIR / "gambar_3_3_use_case.png"
    img = Image.new("RGB", (1200, 820), "white")
    d = ImageDraw.Draw(img)
    d.rectangle((300, 55, 1110, 760), outline="#1F4E79", width=4)
    d.text((555, 80), "Aplikasi Garden Barbershop", fill="#111827", font=font(24, True))
    x, y = 80, 330
    d.ellipse((x + 35, y, x + 75, y + 40), outline="#111827", width=3)
    d.line((x + 55, y + 40, x + 55, y + 115), fill="#111827", width=3)
    d.line((x + 15, y + 68, x + 95, y + 68), fill="#111827", width=3)
    d.line((x + 55, y + 115, x + 25, y + 165), fill="#111827", width=3)
    d.line((x + 55, y + 115, x + 85, y + 165), fill="#111827", width=3)
    d.text((x - 10, y + 178), "Admin/Pengelola", fill="#111827", font=font(21, True))
    cases = [
        ("Login", 390, 145),
        ("Kelola data capster", 390, 240),
        ("Kelola data layanan", 390, 335),
        ("Input pendapatan harian", 390, 430),
        ("Input buku kas umum", 390, 525),
        ("Input operasional", 390, 620),
        ("Hitung pembagian hasil", 745, 240),
        ("Lihat laporan", 745, 380),
        ("Sinkronisasi Google Spreadsheet", 720, 520),
    ]
    for text, cx, cy in cases:
        d.ellipse((cx, cy, cx + 285, cy + 66), outline="#2563EB", width=3, fill="#EFF6FF")
        f = font(19)
        bbox = d.textbbox((0, 0), text, font=f)
        d.text((cx + (285 - bbox[2] + bbox[0]) / 2, cy + 22), text, fill="#111827", font=f)
        d.line([(190, 420), (cx, cy + 33)], fill="#374151", width=2)
    img.save(path)
    return path


def sequence_image(name, actors, messages):
    path = IMG_DIR / name
    img = Image.new("RGB", (1300, 760), "white")
    d = ImageDraw.Draw(img)
    xs = [90 + i * (1120 // (len(actors) - 1)) for i in range(len(actors))]
    for x, actor in zip(xs, actors):
        draw_box(d, (x - 95, 45, x + 95, 105), actor, fill="#EFF6FF", title=True)
        d.line((x, 105, x, 710), fill="#9CA3AF", width=2)
    for a, b, y, text in messages:
        arrow(d, (xs[a], y), (xs[b], y), width=2)
        d.text((min(xs[a], xs[b]) + 15, y - 25), text, fill="#111827", font=font(18))
    img.save(path)
    return path


def sheet_structure_image():
    path = IMG_DIR / "gambar_3_14_struktur_sheet.png"
    img = Image.new("RGB", (1300, 760), "white")
    d = ImageDraw.Draw(img)
    boxes = [
        ((50, 70, 285, 180), "Sheet Capster"),
        ((385, 70, 620, 180), "Sheet Layanan"),
        ((720, 70, 1020, 180), "Sheet Pendapatan Harian"),
        ((50, 325, 320, 435), "Sheet Buku Kas Umum"),
        ((420, 325, 690, 435), "Sheet Operasional"),
        ((790, 325, 1080, 435), "Sheet Laporan Bulanan"),
        ((500, 585, 800, 695), "Sheet Rekap Customer"),
    ]
    for xy, text in boxes:
        draw_box(d, xy, text, fill="#F8FAFC", title=True)
    for s, e in [((835, 180), (555, 325)), ((555, 435), (935, 325)), ((185, 435), (650, 585)), ((935, 435), (650, 585))]:
        arrow(d, s, e, width=2)
    img.save(path)
    return path


def ui_mockup_image(name, title, subtitle, cards, accent="#2563EB"):
    path = IMG_DIR / name
    img = Image.new("RGB", (900, 1280), "white")
    d = ImageDraw.Draw(img)

    # Phone frame
    d.rounded_rectangle((220, 35, 680, 1235), radius=48, fill="#0F172A")
    d.rounded_rectangle((245, 80, 655, 1190), radius=34, fill="#F8FAFC")
    d.rounded_rectangle((390, 58, 510, 72), radius=7, fill="#334155")

    # App header
    d.rounded_rectangle((245, 80, 655, 250), radius=34, fill=accent)
    d.rectangle((245, 185, 655, 250), fill=accent)
    d.text((275, 118), title, fill="white", font=font(28, True))
    d.text((275, 158), subtitle, fill="#DBEAFE", font=font(18))

    y = 290
    for card in cards:
        kind = card.get("kind", "field")
        label = card.get("label", "")
        value = card.get("value", "")
        if kind == "stat":
            fill = card.get("fill", "#FFFFFF")
            d.rounded_rectangle((275, y, 625, y + 95), radius=18, fill=fill, outline="#CBD5E1", width=2)
            d.text((298, y + 18), label, fill="#475569", font=font(17))
            d.text((298, y + 47), value, fill="#0F172A", font=font(25, True))
            y += 118
        elif kind == "button":
            d.rounded_rectangle((275, y, 625, y + 62), radius=18, fill=accent)
            bbox = d.textbbox((0, 0), label, font=font(21, True))
            d.text((275 + (350 - bbox[2] + bbox[0]) / 2, y + 18), label, fill="white", font=font(21, True))
            y += 88
        else:
            d.text((280, y), label, fill="#334155", font=font(17, True))
            d.rounded_rectangle((275, y + 30, 625, y + 86), radius=14, fill="#FFFFFF", outline="#CBD5E1", width=2)
            d.text((295, y + 47), value, fill="#64748B", font=font(18))
            y += 108

    # Bottom navigation
    d.rounded_rectangle((275, 1090, 625, 1165), radius=22, fill="#FFFFFF", outline="#CBD5E1", width=2)
    nav_items = ["Home", "Input", "Kas", "Laporan"]
    for i, item in enumerate(nav_items):
        x = 310 + i * 78
        color = accent if i == 0 else "#94A3B8"
        d.ellipse((x, 1110, x + 18, 1128), fill=color)
        d.text((x - 13, 1136), item, fill=color, font=font(13, i == 0))

    img.save(path)
    return path


def interface_images():
    return [
        (
            ui_mockup_image(
                "gambar_3_15_ui_login.png",
                "Garden Barbershop",
                "Login Admin",
                [
                    {"label": "Username", "value": "admin.garden"},
                    {"label": "Password", "value": "********"},
                    {"kind": "button", "label": "Masuk"},
                    {"kind": "stat", "label": "Akses sistem", "value": "Admin/Pengelola", "fill": "#EFF6FF"},
                ],
                "#1D4ED8",
            ),
            "Gambar 3. 14 Rancangan Antarmuka Halaman Login",
        ),
        (
            ui_mockup_image(
                "gambar_3_16_ui_dashboard.png",
                "Dashboard",
                "Ringkasan periode berjalan",
                [
                    {"kind": "stat", "label": "Pendapatan bulan ini", "value": "Rp5.115.000", "fill": "#ECFDF5"},
                    {"kind": "stat", "label": "Operasional", "value": "Rp1.579.620", "fill": "#FFF7ED"},
                    {"kind": "stat", "label": "Capster aktif", "value": "3 Orang", "fill": "#EFF6FF"},
                    {"kind": "button", "label": "Sinkronkan Data"},
                ],
                "#0F766E",
            ),
            "Gambar 3. 15 Rancangan Antarmuka Halaman Dashboard",
        ),
        (
            ui_mockup_image(
                "gambar_3_17_ui_pendapatan.png",
                "Pendapatan Harian",
                "Input layanan per capster",
                [
                    {"label": "Tanggal", "value": "31 Mei 2026"},
                    {"label": "Capster", "value": "Muhamad Diva Syarri"},
                    {"label": "SN / RC / PC", "value": "2 / 4 / 1 layanan"},
                    {"kind": "stat", "label": "Total pendapatan", "value": "Rp360.000", "fill": "#EFF6FF"},
                    {"kind": "button", "label": "Simpan Pendapatan"},
                ],
                "#7C3AED",
            ),
            "Gambar 3. 16 Rancangan Antarmuka Input Pendapatan Harian",
        ),
        (
            ui_mockup_image(
                "gambar_3_18_ui_kas.png",
                "Buku Kas Umum",
                "Penerimaan dan pengeluaran",
                [
                    {"label": "Uraian", "value": "Pembelian perlengkapan"},
                    {"label": "Akun", "value": "Harga Pokok Penjualan"},
                    {"label": "Pengeluaran", "value": "Rp125.000"},
                    {"kind": "stat", "label": "Saldo berjalan", "value": "Rp2.840.000", "fill": "#F8FAFC"},
                    {"kind": "button", "label": "Simpan Kas"},
                ],
                "#B45309",
            ),
            "Gambar 3. 17 Rancangan Antarmuka Input Buku Kas Umum",
        ),
        (
            ui_mockup_image(
                "gambar_3_19_ui_operasional.png",
                "Operasional",
                "Biaya bulanan",
                [
                    {"label": "Bulan", "value": "Mei 2026"},
                    {"label": "Nama biaya", "value": "Listrik, Wifi, Air"},
                    {"label": "Nominal", "value": "Rp1.579.620"},
                    {"kind": "stat", "label": "Beban per capster", "value": "Rp526.540", "fill": "#FFF7ED"},
                    {"kind": "button", "label": "Simpan Operasional"},
                ],
                "#DC2626",
            ),
            "Gambar 3. 18 Rancangan Antarmuka Input Operasional",
        ),
        (
            ui_mockup_image(
                "gambar_3_20_ui_laporan.png",
                "Laporan Bulanan",
                "Pembagian hasil capster",
                [
                    {"kind": "stat", "label": "Pendapatan kotor", "value": "Rp1.809.000", "fill": "#ECFDF5"},
                    {"kind": "stat", "label": "Pendapatan bersih", "value": "Rp1.282.460", "fill": "#EFF6FF"},
                    {"kind": "stat", "label": "Bagian capster", "value": "Rp641.230", "fill": "#F5F3FF"},
                    {"kind": "button", "label": "Kirim ke Spreadsheet"},
                ],
                "#4338CA",
            ),
            "Gambar 3. 19 Rancangan Antarmuka Laporan Pembagian Hasil",
        ),
    ]



def add_picture(doc, path, width=5.8):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    run = p.add_run()
    run.add_picture(str(path), width=Inches(width))


def title_page(doc):
    title = "RANCANG BANGUN APLIKASI ANDROID PENGELOLAAN PENDAPATAN DAN PEMBAGIAN HASIL CAPSTER PADA GARDEN BARBERSHOP BERBASIS INTEGRASI GOOGLE SPREADSHEET"
    for text, bold in [
        (title, True),
        ("", False),
        ("DRAFT SKRIPSI", True),
        ("", False),
        ("Disusun untuk memenuhi salah satu syarat penyusunan skripsi pada Program Studi Sistem Informasi", False),
        ("", False),
        ("Disusun oleh:", False),
        ("Nama Mahasiswa", True),
        ("NIM", True),
        ("", False),
        ("PROGRAM STUDI SISTEM INFORMASI", True),
        ("FAKULTAS SAINS DAN TEKNOLOGI", True),
        ("UNIVERSITAS PERADABAN", True),
        ("2026", True),
    ]:
        p = doc.add_paragraph()
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        p.paragraph_format.line_spacing = 1.5
        p.paragraph_format.space_after = Pt(0)
        add_runs(p, text, bold=bold)
    doc.add_page_break()


def chapter_1(doc):
    heading(doc, "BAB I PENDAHULUAN")
    heading(doc, "1.1 Latar Belakang")
    para(doc, "Perkembangan teknologi informasi mendorong berbagai jenis usaha untuk melakukan digitalisasi proses pencatatan transaksi, pengolahan data, dan penyusunan laporan. Digitalisasi dibutuhkan karena proses bisnis yang masih dilakukan secara manual atau semi manual sering menimbulkan keterlambatan informasi, kesalahan pencatatan, dan kesulitan dalam melakukan rekapitulasi data. Sistem informasi dapat membantu organisasi mengolah data menjadi informasi yang lebih cepat, akurat, dan mendukung pengambilan keputusan [4].")
    para(doc, "Usaha barbershop sebagai usaha jasa memiliki kebutuhan pencatatan yang tidak hanya berkaitan dengan transaksi pelanggan, tetapi juga berhubungan dengan rekap pendapatan capster, laporan kas, biaya operasional, dan pembagian hasil. Setiap layanan yang diberikan oleh capster perlu dicatat berdasarkan tanggal, jenis layanan, jumlah customer, dan nilai pendapatan. Data tersebut kemudian digunakan untuk mengetahui pendapatan harian, pendapatan bulanan, dan dasar perhitungan pembagian hasil antara capster dan pihak pondok.")
    para(doc, "Garden Barbershop telah menggunakan Google Spreadsheet untuk membantu pencatatan dan pelaporan keuangan. Berdasarkan contoh laporan Garden Barbershop periode Mei 2026, pencatatan yang berjalan mencakup buku kas umum, laporan laba/rugi, perhitungan gaji atau pembagian hasil capster, pendapatan harian capster, rekapitulasi customer, daftar pembayaran transfer, laporan penjualan produk, ketersediaan produk, buku kas umum produk, serta laporan aktivitas dan tugas harian karyawan. Penggunaan Google Spreadsheet telah membantu pengelola menyusun laporan secara online, sebagaimana pemanfaatan Google Spreadsheet dapat membantu laporan keuangan ditampilkan dan dipantau secara daring [7].")
    para(doc, "Walaupun Google Spreadsheet telah membantu proses pelaporan, input data yang dilakukan langsung pada lembar kerja masih memiliki beberapa kelemahan. Pengelola harus memilih sheet yang tepat, mengisi kolom sesuai struktur laporan, menjaga agar rumus tidak berubah, dan memastikan data tidak dimasukkan pada kolom yang salah. Kondisi tersebut kurang user friendly, terutama ketika digunakan melalui perangkat mobile. Kesalahan pengisian data, salah kolom, perubahan rumus, dan ketidakkonsistenan format dapat memengaruhi keakuratan laporan pendapatan, buku kas umum, dan pembagian hasil capster.")
    para(doc, "Berdasarkan permasalahan tersebut, dibutuhkan aplikasi Android sebagai antarmuka input data yang lebih terstruktur dan mudah digunakan. Aplikasi Android dapat digunakan untuk menyediakan form input pendapatan harian, buku kas umum, biaya operasional, data capster, data layanan, dan laporan pembagian hasil. Data yang dimasukkan melalui aplikasi dapat divalidasi terlebih dahulu sebelum dikirimkan ke Google Spreadsheet. Dengan demikian, pengelola tidak perlu selalu menginput data langsung pada sel spreadsheet, tetapi tetap dapat mempertahankan format laporan yang sudah digunakan.")
    para(doc, "Google Spreadsheet tetap dipertahankan sebagai pusat data dan laporan utama karena sudah familiar bagi pengelola Garden Barbershop. Google Sheets API digunakan sebagai penghubung antara aplikasi Android dan Google Spreadsheet. Konsep sistem yang diusulkan adalah Admin/Pengelola menuju Aplikasi Android, kemudian data dikirim melalui Google Sheets API menuju Google Spreadsheet. Dalam konsep tersebut, aplikasi Android berfungsi sebagai frontend input dan pengolahan, sedangkan Google Spreadsheet berfungsi sebagai backend sederhana sekaligus media laporan utama.")
    para(doc, "Penelitian terdahulu menunjukkan bahwa aplikasi barbershop berbasis Android dapat meningkatkan efisiensi layanan dan membantu pengelolaan data pada barbershop [2], [9]. Sistem Point of Sale berbasis mobile juga dapat membantu pelaku usaha mengelola transaksi dan kalkulasi pembayaran [8]. Namun, penelitian tersebut belum secara khusus membahas pemanfaatan aplikasi Android sebagai antarmuka input yang terintegrasi dengan Google Spreadsheet untuk pengelolaan pendapatan harian capster, buku kas umum, biaya operasional, dan pembagian hasil capster pada Garden Barbershop.")
    para(doc, "Kebaruan penelitian ini terletak pada rancang bangun aplikasi Android yang diintegrasikan dengan Google Spreadsheet untuk kebutuhan pengelolaan pendapatan dan pembagian hasil capster pada Garden Barbershop. Sistem yang dibangun diharapkan dapat membantu pencatatan pendapatan, pengelolaan operasional, perhitungan biaya operasional per capster, perhitungan pendapatan bersih, serta pembagian hasil 50% untuk capster dan 50% untuk pihak pondok secara lebih efektif.")

    heading(doc, "1.2 Rumusan Masalah")
    para(doc, "Berdasarkan latar belakang tersebut, rumusan masalah dalam penelitian ini adalah sebagai berikut:")
    for item in [
        "Bagaimana merancang aplikasi Android sebagai antarmuka input data pengelolaan pendapatan Garden Barbershop?",
        "Bagaimana mengintegrasikan aplikasi Android dengan Google Spreadsheet menggunakan Google Sheets API?",
        "Bagaimana menerapkan pencatatan pendapatan harian capster dan buku kas umum pada aplikasi?",
        "Bagaimana menerapkan perhitungan otomatis biaya operasional per capster, pendapatan bersih, bagian capster, dan bagian pondok?",
        "Bagaimana menguji fungsi sistem menggunakan metode Black Box Testing?",
    ]:
        bullet(doc, item)

    heading(doc, "1.3 Batasan Masalah")
    para(doc, "Batasan masalah pada penelitian ini adalah sebagai berikut:")
    for item in [
        "Sistem digunakan untuk kebutuhan internal Garden Barbershop.",
        "Aplikasi berbasis Android digunakan oleh admin atau pengelola.",
        "Google Spreadsheet digunakan sebagai backend sederhana dan media laporan utama.",
        "Integrasi dilakukan menggunakan Google Sheets API.",
        "Data utama yang dikelola meliputi data capster, data layanan, transaksi harian, buku kas umum, biaya operasional, dan laporan pembagian hasil capster.",
        "Data produk, stok produk, buku kas produk, serta aktivitas harian tidak menjadi fokus utama dan dapat dijadikan fitur pengembangan berikutnya.",
        "Sistem tidak membahas booking pelanggan, antrean pelanggan, pembayaran online, dan sistem kasir penuh.",
        "Pengujian menggunakan Black Box Testing pada fungsi utama sistem.",
    ]:
        bullet(doc, item)

    heading(doc, "1.4 Tujuan Penelitian")
    para(doc, "Tujuan penelitian ini adalah sebagai berikut:")
    for item in [
        "Merancang aplikasi Android sebagai antarmuka input data pengelolaan pendapatan Garden Barbershop.",
        "Mengintegrasikan aplikasi Android dengan Google Spreadsheet menggunakan Google Sheets API.",
        "Menerapkan pencatatan pendapatan harian capster dan buku kas umum.",
        "Menerapkan perhitungan otomatis biaya operasional per capster, pendapatan bersih, bagian capster, dan bagian pondok.",
        "Menyediakan laporan pembagian hasil capster pada Google Spreadsheet.",
        "Menguji fungsi utama sistem menggunakan Black Box Testing.",
    ]:
        bullet(doc, item)

    heading(doc, "1.5 Manfaat Penelitian")
    heading(doc, "1.5.1 Manfaat bagi Garden Barbershop")
    para(doc, "Penelitian ini diharapkan dapat mempermudah pengelola Garden Barbershop dalam melakukan input transaksi dan operasional, mengurangi risiko kesalahan pencatatan langsung pada spreadsheet, membantu perhitungan gaji atau bagian hasil capster, serta mempertahankan format laporan Google Spreadsheet yang sudah digunakan.")
    heading(doc, "1.5.2 Manfaat bagi Penulis")
    para(doc, "Penelitian ini bermanfaat bagi penulis untuk menerapkan ilmu analisis sistem, perancangan sistem, integrasi API, dan pengujian perangkat lunak dalam penyelesaian permasalahan nyata pada objek penelitian.")
    heading(doc, "1.5.3 Manfaat bagi Akademik")
    para(doc, "Penelitian ini diharapkan dapat menjadi referensi pengembangan sistem informasi berbasis Android dengan Google Spreadsheet sebagai backend sederhana, khususnya pada pengelolaan pendapatan usaha jasa dan pembagian hasil.")

    heading(doc, "1.6 Sistematika Penulisan")
    para(doc, "Sistematika penulisan skripsi ini disusun sebagai berikut:")
    for item in [
        "BAB I PENDAHULUAN, berisi latar belakang, rumusan masalah, batasan masalah, tujuan penelitian, manfaat penelitian, dan sistematika penulisan.",
        "BAB II TINJAUAN PUSTAKA, berisi penelitian terdahulu dan teori pendukung mengenai sistem informasi, aplikasi Android, pengelolaan pendapatan, buku kas umum, pembagian hasil capster, Google Spreadsheet, Google Sheets API, backend sederhana berbasis spreadsheet, Unified Modeling Language, Waterfall, dan Black Box Testing.",
        "BAB III METODE PENELITIAN, berisi objek penelitian, metode pengumpulan data, metode pengembangan sistem, analisis sistem berjalan, analisis sistem usulan, analisis kebutuhan, perancangan sistem, struktur Google Spreadsheet, perancangan antarmuka, perancangan perhitungan, dan rencana pengujian.",
        "BAB IV HASIL DAN PEMBAHASAN, berisi hasil implementasi sistem, implementasi antarmuka, integrasi Google Spreadsheet, pengujian, dan pembahasan.",
        "BAB V PENUTUP, berisi kesimpulan dan saran.",
    ]:
        bullet(doc, item)


def chapter_2(doc):
    doc.add_page_break()
    heading(doc, "BAB II TINJAUAN PUSTAKA")
    heading(doc, "2.1 Penelitian Terdahulu")
    para(doc, "Penelitian terdahulu digunakan untuk mengetahui posisi penelitian, dasar teori, dan perbedaan penelitian yang dilakukan. Referensi yang digunakan berasal dari jurnal yang tersedia pada folder referensi penelitian. Ringkasan penelitian terdahulu disajikan pada Tabel 2. 1.")
    caption_table(doc, "Tabel 2. 1 Penelitian Terdahulu")
    rows = [[r["num"], f'[{r["num"]}] {r["authors"]} ({r["year"]})', r["title"], r["focus"], r["result"], r["relevance"], r["diff"]] for r in refs]
    add_table(doc, ["No", "Penulis/Tahun", "Judul", "Fokus Penelitian", "Hasil Penelitian", "Relevansi", "Perbedaan dengan Penelitian Ini"], rows, font_size=8)
    para(doc, "Berdasarkan penelitian terdahulu, aplikasi Android pada objek barbershop telah banyak digunakan untuk membantu pemesanan layanan dan penyampaian informasi kepada pelanggan [2], [9]. Sistem transaksi berbasis mobile juga dapat membantu pelaku usaha mengurangi pekerjaan manual dalam pencatatan dan kalkulasi [8]. Google Spreadsheet terbukti dapat membantu penyusunan dan pemantauan laporan keuangan secara online [7]. Sementara itu, metode Waterfall dan Black Box Testing menjadi dasar dalam pengembangan serta pengujian sistem secara terstruktur [1], [3], [4].")
    para(doc, "Perbedaan utama penelitian ini adalah integrasi aplikasi Android dengan Google Spreadsheet sebagai backend sederhana untuk pengelolaan internal Garden Barbershop. Penelitian ini tidak menitikberatkan pada booking pelanggan atau antrean, tetapi pada input pendapatan harian capster, buku kas umum, biaya operasional, perhitungan pembagian hasil, dan sinkronisasi laporan melalui Google Sheets API.")

    heading(doc, "2.2 Sistem Informasi")
    para(doc, "Sistem informasi merupakan kumpulan komponen yang saling berhubungan untuk mengumpulkan data, mengolah data, menyimpan data, dan menghasilkan informasi yang bermanfaat bagi proses bisnis. Sistem informasi berperan penting dalam membantu organisasi menghasilkan informasi yang lebih akurat, cepat, dan dapat digunakan sebagai dasar pengambilan keputusan [4]. Pada penelitian ini, sistem informasi digunakan untuk mengelola data pendapatan, buku kas umum, biaya operasional, serta laporan pembagian hasil capster.")
    heading(doc, "2.3 Aplikasi Android")
    para(doc, "Aplikasi Android merupakan perangkat lunak yang berjalan pada perangkat mobile berbasis sistem operasi Android. Aplikasi Android dapat digunakan sebagai media input data dan akses sistem karena perangkat mobile mudah dibawa dan digunakan dalam aktivitas operasional harian. Penelitian aplikasi barbershop berbasis Android menunjukkan bahwa aplikasi dapat membantu pengelolaan layanan dan pencatatan data pada barbershop [2]. Pada penelitian ini, aplikasi Android difungsikan sebagai antarmuka input yang lebih user friendly dibandingkan input langsung pada Google Spreadsheet.")
    heading(doc, "2.4 Pengelolaan Pendapatan")
    para(doc, "Pengelolaan pendapatan pada usaha jasa merupakan proses pencatatan penerimaan dari layanan yang diberikan kepada pelanggan. Pada Garden Barbershop, pendapatan dicatat berdasarkan capster, jenis layanan, jumlah customer, dan total pendapatan harian. Data pendapatan harian tersebut menjadi dasar untuk menghitung pendapatan kotor bulanan setiap capster. Sistem transaksi berbasis mobile dapat membantu proses pengelolaan transaksi dan kalkulasi usaha secara lebih praktis [8].")
    heading(doc, "2.5 Buku Kas Umum")
    para(doc, "Buku kas umum merupakan catatan yang digunakan untuk merekam penerimaan, pengeluaran, saldo, akun, dan keterangan transaksi. Pada Garden Barbershop, buku kas umum digunakan untuk mencatat pendapatan usaha, pengeluaran, biaya operasional, dan saldo kas. Pencatatan buku kas umum yang terstruktur membantu pengelola mengetahui kondisi kas dan menelusuri transaksi yang terjadi selama periode tertentu.")
    heading(doc, "2.6 Pembagian Hasil Capster")
    para(doc, "Pembagian hasil capster merupakan proses perhitungan bagian pendapatan yang diterima capster dan bagian yang diterima pihak pondok. Pada Garden Barbershop, perhitungan dimulai dari pendapatan kotor capster dalam satu bulan. Total biaya operasional bulanan kemudian dibagi rata kepada seluruh capster aktif. Beban operasional per capster tersebut dikurangkan dari pendapatan kotor capster untuk menghasilkan pendapatan bersih. Pendapatan bersih kemudian dibagi dengan persentase 50% untuk capster dan 50% untuk pihak pondok.")
    formula(doc, "Beban Operasional Per Capster = Total Operasional Bulanan / Jumlah Capster Aktif")
    formula(doc, "Pendapatan Bersih Capster = Pendapatan Kotor Capster - Beban Operasional Per Capster")
    formula(doc, "Bagian Capster = Pendapatan Bersih Capster x 50%")
    formula(doc, "Bagian Pondok = Pendapatan Bersih Capster x 50%")
    heading(doc, "2.7 Google Spreadsheet")
    para(doc, "Google Spreadsheet merupakan aplikasi lembar kerja berbasis online yang dapat digunakan untuk menyimpan, menampilkan, dan memantau data. Google Spreadsheet banyak digunakan karena pengguna dapat mengakses laporan melalui perangkat yang terhubung internet. Penggunaan Google Spreadsheet pada laporan keuangan dapat membantu pelaku usaha menyusun dan memantau laporan secara online [7]. Pada penelitian ini, Google Spreadsheet tetap digunakan sebagai media laporan utama karena format tersebut sudah familiar bagi pengelola Garden Barbershop.")
    heading(doc, "2.8 Google Sheets API")
    para(doc, "Google Sheets API merupakan antarmuka pemrograman aplikasi yang memungkinkan aplikasi lain membaca, menulis, dan memperbarui data pada Google Spreadsheet. Dalam penelitian ini, Google Sheets API digunakan sebagai jembatan antara aplikasi Android dan Google Spreadsheet. Aplikasi Android mengirim data hasil input dan perhitungan ke Google Sheets API, kemudian data tersebut disimpan pada sheet yang telah ditentukan.")
    heading(doc, "2.9 Backend Sederhana Berbasis Spreadsheet")
    para(doc, "Pada penelitian ini, Google Spreadsheet diposisikan sebagai backend sederhana, bukan database relasional penuh. Kelebihan pendekatan ini adalah mudah digunakan, familiar bagi pengelola, dapat diakses secara online, mudah dipantau, dan tidak memerlukan server mandiri. Pendekatan ini sesuai dengan kondisi Garden Barbershop yang sebelumnya telah menggunakan Google Spreadsheet sebagai media laporan.")
    para(doc, "Meskipun demikian, backend berbasis spreadsheet memiliki keterbatasan. Sistem bergantung pada koneksi internet, struktur kolom harus konsisten, kurang cocok untuk data berukuran sangat besar, dan keamanan kredensial API perlu diperhatikan. Oleh karena itu, aplikasi harus menyediakan validasi input dan struktur sheet yang jelas agar proses sinkronisasi tidak merusak format laporan.")
    heading(doc, "2.10 Unified Modeling Language")
    para(doc, "Unified Modeling Language merupakan bahasa pemodelan yang digunakan untuk menggambarkan rancangan sistem perangkat lunak. Pemodelan dapat membantu peneliti menjelaskan aktor, proses, interaksi, dan struktur data sistem. Pada penelitian ini, Unified Modeling Language digunakan dalam bentuk Use Case Diagram, Activity Diagram, Sequence Diagram, dan Class Diagram atau struktur data. Use Case Diagram menggambarkan hubungan aktor dengan fungsi sistem, Activity Diagram menggambarkan alur aktivitas, Sequence Diagram menggambarkan urutan interaksi antar komponen, dan Class Diagram atau struktur data menggambarkan susunan data yang digunakan.")
    heading(doc, "2.11 Metode Waterfall")
    para(doc, "Metode Waterfall merupakan metode pengembangan perangkat lunak yang dilakukan secara sistematis dan berurutan. Tahapan Waterfall meliputi analisis kebutuhan, desain sistem, implementasi, pengujian, dan pemeliharaan. Metode ini dipilih karena kebutuhan sistem Garden Barbershop dapat diidentifikasi sejak awal berdasarkan observasi, wawancara, dan dokumentasi spreadsheet. Penelitian terdahulu menunjukkan bahwa Waterfall dapat digunakan dalam pengembangan sistem informasi mobile secara terstruktur [1] dan sistem informasi yang sebelumnya masih bergantung pada pencatatan Excel [4].")
    heading(doc, "2.12 Black Box Testing")
    para(doc, "Black Box Testing merupakan pengujian fungsional yang dilakukan berdasarkan input dan output tanpa melihat kode program. Pengujian ini berfokus pada apakah fungsi sistem berjalan sesuai kebutuhan pengguna [3]. Pada penelitian ini, Black Box Testing diterapkan pada fungsi login, kelola capster, kelola layanan, input pendapatan harian, input buku kas umum, input operasional, perhitungan pembagian hasil, tampilan laporan, dan sinkronisasi Google Spreadsheet.")


def chapter_3(doc):
    doc.add_page_break()
    heading(doc, "BAB III METODE PENELITIAN")
    heading(doc, "3.1 Objek Penelitian")
    para(doc, "Objek penelitian ini adalah Garden Barbershop, yaitu usaha jasa potong rambut yang memiliki proses pencatatan pendapatan, buku kas umum, biaya operasional, dan pembagian hasil capster. Fokus penelitian diarahkan pada pengelolaan pendapatan harian capster, pencatatan buku kas umum, pencatatan biaya operasional bulanan, serta perhitungan pembagian hasil capster dengan integrasi laporan ke Google Spreadsheet.")

    heading(doc, "3.2 Metode Pengumpulan Data")
    heading(doc, "3.2.1 Observasi")
    para(doc, "Observasi dilakukan dengan mengamati proses pencatatan pendapatan harian, pencatatan buku kas umum, pengelolaan biaya operasional, dan penyusunan laporan pembagian hasil pada Garden Barbershop.")
    heading(doc, "3.2.2 Wawancara")
    para(doc, "Wawancara dilakukan kepada pengelola Garden Barbershop untuk memperoleh informasi mengenai alur pencatatan transaksi, data layanan, data capster, format buku kas umum, jenis biaya operasional, serta mekanisme pembagian hasil capster.")
    heading(doc, "3.2.3 Studi Pustaka")
    para(doc, "Studi pustaka dilakukan dengan mempelajari jurnal yang berkaitan dengan aplikasi Android, sistem transaksi mobile, Google Spreadsheet, teknologi penghubung data, metode Waterfall, dan Black Box Testing.")
    heading(doc, "3.2.4 Dokumentasi")
    para(doc, "Dokumentasi dilakukan dengan menggunakan contoh laporan Google Spreadsheet Garden Barbershop periode Mei 2026 dalam bentuk PDF sebagai bahan analisis sistem berjalan. Dokumen tersebut terdiri atas buku kas umum, laporan laba/rugi, perhitungan gaji atau pembagian hasil capster, pendapatan harian capster, rekap customer, pembayaran transfer, laporan penjualan produk, ketersediaan produk, buku kas umum produk, laporan aktivitas harian, serta daftar akun yang digunakan pada laporan.")

    heading(doc, "3.3 Metode Pengembangan Sistem")
    para(doc, "Metode pengembangan sistem yang digunakan adalah Waterfall. Penerapan metode Waterfall pada penelitian ini dijelaskan sebagai berikut:")
    for item in [
        "Analisis kebutuhan, dilakukan dengan mengidentifikasi kebutuhan sistem berdasarkan observasi, wawancara, studi pustaka, dan dokumentasi laporan Garden Barbershop.",
        "Perancangan sistem, dilakukan dengan menyusun arsitektur sistem, Use Case Diagram, Activity Diagram, Sequence Diagram, struktur sheet Google Spreadsheet, rancangan antarmuka, dan rancangan pengujian.",
        "Implementasi, dilakukan dengan membangun aplikasi Android, form input, validasi data, perhitungan pembagian hasil, dan integrasi Google Sheets API.",
        "Pengujian, dilakukan menggunakan Black Box Testing untuk memastikan fungsi sistem berjalan sesuai hasil yang diharapkan.",
        "Pemeliharaan, dilakukan dengan memperbaiki kesalahan dan menyesuaikan sistem apabila terdapat perubahan struktur laporan Garden Barbershop.",
    ]:
        bullet(doc, item)
    heading(doc, "3.4 Analisis Sistem Berjalan")
    para(doc, "Berdasarkan contoh spreadsheet Garden Barbershop periode Mei 2026, sistem berjalan masih berpusat pada input langsung ke Google Spreadsheet. Admin mencatat pendapatan harian per capster, mencatat transaksi pada buku kas umum, mencatat biaya operasional seperti listrik, wifi, kebersihan, air, dan biaya lain, menghitung total pendapatan usaha, menghitung biaya operasional bulanan, serta menyusun laporan pembagian hasil capster.")
    para(doc, "Alur sistem berjalan dimulai dari admin mencatat layanan harian yang dikerjakan oleh capster. Pada periode Mei 2026, capster aktif yang tercatat adalah Muhamad Diva Syarri, Umar Fauzi, dan Abdul Mujib. Data pendapatan kemudian direkap untuk mengetahui pendapatan kotor bulanan setiap capster. Pada periode yang sama, admin mencatat transaksi kas dan biaya operasional. Total biaya operasional bulanan dibagi rata kepada capster aktif. Setelah itu, pendapatan kotor capster dikurangi biaya operasional per capster untuk memperoleh pendapatan bersih. Pendapatan bersih tersebut dibagi 50% untuk capster dan 50% untuk pihak pondok.")
    para(doc, "Contoh laporan periode Mei 2026 menunjukkan total pendapatan usaha pada laporan laba/rugi sebesar Rp5.115.000, sedangkan total pada rekap pendapatan harian tercatat Rp5.114.000. Selisih tersebut menunjukkan perlunya validasi input dan rekap data agar nilai laporan lebih konsisten. Total biaya operasional tercatat sebesar Rp1.579.620. Jumlah capster aktif adalah 3 orang, sehingga beban operasional per capster adalah Rp526.540. Apabila capster Muhamad Diva Syarri memiliki pendapatan Rp1.809.000, pendapatan bersih dihitung sebesar Rp1.809.000 dikurangi Rp526.540, sehingga diperoleh Rp1.282.460. Pendapatan bersih tersebut dibagi 50%, sehingga bagian capster sebesar Rp641.230 dan bagian pondok sebesar Rp641.230.")
    formula(doc, "Beban Operasional Per Capster = Rp1.579.620 / 3 = Rp526.540")
    formula(doc, "Pendapatan Bersih = Rp1.809.000 - Rp526.540 = Rp1.282.460")
    formula(doc, "Bagian Capster = Rp1.282.460 x 50% = Rp641.230")
    formula(doc, "Bagian Pondok = Rp1.282.460 x 50% = Rp641.230")
    para(doc, "Selain laporan utama tersebut, spreadsheet juga memuat rekap customer, daftar pembayaran transfer melalui bank atau dompet digital, laporan produk, stok produk, buku kas produk, dan aktivitas harian karyawan. Daftar akun yang tampak pada laporan meliputi Pendapatan Usaha, Pendapatan Lainnya, Harga Pokok Penjualan, Gaji Karyawan, Listrik, Sewa Toko, Wifi, Kebersihan, Air, dan Cukur Gratis Member. Bagian tersebut menjadi data pendukung untuk memahami proses bisnis Garden Barbershop, tetapi tidak seluruhnya menjadi fokus utama penelitian. Kendala utama sistem berjalan adalah input masih dilakukan langsung pada spreadsheet sehingga kurang praktis, rawan salah kolom, rawan salah input, berpotensi mengubah rumus, dan belum memiliki antarmuka input khusus.")

    heading(doc, "3.5 Analisis Sistem Usulan")
    para(doc, "Sistem usulan berupa aplikasi Android yang digunakan sebagai antarmuka input data. Admin menginput data melalui aplikasi, kemudian aplikasi melakukan validasi input, mengolah data yang diperlukan, dan mengirim data ke Google Spreadsheet melalui Google Sheets API. Google Spreadsheet tetap digunakan sebagai pusat data dan laporan utama agar pengelola tetap dapat memantau laporan dalam format yang sudah familiar.")
    para(doc, "Arsitektur sistem usulan adalah Admin/Pengelola menuju Aplikasi Android, kemudian Aplikasi Android berkomunikasi dengan Google Sheets API, dan data disimpan pada Google Spreadsheet. Admin/Pengelola bertugas menginput data melalui aplikasi Android. Aplikasi Android menyediakan form input pendapatan harian, buku kas umum, operasional, dan laporan. Google Sheets API berfungsi sebagai penghubung aplikasi dengan spreadsheet. Google Spreadsheet menyimpan data pada sheet sesuai struktur laporan dan laporan dapat dipantau secara online oleh pengelola.")
    img = architecture_image()
    add_picture(doc, img, width=6.2)
    caption_figure(doc, "Gambar 3. 1 Arsitektur Sistem Usulan")

    heading(doc, "3.6 Analisis Kebutuhan Sistem")
    heading(doc, "3.6.1 Kebutuhan Fungsional")
    caption_table(doc, "Tabel 3. 1 Kebutuhan Fungsional")
    add_table(doc, ["Kode", "Kebutuhan Fungsional", "Deskripsi", "Pengguna"], [
        ["F01", "Login admin", "Sistem menyediakan autentikasi admin sebelum mengakses aplikasi.", "Admin"],
        ["F02", "Kelola data capster", "Admin dapat menambah, mengubah, menonaktifkan, dan melihat data capster.", "Admin"],
        ["F03", "Kelola data layanan", "Admin dapat mengelola kode layanan, nama layanan, kategori, dan harga.", "Admin"],
        ["F04", "Input pendapatan harian", "Admin dapat mencatat pendapatan harian per capster berdasarkan layanan.", "Admin"],
        ["F05", "Input buku kas umum", "Admin dapat mencatat penerimaan, pengeluaran, akun, saldo, dan keterangan transaksi.", "Admin"],
        ["F06", "Input biaya operasional", "Admin dapat mencatat biaya operasional bulanan.", "Admin"],
        ["F07", "Hitung biaya operasional per capster", "Sistem menghitung total operasional dibagi jumlah capster aktif.", "Admin"],
        ["F08", "Hitung pendapatan bersih", "Sistem menghitung pendapatan kotor dikurangi operasional per capster.", "Admin"],
        ["F09", "Hitung bagian capster dan pondok", "Sistem menghitung pembagian hasil 50% untuk capster dan 50% untuk pondok.", "Admin"],
        ["F10", "Lihat laporan bulanan", "Sistem menampilkan laporan pembagian hasil berdasarkan periode.", "Admin"],
        ["F11", "Sinkronisasi data ke Google Spreadsheet", "Sistem mengirim data dan laporan ke Google Spreadsheet melalui Google Sheets API.", "Admin"],
    ])
    heading(doc, "3.6.2 Kebutuhan Nonfungsional")
    caption_table(doc, "Tabel 3. 2 Kebutuhan Nonfungsional")
    add_table(doc, ["Kode", "Kebutuhan Nonfungsional", "Deskripsi"], [
        ["NF01", "Kemudahan penggunaan", "Antarmuka harus mudah dipahami dan lebih praktis daripada input langsung pada spreadsheet."],
        ["NF02", "Keamanan akses", "Sistem hanya dapat diakses oleh pengguna yang memiliki akun."],
        ["NF03", "Koneksi internet", "Sinkronisasi ke Google Spreadsheet memerlukan koneksi internet."],
        ["NF04", "Konsistensi struktur spreadsheet", "Kolom pada Google Spreadsheet harus konsisten agar data dapat tersimpan pada lokasi yang benar."],
        ["NF05", "Ketersediaan data online", "Data yang telah disinkronkan dapat dipantau secara online melalui Google Spreadsheet."],
        ["NF06", "Kompatibilitas perangkat Android", "Aplikasi dapat digunakan pada perangkat Android yang sesuai dengan spesifikasi minimum."],
    ])

    heading(doc, "3.7 Perancangan Sistem")
    heading(doc, "3.7.1 Use Case Diagram")
    para(doc, "Aktor utama pada sistem adalah Admin/Pengelola. Use case yang tersedia meliputi login, mengelola data capster, mengelola data layanan, menginput pendapatan harian, menginput buku kas umum, menginput operasional, menghitung pembagian hasil, melihat laporan, dan menyinkronkan data ke Google Spreadsheet.")
    img = usecase_image()
    add_picture(doc, img, width=6.1)
    caption_figure(doc, "Gambar 3. 2 Use Case Diagram Sistem Usulan")
    heading(doc, "3.7.2 Activity Diagram")
    activities = [
        ("gambar_3_3_activity_login.png", "Gambar 3. 3 Activity Diagram Login", ["Admin membuka aplikasi", "Admin mengisi username dan password", "Sistem memvalidasi akun", "Jika valid, dashboard ditampilkan", "Jika tidak valid, pesan gagal ditampilkan"]),
        ("gambar_3_4_activity_pendapatan.png", "Gambar 3. 4 Activity Diagram Input Pendapatan Harian", ["Admin memilih menu pendapatan harian", "Admin memilih tanggal dan capster", "Admin mengisi jumlah layanan", "Sistem menghitung pendapatan dan customer", "Admin menyimpan data", "Sistem mengirim data ke sheet pendapatan"]),
        ("gambar_3_5_activity_kas.png", "Gambar 3. 5 Activity Diagram Input Buku Kas Umum", ["Admin memilih menu buku kas umum", "Admin mengisi uraian, akun, penerimaan atau pengeluaran", "Sistem memvalidasi nominal", "Sistem menghitung saldo", "Data disimpan ke sheet buku kas umum"]),
        ("gambar_3_6_activity_operasional.png", "Gambar 3. 6 Activity Diagram Input Operasional", ["Admin memilih periode bulan", "Admin mengisi nama biaya dan nominal", "Sistem memvalidasi data", "Data disimpan ke sheet operasional", "Total operasional diperbarui"]),
        ("gambar_3_7_activity_pembagian.png", "Gambar 3. 7 Activity Diagram Perhitungan Pembagian Hasil", ["Admin memilih periode laporan", "Sistem mengambil pendapatan capster", "Sistem menjumlahkan biaya operasional", "Sistem menghitung beban operasional per capster", "Sistem menghitung pendapatan bersih", "Sistem menghitung bagian capster dan pondok", "Laporan ditampilkan"]),
        ("gambar_3_8_activity_sinkronisasi.png", "Gambar 3. 8 Activity Diagram Sinkronisasi Google Spreadsheet", ["Admin memilih menu sinkronisasi", "Aplikasi menyiapkan data", "Google Sheets API menerima permintaan", "Data ditulis ke Google Spreadsheet", "Sistem menampilkan status sinkronisasi"]),
    ]
    for filename, cap, boxes in activities:
        img = flow_image(filename, boxes, height=max(650, len(boxes) * 115 + 80))
        add_picture(doc, img, width=5.4)
        caption_figure(doc, cap)
    heading(doc, "3.7.3 Sequence Diagram")
    sequences = [
        ("gambar_3_9_sequence_pendapatan.png", "Gambar 3. 9 Sequence Diagram Input Pendapatan Harian ke Google Spreadsheet", ["Admin", "Aplikasi", "Google Sheets API", "Sheet Pendapatan"], [(0, 1, 150, "Input pendapatan"), (1, 1, 220, "Validasi data"), (1, 2, 300, "Kirim data"), (2, 3, 380, "Tulis ke sheet"), (3, 2, 460, "Status berhasil"), (2, 1, 540, "Respons API"), (1, 0, 620, "Notifikasi")]),
        ("gambar_3_10_sequence_kas.png", "Gambar 3. 10 Sequence Diagram Input Buku Kas Umum", ["Admin", "Aplikasi", "Google Sheets API", "Sheet Buku Kas"], [(0, 1, 150, "Input kas"), (1, 1, 220, "Hitung saldo"), (1, 2, 300, "Kirim data kas"), (2, 3, 380, "Tulis baris kas"), (3, 2, 460, "Status"), (2, 1, 540, "Respons API"), (1, 0, 620, "Data tersimpan")]),
        ("gambar_3_11_sequence_laporan.png", "Gambar 3. 11 Sequence Diagram Perhitungan Laporan Bulanan", ["Admin", "Aplikasi", "Sheet Data", "Modul Laporan"], [(0, 1, 150, "Pilih periode"), (1, 2, 230, "Ambil pendapatan dan operasional"), (2, 1, 310, "Data periode"), (1, 3, 390, "Hitung laporan"), (3, 1, 470, "Hasil pembagian"), (1, 0, 560, "Tampilkan laporan")]),
        ("gambar_3_12_sequence_sinkronisasi.png", "Gambar 3. 12 Sequence Diagram Sinkronisasi Laporan", ["Admin", "Aplikasi", "Google Sheets API", "Sheet Laporan"], [(0, 1, 150, "Tekan sinkronisasi"), (1, 1, 220, "Siapkan laporan"), (1, 2, 300, "Update sheet"), (2, 3, 380, "Simpan laporan"), (3, 2, 460, "Status"), (2, 1, 540, "Respons API"), (1, 0, 620, "Status sinkronisasi")]),
    ]
    for filename, cap, actors, messages in sequences:
        img = sequence_image(filename, actors, messages)
        add_picture(doc, img, width=6.2)
        caption_figure(doc, cap)
    heading(doc, "3.7.4 Class Diagram atau Struktur Data")
    para(doc, "Karena sistem menggunakan Google Spreadsheet sebagai backend sederhana, struktur data tidak dirancang sebagai database relasional penuh. Struktur data dijelaskan berdasarkan sheet yang digunakan, yaitu sheet capster, layanan, pendapatan harian, buku kas umum, operasional, laporan bulanan, dan rekap customer. Hubungan antar sheet didasarkan pada kode atau id seperti id_capster dan id_layanan.")
    img = sheet_structure_image()
    add_picture(doc, img, width=6.2)
    caption_figure(doc, "Gambar 3. 13 Struktur Data Berbasis Sheet Google Spreadsheet")

    heading(doc, "3.8 Perancangan Struktur Google Spreadsheet")
    structures = [
        ("Tabel 3. 3 Struktur Sheet Capster", [["id_capster"], ["nama_capster"], ["no_hp"], ["status"]]),
        ("Tabel 3. 4 Struktur Sheet Layanan", [["id_layanan"], ["kode_layanan"], ["nama_layanan"], ["harga"], ["kategori"], ["status"]]),
        ("Tabel 3. 5 Struktur Sheet Pendapatan Harian", [["id_pendapatan"], ["tanggal"], ["id_capster"], ["nama_capster"], ["SN"], ["RC"], ["PC"], ["GC"], ["CJ"], ["KR"], ["CH"], ["HS"], ["PR"], ["KM"], ["pendapatan"], ["CS"], ["CU"], ["total_customer"]]),
        ("Tabel 3. 6 Struktur Sheet Buku Kas Umum", [["id_kas"], ["tanggal"], ["uraian"], ["akun"], ["penerimaan"], ["pengeluaran"], ["saldo"], ["keterangan"]]),
        ("Tabel 3. 7 Struktur Sheet Operasional", [["id_operasional"], ["bulan"], ["nama_biaya"], ["akun"], ["nominal"], ["keterangan"]]),
        ("Tabel 3. 8 Struktur Sheet Laporan Bulanan", [["bulan"], ["id_capster"], ["nama_capster"], ["pendapatan_kotor"], ["total_operasional"], ["operasional_per_capster"], ["pendapatan_bersih"], ["bagian_capster"], ["bagian_pondok"]]),
        ("Tabel 3. 9 Struktur Sheet Rekap Customer", [["tanggal"], ["total_pendapatan"], ["customer_santri"], ["customer_umum"], ["total_customer"]]),
    ]
    for caption, rows in structures:
        caption_table(doc, caption)
        add_table(doc, ["Kolom"], rows, font_size=10)
    para(doc, "Kode layanan yang digunakan mengikuti contoh spreadsheet Garden Barbershop, yaitu SN untuk Santri, RC atau RG untuk Reguler Haircut, PC untuk Premium Cut, GC untuk Garden Cut, CJ untuk Cukur Jenggot atau Kumis, KR untuk Keramas, CH untuk Coloring Hair, HS untuk Home Service, PR untuk Perming, dan KM untuk Kartu Member atau cukur gratis member.")
    caption_table(doc, "Tabel 3. 10 Struktur Sheet Produk")
    add_table(doc, ["Kolom", "Keterangan"], [["id_produk", "Kode produk"], ["nama_produk", "Nama produk"], ["stok", "Jumlah stok"], ["harga", "Harga produk"], ["keterangan", "Catatan tambahan"]], font_size=10)
    para(doc, "Sheet produk, stok produk, buku kas produk, dan aktivitas harian tidak menjadi fokus utama penelitian. Struktur tersebut dicantumkan sebagai data pendukung dan dapat dikembangkan pada penelitian berikutnya.")
    caption_table(doc, "Tabel 3. 11 Daftar Akun pada Buku Kas Umum")
    add_table(doc, ["No", "Nama Akun", "Keterangan"], [
        ["1", "Pendapatan Usaha", "Akun penerimaan utama dari layanan barbershop."],
        ["2", "Pendapatan Lainnya", "Akun penerimaan di luar pendapatan layanan utama."],
        ["3", "Harga Pokok Penjualan", "Akun pengeluaran untuk kebutuhan langsung seperti perlengkapan atau barang habis pakai."],
        ["4", "Gaji Karyawan", "Akun pembebanan gaji atau bagian hasil karyawan."],
        ["5", "Listrik", "Akun biaya listrik."],
        ["6", "Sewa Toko", "Akun biaya sewa tempat."],
        ["7", "Wifi", "Akun biaya internet."],
        ["8", "Kebersihan", "Akun biaya kebersihan."],
        ["9", "Air", "Akun biaya air."],
        ["10", "Cukur Gratis Member", "Akun untuk pencatatan layanan gratis member."],
    ], font_size=9)

    heading(doc, "3.9 Perancangan Antarmuka")
    para(doc, "Perancangan antarmuka disusun untuk memudahkan admin dalam menginput data tanpa harus mengisi langsung pada sel Google Spreadsheet. Rancangan antarmuka dibuat dalam bentuk mockup halaman aplikasi agar alur penggunaan sistem lebih mudah dipahami.")
    caption_table(doc, "Tabel 3. 12 Rancangan Antarmuka")
    add_table(doc, ["No", "Halaman", "Fungsi Utama"], [
        ["1", "Halaman Login", "Memvalidasi akun admin sebelum masuk ke aplikasi."],
        ["2", "Halaman Dashboard", "Menampilkan ringkasan pendapatan, operasional, dan status sinkronisasi."],
        ["3", "Halaman Data Capster", "Mengelola data capster aktif dan nonaktif."],
        ["4", "Halaman Data Layanan", "Mengelola kode layanan, nama layanan, kategori, dan harga."],
        ["5", "Halaman Input Pendapatan Harian", "Mencatat jumlah layanan dan pendapatan harian per capster."],
        ["6", "Halaman Buku Kas Umum", "Mencatat penerimaan, pengeluaran, akun, saldo, dan keterangan."],
        ["7", "Halaman Input Operasional", "Mencatat biaya operasional bulanan."],
        ["8", "Halaman Laporan Pembagian Hasil", "Menampilkan pendapatan kotor, operasional per capster, pendapatan bersih, bagian capster, dan bagian pondok."],
        ["9", "Halaman Sinkronisasi Google Spreadsheet", "Mengirim data dan laporan ke Google Spreadsheet melalui Google Sheets API."],
    ], font_size=9)
    para(doc, "Gambar rancangan antarmuka berikut menunjukkan contoh tampilan utama aplikasi yang akan digunakan admin. Setiap halaman dirancang dengan form yang ringkas, ringkasan nilai penting, dan tombol aksi agar proses input serta sinkronisasi data lebih terarah.")
    for img, cap in interface_images():
        add_picture(doc, img, width=3.2)
        caption_figure(doc, cap)


    heading(doc, "3.10 Perancangan Perhitungan Pembagian Hasil")
    para(doc, "Perhitungan pembagian hasil dirancang agar sistem dapat menghasilkan nilai yang konsisten dengan laporan Garden Barbershop. Rumus yang digunakan adalah sebagai berikut:")
    formula(doc, "Beban Operasional Per Capster = Total Operasional Bulanan / Jumlah Capster Aktif")
    formula(doc, "Pendapatan Bersih Capster = Pendapatan Kotor Capster - Beban Operasional Per Capster")
    formula(doc, "Bagian Capster = Pendapatan Bersih Capster x 50%")
    formula(doc, "Bagian Pondok = Pendapatan Bersih Capster x 50%")
    para(doc, "Berdasarkan contoh data Garden Barbershop periode Mei 2026, total operasional adalah Rp1.579.620 dan jumlah capster aktif adalah 3 orang. Dengan demikian, beban operasional per capster adalah Rp526.540. Jika pendapatan Muhamad Diva Syarri sebesar Rp1.809.000, maka pendapatan bersihnya adalah Rp1.282.460. Bagian capster 50% sebesar Rp641.230 dan bagian pondok 50% sebesar Rp641.230.")

    heading(doc, "3.11 Rencana Pengujian Sistem")
    para(doc, "Pengujian sistem menggunakan Black Box Testing. Pengujian dilakukan dengan memberikan input pada fungsi sistem, kemudian membandingkan output sistem dengan hasil yang diharapkan.")
    caption_table(doc, "Tabel 3. 13 Rencana Pengujian Black Box Testing")
    add_table(doc, ["No", "Fitur yang Diuji", "Skenario Pengujian", "Hasil yang Diharapkan", "Keterangan"], [
        ["1", "Login admin", "Admin mengisi username dan password valid.", "Dashboard admin ditampilkan.", "Valid"],
        ["2", "Tambah data capster", "Admin mengisi data capster lengkap.", "Data capster tersimpan pada sistem dan sheet capster.", "Valid"],
        ["3", "Ubah data capster", "Admin mengubah status atau identitas capster.", "Data capster berhasil diperbarui.", "Valid"],
        ["4", "Tambah data layanan", "Admin mengisi kode layanan, nama layanan, kategori, dan harga.", "Data layanan tersimpan pada sheet layanan.", "Valid"],
        ["5", "Input pendapatan harian", "Admin mengisi tanggal, capster, jumlah layanan, dan customer.", "Pendapatan harian tersimpan dan total dihitung.", "Valid"],
        ["6", "Input buku kas umum", "Admin mengisi penerimaan atau pengeluaran.", "Data kas tersimpan dan saldo diperbarui.", "Valid"],
        ["7", "Input biaya operasional", "Admin mengisi biaya operasional bulanan.", "Data operasional tersimpan sesuai periode.", "Valid"],
        ["8", "Hitung biaya operasional per capster", "Admin memilih periode laporan.", "Sistem menghitung total operasional dibagi capster aktif.", "Valid"],
        ["9", "Hitung pembagian hasil", "Sistem menghitung pendapatan bersih, bagian capster, dan bagian pondok.", "Nilai pembagian hasil sesuai rumus.", "Valid"],
        ["10", "Tampilkan laporan bulanan", "Admin memilih bulan dan tahun laporan.", "Laporan bulanan ditampilkan sesuai periode.", "Valid"],
        ["11", "Sinkronisasi data ke Google Spreadsheet", "Admin menekan tombol sinkronisasi.", "Data dikirim ke Google Spreadsheet dan status berhasil ditampilkan.", "Valid"],
        ["12", "Validasi data kosong atau tidak sesuai", "Admin menyimpan form dengan data wajib kosong atau format nominal salah.", "Sistem menampilkan pesan validasi dan data tidak disimpan.", "Valid"],
    ], font_size=8)


def bibliography(doc):
    doc.add_page_break()
    heading(doc, "DAFTAR PUSTAKA")
    for r in refs:
        para(doc, f'[{r["num"]}] {r["authors"]}, "{r["title"]}," {r["source"]}', first_line=False)


def build():
    doc = Document()
    set_doc_style(doc)
    title_page(doc)
    chapter_1(doc)
    chapter_2(doc)
    chapter_3(doc)
    bibliography(doc)
    doc.save(OUT)
    return OUT


if __name__ == "__main__":
    print(build())

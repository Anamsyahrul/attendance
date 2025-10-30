import re
import textwrap
from pathlib import Path

PAGE_WIDTH = 595.28
PAGE_HEIGHT = 841.89
MARGIN = 56
TEXT_WIDTH = PAGE_WIDTH - 2 * MARGIN
LINE_HEIGHT = 14
FONT_SIZE = 11
HEADER_FONT_SIZE = 14
TITLE_FONT_SIZE = 20
CHAR_WIDTH = 5.2

FONT_PATH_REGULAR = '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf'
FONT_PATH_BOLD = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf'

base_dir = Path(__file__).resolve().parent.parent
md_path = base_dir / 'kehadiran' / 'docs' / 'PROJECT_PLANNING.md'
if not md_path.exists():
    raise SystemExit(f"Markdown file not found: {md_path}")

lines = md_path.read_text(encoding='utf-8').splitlines()

blocks = []
current_table = []
current_list = []
current_para = []


def flush_para():
    if current_para:
        blocks.append({'type': 'paragraph', 'text': ' '.join(current_para).strip()})
        current_para.clear()


def flush_list():
    if current_list:
        blocks.append({'type': 'list', 'items': current_list[:]})
        current_list.clear()


def flush_table():
    if current_table:
        blocks.append({'type': 'table', 'rows': current_table[:]})
        current_table.clear()


for raw in lines:
    stripped = raw.strip()
    if stripped.startswith('|') and stripped.endswith('|'):
        flush_para()
        flush_list()
        current_table.append(stripped)
        continue
    flush_table()
    if stripped.startswith('# '):
        flush_para()
        flush_list()
        blocks.append({'type': 'h1', 'text': stripped[2:].strip()})
    elif stripped.startswith('## '):
        flush_para()
        flush_list()
        blocks.append({'type': 'h2', 'text': stripped[3:].strip()})
    elif stripped.startswith('- '):
        flush_para()
        current_list.append(stripped[2:].strip())
    elif stripped == '':
        flush_para()
        flush_list()
    else:
        current_para.append(stripped)

flush_para()
flush_list()
flush_table()

_escape_map = {'(' : r'\(', ')' : r'\)', '\\': r'\\'}

def pdf_escape(text: str) -> str:
    return ''.join(_escape_map.get(ch, ch) for ch in text)

pages_content = []
current_content = []
current_y = PAGE_HEIGHT - MARGIN


def new_page():
    global current_content, current_y
    if current_content:
        pages_content.append(current_content)
    current_content = []
    current_y = PAGE_HEIGHT - MARGIN


def ensure_space(height):
    global current_y
    if current_y - height < MARGIN:
        new_page()


def write_text(text, font_size=FONT_SIZE, bold=False, spacing=8):
    global current_y
    wrap_width = int(TEXT_WIDTH / CHAR_WIDTH)
    lines = textwrap.wrap(text, wrap_width) or ['']
    height = len(lines) * LINE_HEIGHT + spacing
    ensure_space(height)
    font = '/F2' if bold else '/F1'
    y_start = current_y - LINE_HEIGHT
    current_content.append('BT')
    current_content.append(f'{font} {font_size} Tf')
    current_content.append(f'1 0 0 1 {MARGIN:.2f} {y_start:.2f} Tm')
    for idx, ln in enumerate(lines):
        current_content.append(f'({pdf_escape(ln)}) Tj')
        if idx != len(lines) - 1:
            current_content.append(f'0 -{LINE_HEIGHT} Td')
    current_content.append('ET')
    current_y -= height


def write_list(items):
    global current_y
    bullet_indent = 18
    wrap_width = int((TEXT_WIDTH - bullet_indent) / CHAR_WIDTH)
    total_lines = sum(len(textwrap.wrap(item, wrap_width) or ['']) for item in items)
    height = total_lines * LINE_HEIGHT + len(items) * 6
    ensure_space(height)
    y = current_y
    for item in items:
        wrapped = textwrap.wrap(item, wrap_width) or ['']
        y -= LINE_HEIGHT
        current_content.append('BT')
        current_content.append(f'/F1 {FONT_SIZE} Tf')
        current_content.append(f'1 0 0 1 {MARGIN:.2f} {y:.2f} Tm')
        current_content.append('(•) Tj')
        current_content.append('ET')
        current_content.append('BT')
        current_content.append(f'/F1 {FONT_SIZE} Tf')
        current_content.append(f'1 0 0 1 {MARGIN + bullet_indent:.2f} {y:.2f} Tm')
        for idx, ln in enumerate(wrapped):
            if idx == 0:
                current_content.append(f'({pdf_escape(ln)}) Tj')
            else:
                current_content.append(f'0 -{LINE_HEIGHT} Td')
                current_content.append(f'({pdf_escape(ln)}) Tj')
        current_content.append('ET')
        y -= (len(wrapped) - 1) * LINE_HEIGHT + 6
    current_y -= height


def parse_table(raw_rows):
    rows = []
    for raw in raw_rows:
        cells = [cell.strip() for cell in raw.strip().strip('|').split('|')]
        if all(re.fullmatch(r'[:\- ]*', c) and '-' in c for c in cells):
            continue
        rows.append(cells)
    return rows


def write_table(raw_rows):
    global current_y
    rows = parse_table(raw_rows)
    if not rows:
        return
    col_count = max(len(row) for row in rows)
    rows = [row + [''] * (col_count - len(row)) for row in rows]
    col_widths = [0] * col_count
    for row in rows:
        for idx, cell in enumerate(row):
            length = max(len(part) for part in textwrap.wrap(cell, 40) or [''])
            col_widths[idx] = max(col_widths[idx], length)
    col_widths = [max(90, min(TEXT_WIDTH / col_count, length * CHAR_WIDTH + 20)) for length in col_widths]
    total_width = sum(col_widths)
    scale = TEXT_WIDTH / total_width
    col_widths = [w * scale for w in col_widths]

    wrapped_rows = []
    row_heights = []
    for row in rows:
        wrapped_cells = []
        max_lines = 1
        for idx, cell in enumerate(row):
            width = col_widths[idx] - 12
            max_chars = max(1, int(width / CHAR_WIDTH))
            wrapped = textwrap.wrap(cell, max_chars) or ['']
            wrapped_cells.append(wrapped)
            max_lines = max(max_lines, len(wrapped))
        wrapped_rows.append(wrapped_cells)
        row_heights.append(max_lines * LINE_HEIGHT + 12)

    table_height = sum(row_heights) + 6
    ensure_space(table_height)

    x_positions = [MARGIN]
    for width in col_widths[:-1]:
        x_positions.append(x_positions[-1] + width)
    x_positions.append(MARGIN + sum(col_widths))

    top_y = current_y
    current_content.append('0.7 w')
    y = top_y
    current_content.append(f'{MARGIN:.2f} {y:.2f} m {MARGIN + sum(col_widths):.2f} {y:.2f} l S')
    for height in row_heights:
        y -= height
        current_content.append(f'{MARGIN:.2f} {y:.2f} m {MARGIN + sum(col_widths):.2f} {y:.2f} l S')
    for x in x_positions:
        current_content.append(f'{x:.2f} {top_y:.2f} m {x:.2f} {top_y - table_height:.2f} l S')

    y = top_y
    for row_idx, wrapped_cells in enumerate(wrapped_rows):
        cell_height = row_heights[row_idx]
        text_base = y - LINE_HEIGHT - 6
        for col_idx, cell_lines in enumerate(wrapped_cells):
            text_x = x_positions[col_idx] + 6
            current_content.append('BT')
            current_content.append(f'/F1 {FONT_SIZE} Tf')
            current_content.append(f'1 0 0 1 {text_x:.2f} {text_base:.2f} Tm')
            for idx_line, cell_line in enumerate(cell_lines):
                if idx_line == 0:
                    current_content.append(f'({pdf_escape(cell_line)}) Tj')
                else:
                    current_content.append(f'0 -{LINE_HEIGHT} Td')
                    current_content.append(f'({pdf_escape(cell_line)}) Tj')
            current_content.append('ET')
        y -= cell_height

    current_y -= table_height


new_page()

for block in blocks:
    if block['type'] == 'h1':
        write_text(block['text'], font_size=TITLE_FONT_SIZE, bold=True, spacing=16)
    elif block['type'] == 'h2':
        write_text(block['text'], font_size=HEADER_FONT_SIZE, bold=True, spacing=12)
    elif block['type'] == 'paragraph':
        write_text(block['text'])
    elif block['type'] == 'list':
        write_list(block['items'])
    elif block['type'] == 'table':
        write_table(block['rows'])

if current_content:
    pages_content.append(current_content)

objects = []
object_ids = {}

# Font objects
font_regular_data = Path(FONT_PATH_REGULAR).read_bytes()
font_bold_data = Path(FONT_PATH_BOLD).read_bytes()

objects.append("<< /Type /Font /Subtype /TrueType /BaseFont /DejaVuSans /FontDescriptor 0 0 R /Encoding /WinAnsiEncoding >>")
object_ids['FontRegular'] = len(objects)
objects.append(f"<< /Type /FontDescriptor /FontName /DejaVuSans /Flags 32 /ItalicAngle 0 /Ascent 1000 /Descent -300 /CapHeight 700 /StemV 80 /FontFile2 {len(objects)+1} 0 R >>")
object_ids['FontRegularDescriptor'] = len(objects)
objects.append(f"<< /Length {len(font_regular_data)} >>\nstream\n" + font_regular_data.decode('latin-1', 'replace') + "\nendstream")
object_ids['FontRegularFile'] = len(objects)

objects.append("<< /Type /Font /Subtype /TrueType /BaseFont /DejaVuSans-Bold /FontDescriptor 0 0 R /Encoding /WinAnsiEncoding >>")
object_ids['FontBold'] = len(objects)
objects.append(f"<< /Type /FontDescriptor /FontName /DejaVuSans-Bold /Flags 32 /ItalicAngle 0 /Ascent 1000 /Descent -300 /CapHeight 700 /StemV 80 /FontFile2 {len(objects)+1} 0 R >>")
object_ids['FontBoldDescriptor'] = len(objects)
objects.append(f"<< /Length {len(font_bold_data)} >>\nstream\n" + font_bold_data.decode('latin-1', 'replace') + "\nendstream")
object_ids['FontBoldFile'] = len(objects)

# Patch descriptors with correct object numbers
objects[object_ids['FontRegular'] - 1] = objects[object_ids['FontRegular'] - 1].replace('0 0 R', f"{object_ids['FontRegularDescriptor'] + 1} 0 R", 1)
objects[object_ids['FontRegularDescriptor'] - 1] = objects[object_ids['FontRegularDescriptor'] - 1].replace('0 0 R', f"{object_ids['FontRegularFile'] + 1} 0 R", 1)
objects[object_ids['FontBold'] - 1] = objects[object_ids['FontBold'] - 1].replace('0 0 R', f"{object_ids['FontBoldDescriptor'] + 1} 0 R", 1)
objects[object_ids['FontBoldDescriptor'] - 1] = objects[object_ids['FontBoldDescriptor'] - 1].replace('0 0 R', f"{object_ids['FontBoldFile'] + 1} 0 R", 1)

page_ids = []
content_ids = []

for page_content in pages_content:
    stream = '\n'.join(page_content).encode('latin-1', 'replace')
    objects.append(f"<< /Length {len(stream)} >>\nstream\n" + stream.decode('latin-1', 'replace') + "\nendstream")
    content_ids.append(len(objects))
    page_obj = (
        f"<< /Type /Page /Parent 0 0 R /MediaBox [0 0 {PAGE_WIDTH:.2f} {PAGE_HEIGHT:.2f}] "
        f"/Resources << /Font << /F1 {object_ids['FontRegular'] + 1} 0 R /F2 {object_ids['FontBold'] + 1} 0 R >> >> /Contents {len(objects)} 0 R >>"
    )
    objects.append(page_obj)
    page_ids.append(len(objects))

# Pages and catalog
pages_obj_id = len(objects) + 1
kids = ' '.join(f'{pid} 0 R' for pid in page_ids)
objects.append(f"<< /Type /Pages /Kids [{kids}] /Count {len(page_ids)} >>")

catalog_obj_id = len(objects) + 1
objects.append(f"<< /Type /Catalog /Pages {pages_obj_id} 0 R >>")

# Update page parent references
for page_id in page_ids:
    idx = page_id - 1
    objects[idx] = objects[idx].replace('/Parent 0 0 R', f'/Parent {pages_obj_id} 0 R')

pdf_data = '%PDF-1.4\n'
offsets = [0]
for obj_id, obj in enumerate(objects, start=1):
    offsets.append(len(pdf_data))
    pdf_data += f'{obj_id} 0 obj\n{obj}\nendobj\n'

xref_pos = len(pdf_data)
xref_lines = ['xref', f'0 {len(objects)+1}', '0000000000 65535 f ']
for off in offsets[1:]:
    xref_lines.append(f'{off:010d} 00000 n ')
trailer = f'trailer << /Size {len(objects)+1} /Root {catalog_obj_id} 0 R >>\nstartxref\n{xref_pos}\n%%EOF\n'

pdf_data += '\n'.join(xref_lines) + '\n' + trailer

output_path = base_dir / 'kehadiran' / 'docs' / 'PROJECT_PLANNING.pdf'
output_path.write_bytes(pdf_data.encode('latin-1', 'replace'))
print(f'Generated {output_path}')

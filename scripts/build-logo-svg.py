"""Build public/images/logo-das-kapital.svg and logo-das-kapital-footer.svg, the Das Kapital Limited logo as outlined paths.

Every measurement below was fitted to public/images/logo-das-kapital-source.png (batch 12): positions are in
source pixels, and the SVG keeps those units with the frame's outer top-left at (0, 0), so the viewBox has
no margin. Two files are written with fixed colours (batch 13, sky blue and white):

  - logo-das-kapital.svg: frame, solid DAS box and KAPITAL in accent #0284C7, the DAS letters white.
  - logo-das-kapital-footer.svg: frame, box and KAPITAL white, the DAS letters footer blue #075985.

The DAS letters are drawn as their own path on top of the solid box (not cut out of it), so they keep their
colour on any background.

  - DAS: Poppins 700, font kerning, tracking fitted to the source (+0.076em), glyph origins below.
  - KAPITAL: Poppins 900 for P, I, T and L, each placed at the source letter's position (the source spacing
    is uneven, so there is no single tracking value). K and both A's are drawn here as polygons to match
    the source: K with steep arm and leg and the Poppins 900 stem width; A with a flat apex about one stroke
    wide and a low triangular counter.

The fonts are not part of the project. Download Poppins with npm pack before running:

    cd /tmp && npm pack @fontsource/poppins@5.3.1 && tar -xzf fontsource-poppins-5.3.1.tgz
    python3 -m venv /tmp/logo-venv && /tmp/logo-venv/bin/pip install fonttools brotli
    /tmp/logo-venv/bin/python scripts/build-logo-svg.py --fonts /tmp/package/files

Then run scripts/generate-logos.py to rebuild the PNG favicons, schema mark and og:image from the SVG.
"""

import argparse
from pathlib import Path

from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.ttLib import TTFont

ROOT = Path(__file__).resolve().parent.parent
IMAGES = ROOT / 'public/images'

# File name: (frame, box and KAPITAL colour, DAS letters colour).
VARIANTS = {
    'logo-das-kapital.svg': ('#0284C7', '#FFFFFF'),
    'logo-das-kapital-footer.svg': ('#FFFFFF', '#075985'),
}

# Frame (outer edge) and stroke, in source px. The SVG origin is the frame's outer top-left.
#
# The frame is a filled ring, equally thick on all four sides. Its outer size is snapped to exactly 29:8
# (batch 15). The logo is shown 40px and 32px tall, so it is then exactly 145px and 116px wide, and the
# right edge lands on a whole pixel like the other three. With the fitted size (341.89 x 93.91, 3.6406:1)
# it was 145.53px and 116.42px wide, so the right line (under 1px thick) ended mid-pixel: at 40px it was
# smeared over two pixels, and at 32px Chromium clipped it at the edge of the inline SVG's box, leaving
# about 40% of its ink (measured in headless Chromium, batch 15). The fitted frame was 0.41 px
# taller (0.2 top, 0.21 bottom) and 0.02 px wider on the right; nothing inside the frame moves.
FRAME = dict(x0=40.0, y0=40.22, x1=381.91, y1=134.54, stroke=2.04)
RATIO = 29 / 8
OX, OY = FRAME['x0'], FRAME['y0']

# Solid DAS box.
BOX = dict(x0=49.29, y0=49.25, x1=185.97, y1=125.08)

# DAS: Poppins 700 at 37.2476 px per em (1000 units), baseline and glyph origins in source px.
DAS = dict(size=37.2476, baseline=99.641, glyphs=[('D', 76.365), ('A', 106.287), ('S', 136.582)])

# KAPITAL: Poppins 900 at 36.2156 px per em; cap height 25.64 (top 73.647, baseline 99.287).
KAP = dict(size=36.2156, baseline=99.287, top=73.647, stem=8.04,
           glyphs=[('P', 254.844), ('I', 279.734), ('T', 293.413), ('L', 345.547)])

# Hand-drawn K: stem x0; the arm's inner edge leaves the stem at j1 through a corner c1 (the source's
# rounded junction) to the arm top, inner/outer x a1/a2; outer waist (wx, wy); leg bottom outer/inner x b2/b1;
# the leg's inner edge returns through corner c2 to the stem at j2.
K = dict(x0=201.375, j1=83.0, c1=(213.25, 82.25), a1=216.625, a2=224.5, wx=218.875, wy=87.25,
         b2=225.375, b1=216.875, c2=(212.25, 89.875), j2=89.0)

# Hand-drawn A (both): half base width hb, half apex width ha (flat apex 7.5 wide, about one stroke),
# horizontal stroke sw, counter base / crossbar top ct, crossbar bottom cb, and each A's centre.
A = dict(hb=13.5, ha=3.75, sw=7.258, ct=90.125, cb=95.625, centres=[240.125, 330.625])


def n(v):
    return f'{v:.2f}'.rstrip('0').rstrip('.')


def poly(points):
    return 'M' + ' '.join(f'{n(x - OX)} {n(y - OY)}' for x, y in points) + 'Z'


def rect(x0, y0, x1, y1):
    return poly([(x0, y0), (x1, y0), (x1, y1), (x0, y1)])


def glyphs(font_path, size, baseline, placed):
    font = TTFont(font_path)
    gs = font.getGlyphSet()
    cmap = font.getBestCmap()
    s = size / font['head'].unitsPerEm
    out = []
    for char, x in placed:
        pen = SVGPathPen(gs, ntos=n)
        gs[cmap[ord(char)]].draw(TransformPen(pen, (s, 0, 0, -s, x - OX, baseline - OY)))
        out.append(pen.getCommands())
    return ''.join(out)


def k_path():
    top, base, x1 = KAP['top'], KAP['baseline'], K['x0'] + KAP['stem']
    return poly([(K['x0'], top), (x1, top), (x1, K['j1']), K['c1'], (K['a1'], top), (K['a2'], top), (K['wx'], K['wy']),
                 (K['b2'], base), (K['b1'], base), K['c2'], (x1, K['j2']), (x1, base), (K['x0'], base)])


def a_path(cx):
    top, base = KAP['top'], KAP['baseline']
    h, hb, ha, sw = base - top, A['hb'], A['ha'], A['sw']

    def left(y, off):
        return cx - ha + off - (hb - ha) * (y - top) / h

    def right(y, off):
        return cx + ha - off + (hb - ha) * (y - top) / h

    outer = [(left(base, 0), base), (cx - ha, top), (cx + ha, top), (right(base, 0), base), (right(base, sw), base),
             (right(A['cb'], sw), A['cb']), (left(A['cb'], sw), A['cb']), (left(base, sw), base)]
    tip = top + h * (sw - ha) / (hb - ha)
    counter = [(cx, tip), (right(A['ct'], sw), A['ct']), (left(A['ct'], sw), A['ct'])]
    return poly(outer) + poly(counter)


def main():
    parser = argparse.ArgumentParser(description=__doc__.split('\n')[0])
    parser.add_argument('--fonts', required=True, help='folder with poppins-latin-700-normal.woff2 and -900-normal.woff2')
    fonts = Path(parser.parse_args().fonts)

    st = FRAME['stroke']
    frame = rect(FRAME['x0'], FRAME['y0'], FRAME['x1'], FRAME['y1']) + \
        rect(FRAME['x0'] + st, FRAME['y0'] + st, FRAME['x1'] - st, FRAME['y1'] - st)
    box = rect(BOX['x0'], BOX['y0'], BOX['x1'], BOX['y1'])
    das = glyphs(fonts / 'poppins-latin-700-normal.woff2', DAS['size'], DAS['baseline'], DAS['glyphs'])
    drawn = k_path() + ''.join(a_path(cx) for cx in A['centres'])
    kapital = glyphs(fonts / 'poppins-latin-900-normal.woff2', KAP['size'], KAP['baseline'], KAP['glyphs'])

    w, h = FRAME['x1'] - FRAME['x0'], FRAME['y1'] - FRAME['y0']
    # Whole-pixel widths at the 40px and 32px display heights (see FRAME).
    assert abs(w / h - RATIO) < 1e-9, f'frame is {w / h:.6f}:1, not 29:8'
    for name, (ink, letters) in VARIANTS.items():
        svg = (
            f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {n(w)} {n(h)}">'
            '<title>Das Kapital Limited</title>'
            # Frame ring and the hand-drawn K and A's (A counters cut out), then the solid box, then KAPITAL.
            f'<path fill="{ink}" fill-rule="evenodd" d="{frame}{drawn}"/>'
            f'<path fill="{ink}" d="{box}{kapital}"/>'
            # DAS on top of the box; nonzero fill keeps the D and A counters open, so the box shows through them.
            f'<path fill="{letters}" d="{das}"/>'
            '</svg>\n'
        )
        out = IMAGES / name
        out.write_text(svg)
        print(f'wrote {out.relative_to(ROOT)} ({len(svg)} bytes, viewBox {n(w)} x {n(h)})')

if __name__ == '__main__':
    main()

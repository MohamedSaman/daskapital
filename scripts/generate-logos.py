"""Generate the favicons, schema logo mark and default og:image from public/images/logo-das-kapital.svg.

Each image is rendered from the SVG at its final pixel size, so nothing is upscaled.

    python3 -m venv /tmp/logo-venv && /tmp/logo-venv/bin/pip install cairosvg pillow
    /tmp/logo-venv/bin/python scripts/generate-logos.py

cairosvg needs the system cairo library (libcairo2). Run npm install first: the og:image tagline uses
Schibsted Grotesk 600 from node_modules/@fontsource/schibsted-grotesk.
"""

import io
import re
from pathlib import Path

import cairosvg
from PIL import Image, ImageDraw, ImageFont

ROOT = Path(__file__).resolve().parent.parent
PUBLIC = ROOT / 'public'
SVG = (PUBLIC / 'images/logo-das-kapital.svg').read_text()
FOOTER_BLUE = (7, 89, 133)  # #075985, the og:image tagline
TAGLINE = 'Cloud bookkeeping and AI-aided analytics'
TAGLINE_FONT = ROOT / 'node_modules/@fontsource/schibsted-grotesk/files/schibsted-grotesk-latin-600-normal.woff2'

VIEWBOX = [float(v) for v in re.search(r'viewBox="([^"]+)"', SVG).group(1).split()]
# The DAS box (accent #0284C7, white letters) in SVG units (see BOX in scripts/build-logo-svg.py, less the frame origin).
BOX = (9.29, 9.03, 145.97, 84.86)


def render(viewbox, width, height):
    """Render a region of the sky-blue logo (SVG units) to an RGBA image of exactly width x height, on transparent."""
    x, y, w, h = viewbox
    svg = re.sub(r'viewBox="[^"]+"', f'viewBox="{x} {y} {w} {h}" width="{width}" height="{height}"', SVG, count=1)
    png = cairosvg.svg2png(bytestring=svg.encode(), output_width=width, output_height=height)
    return Image.open(io.BytesIO(png)).convert('RGBA')


def box_on_white(size, pad):
    """The DAS box centred on a white square, `pad` px each side horizontally."""
    bx0, by0, bx1, by1 = BOX
    width = size - 2 * pad
    height = round(width * (by1 - by0) / (bx1 - bx0))
    box = render((bx0, by0, bx1 - bx0, by1 - by0), width, height)
    canvas = Image.new('RGB', (size, size), 'white')
    canvas.paste(box, ((size - width) // 2, (size - height) // 2), box)
    return canvas


def og_image():
    canvas = Image.new('RGB', (1200, 630), 'white')
    # The frame is 29:8 (scripts/build-logo-svg.py), so 580 x 160 is exact: every frame edge on a whole pixel.
    width, height = 580, 160
    assert abs(width / height - VIEWBOX[2] / VIEWBOX[3]) < 1e-6
    logo = render(VIEWBOX, width, height)
    font = ImageFont.truetype(str(TAGLINE_FONT), 34)
    draw = ImageDraw.Draw(canvas)
    tb = draw.textbbox((0, 0), TAGLINE, font=font)
    gap = 44
    top = (630 - (height + gap + tb[3] - tb[1])) // 2
    canvas.paste(logo, ((1200 - width) // 2, top), logo)
    draw.text(((1200 - (tb[2] - tb[0])) // 2 - tb[0], top + height + gap - tb[1]), TAGLINE, font=font, fill=FOOTER_BLUE)
    return canvas


def main():
    box_on_white(32, 1).save(PUBLIC / 'favicon-32.png', optimize=True)
    box_on_white(180, 18).save(PUBLIC / 'apple-touch-icon.png', optimize=True)
    box_on_white(512, 64).save(PUBLIC / 'images/logo-mark-das-kapital.png', optimize=True)
    icons = [box_on_white(16, 0), box_on_white(32, 1), box_on_white(48, 2)]
    icons[2].save(PUBLIC / 'favicon.ico', format='ICO', sizes=[(16, 16), (32, 32), (48, 48)], append_images=icons[:2])
    og_image().save(PUBLIC / 'images/og-das-kapital.png', optimize=True)
    for f in ('favicon.ico', 'favicon-32.png', 'apple-touch-icon.png', 'images/logo-mark-das-kapital.png', 'images/og-das-kapital.png'):
        print(f, Image.open(PUBLIC / f).size)


if __name__ == '__main__':
    main()

"""Generate original, consistent editorial product images for the Aura catalogue.

Everything is drawn from scratch with Pillow: no stock photos, no external
CDNs, and the repository owns every file outright.

Style: a garment silhouette with soft studio shading and a subtle fabric
texture, sitting on warm paper with a diffuse shadow and a small caps label.
"""
import json
import math
import os
import sys
from PIL import Image, ImageDraw, ImageFilter, ImageFont

PAPER = (242, 237, 230)
INK = (28, 25, 22)
SS = 2  # supersampling


def hex_rgb(value):
    value = value.lstrip('#')
    return tuple(int(value[i:i + 2], 16) for i in (0, 2, 4))


def shade(rgb, factor):
    if factor >= 0:
        return tuple(min(255, int(c + (255 - c) * factor)) for c in rgb)
    return tuple(max(0, int(c * (1 + factor))) for c in rgb)


def font(size):
    for path in (
        '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
        '/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',
    ):
        if os.path.exists(path):
            return ImageFont.truetype(path, size)
    return ImageFont.load_default()


def paper(size):
    w, h = size
    base = Image.new('RGB', (w, h), PAPER)
    mask = Image.new('L', (w, h), 255)
    ImageDraw.Draw(mask).ellipse([-w * 0.18, -h * 0.18, w * 1.18, h * 1.18], fill=0)
    mask = mask.filter(ImageFilter.GaussianBlur(min(w, h) * 0.2))
    return Image.composite(Image.new('RGB', (w, h), shade(PAPER, -0.06)), base, mask)


def rrect(d, box, r, fill=255):
    d.rounded_rectangle(box, radius=r, fill=fill)


def sleeve(length, width, angle):
    """A rounded sleeve shape on its own layer, rotated around the shoulder."""
    pad = int(length * 1.6)
    layer = Image.new('L', (pad * 2, pad * 2), 0)
    d = ImageDraw.Draw(layer)
    x, y = pad - width // 2, pad - length // 3
    rrect(d, [x, y, x + width, y + length], int(width * 0.42), 255)
    return layer.rotate(angle, resample=Image.BICUBIC, center=(pad, pad)), (pad, pad)


def build_mask(kind, cx, cy, s, size):
    """Return an L mask (0..255) for the garment silhouette."""
    w, h = size
    m = Image.new('L', (w, h), 0)
    d = ImageDraw.Draw(m)

    def tee(body_w, body_h, sl_len, sl_w, neck_w, angle=26):
        for sign in (-1, 1):
            lay, centre = sleeve(sl_len, sl_w, sign * angle)
            m.paste(255, (cx + sign * (body_w // 2 - int(46 * s)) - centre[0],
                          cy - body_h // 2 + int(56 * s) - centre[1]), lay)
        rrect(d, [cx - body_w // 2, cy - body_h // 2, cx + body_w // 2, cy + body_h // 2], int(22 * s), 255)
        d.ellipse([cx - neck_w, cy - body_h // 2 - int(neck_w * 0.95), cx + neck_w, cy - body_h // 2 + int(neck_w * 1.05)], fill=0)
        return body_w, body_h

    if kind in ('tee', 'tee_w', 'polo'):
        tee(int(330 * s), int(520 * s), int(220 * s), int(112 * s), int(64 * s))
    elif kind in ('shirt', 'shirt_w'):
        tee(int(330 * s), int(560 * s), int(320 * s), int(112 * s), int(50 * s), angle=16)
        # collar
        d.polygon([(cx - int(70 * s), cy - int(280 * s)), (cx - int(6 * s), cy - int(196 * s)),
                   (cx - int(96 * s), cy - int(214 * s))], fill=255)
        d.polygon([(cx + int(70 * s), cy - int(280 * s)), (cx + int(6 * s), cy - int(196 * s)),
                   (cx + int(96 * s), cy - int(214 * s))], fill=255)
    elif kind in ('hoodie', 'hoodie_w', 'ziphoodie'):
        tee(int(350 * s), int(540 * s), int(320 * s), int(120 * s), int(66 * s), angle=16)
        # hood: a dome rising behind the shoulders, with the neck opening cut back in
        d.ellipse([cx - int(122 * s), cy - int(372 * s), cx + int(122 * s), cy - int(120 * s)], fill=255)
        d.ellipse([cx - int(66 * s), cy - int(333 * s), cx + int(66 * s), cy - int(207 * s)], fill=0)
    elif kind in ('jacket', 'jacket_w', 'bomber', 'blazer'):
        tee(int(340 * s), int(540 * s), int(320 * s), int(118 * s), int(50 * s), angle=16)
        d.polygon([(cx - int(80 * s), cy - int(270 * s)), (cx, cy - int(150 * s)),
                   (cx - int(120 * s), cy - int(190 * s))], fill=255)
        d.polygon([(cx + int(80 * s), cy - int(270 * s)), (cx, cy - int(150 * s)),
                   (cx + int(120 * s), cy - int(190 * s))], fill=255)
    elif kind in ('pants', 'pants_w', 'chino', 'cargo', 'jeans', 'jeans_w'):
        top = cy - int(300 * s)
        bot = cy + int(300 * s)
        half = int(148 * s)
        waist = int(64 * s)
        rrect(d, [cx - half, top, cx + half, top + waist], int(12 * s), 255)
        for sign in (-1, 1):
            xt0 = cx + sign * half
            xi0 = cx + sign * int(10 * s)
            xt1 = cx + sign * int(104 * s)
            xi1 = cx + sign * int(34 * s)
            d.polygon([(xt0, top + waist - int(8 * s)), (xi0, top + waist - int(8 * s)),
                       (xi1, bot), (xt1, bot)], fill=255)
            d.ellipse([min(xt1, xi1), bot - int(26 * s), max(xt1, xi1), bot + int(2 * s)], fill=255)
    elif kind == 'shorts':
        top = cy - int(250 * s)
        bot = cy + int(40 * s)
        rrect(d, [cx - int(150 * s), top, cx + int(150 * s), top + int(70 * s)], int(14 * s), 255)
        for sign in (-1, 1):
            x0 = cx + sign * int(10 * s) if sign > 0 else cx - int(150 * s)
            rrect(d, [x0, top + int(50 * s), x0 + int(140 * s), bot], int(24 * s), 255)
    elif kind == 'leggings':
        top = cy - int(280 * s)
        bot = cy + int(300 * s)
        rrect(d, [cx - int(150 * s), top, cx + int(150 * s), top + int(80 * s)], int(16 * s), 255)
        for sign in (-1, 1):
            x0 = cx + sign * int(12 * s) if sign > 0 else cx - int(150 * s)
            rrect(d, [x0, top + int(60 * s), x0 + int(138 * s), bot], int(30 * s), 255)
    elif kind == 'tank':
        top = cy - int(280 * s)
        bot = cy + int(280 * s)
        rrect(d, [cx - int(150 * s), top + int(30 * s), cx + int(150 * s), bot], int(30 * s), 255)
        d.ellipse([cx - int(120 * s), top - int(60 * s), cx - int(30 * s), top + int(120 * s)], fill=0)
        d.ellipse([cx + int(30 * s), top - int(60 * s), cx + int(120 * s), top + int(120 * s)], fill=0)
        d.ellipse([cx - int(60 * s), top - int(20 * s), cx + int(60 * s), top + int(70 * s)], fill=0)
    elif kind == 'cap':
        d.ellipse([cx - int(160 * s), cy - int(140 * s), cx + int(160 * s), cy + int(120 * s)], fill=255)
        d.ellipse([cx - int(210 * s), cy + int(30 * s), cx + int(150 * s), cy + int(130 * s)], fill=255)
        d.rectangle([cx - int(210 * s), cy + int(20 * s), cx + int(150 * s), cy + int(80 * s)], fill=255)
    elif kind == 'tote':
        rrect(d, [cx - int(170 * s), cy - int(90 * s), cx + int(170 * s), cy + int(290 * s)], int(10 * s), 255)
        d.arc([cx - int(110 * s), cy - int(230 * s), cx + int(110 * s), cy - int(10 * s)], 180, 360, fill=255, width=int(16 * s))
    elif kind == 'belt':
        rrect(d, [cx - int(330 * s), cy - int(34 * s), cx + int(330 * s), cy + int(34 * s)], int(12 * s), 255)
        rrect(d, [cx + int(210 * s), cy - int(70 * s), cx + int(320 * s), cy + int(70 * s)], int(14 * s), 255)
        rrect(d, [cx + int(238 * s), cy - int(44 * s), cx + int(292 * s), cy + int(44 * s)], int(8 * s), 0)
    elif kind == 'scarf':
        for i, y in enumerate(range(-240, 260, 100)):
            off = int(40 * math.sin(i * 1.15) * s)
            rrect(d, [cx - int(180 * s) + off, cy + int(y * s), cx + int(180 * s) + off, cy + int((y + 70) * s)], int(28 * s), 255)
    return m


def fabric_layer(colour, size, seed=3):
    """Base colour with a vertical shading gradient and a woven texture."""
    w, h = size
    base = Image.new('RGB', (w, h), colour)
    grad = Image.new('L', (1, h))
    for y in range(h):
        t = y / h
        grad.putpixel((0, y), int(255 * (1 - 0.30 * t)))
    grad = grad.resize((w, h))
    dark = Image.new('RGB', (w, h), shade(colour, -0.35))
    base = Image.composite(dark, base, grad.point(lambda v: int((255 - v) * 0.85)))

    # side light
    side = Image.new('L', (w, h), 0)
    sd = ImageDraw.Draw(side)
    sd.ellipse([-w * 0.1, -h * 0.05, w * 0.55, h * 0.75], fill=55)
    side = side.filter(ImageFilter.GaussianBlur(w * 0.16))
    base = Image.composite(Image.new('RGB', (w, h), shade(colour, 0.10)), base, side)

    # woven texture
    weave = Image.effect_noise((w, h), 22).convert('L').filter(ImageFilter.GaussianBlur(0.6))
    base = Image.composite(Image.new('RGB', (w, h), shade(colour, 0.07)), base, weave.point(lambda v: max(0, v - 150)))
    return base


def render(kind, colour, label, out_path, size=(900, 1125)):
    w, h = size
    W, H = w * SS, h * SS
    canvas = paper((W, H)).convert('RGBA')
    cx, cy = W // 2, int(H * 0.46)
    s = (min(W, H) / 900) * 1.0

    mask = build_mask(kind, cx, cy, s, (W, H))
    mask = mask.filter(ImageFilter.GaussianBlur(1.2 * SS))

    # drop shadow
    shadow = Image.new('RGBA', (W, H), (0, 0, 0, 0))
    sh = mask.filter(ImageFilter.GaussianBlur(26 * SS))
    shadow.paste((58, 44, 32, 95), (0, int(18 * SS)), sh)
    canvas = Image.alpha_composite(canvas, shadow)

    body = fabric_layer(hex_rgb(colour), (W, H))

    # inner edge shading for a bit of thickness
    inner = mask.filter(ImageFilter.MinFilter(9)).filter(ImageFilter.GaussianBlur(6 * SS))
    edge = Image.composite(Image.new('L', (W, H), 255), Image.new('L', (W, H), 0), inner)
    body = Image.composite(Image.new('RGB', (W, H), shade(hex_rgb(colour), -0.28)), body, edge.point(lambda v: int(v * 0.55)))

    layer = Image.new('RGBA', (W, H), (0, 0, 0, 0))
    layer.paste(body, (0, 0), mask)
    canvas = Image.alpha_composite(canvas, layer)

    # details drawn crisply on top
    det = ImageDraw.Draw(canvas)
    col = hex_rgb(colour)
    if kind in ('shirt', 'shirt_w'):
        det.line([(cx, cy - int(200 * s)), (cx, cy + int(250 * s))], fill=shade(col, -0.3) + (255,), width=int(3 * SS))
        for i in range(6):
            y = cy - int(150 * s) + i * int(70 * s)
            det.ellipse([cx - 4 * SS, y - 4 * SS, cx + 4 * SS, y + 4 * SS], fill=shade(col, -0.4) + (255,))
    elif kind in ('hoodie', 'hoodie_w'):
        det.rounded_rectangle([cx - int(110 * s), cy + int(60 * s), cx + int(110 * s), cy + int(200 * s)],
                              radius=int(20 * s), fill=shade(col, -0.12) + (255,))
        det.line([(cx - int(60 * s), cy - int(300 * s)), (cx - int(60 * s), cy - int(190 * s))], fill=shade(col, -0.35) + (255,), width=int(5 * SS))
        det.line([(cx + int(60 * s), cy - int(300 * s)), (cx + int(60 * s), cy - int(190 * s))], fill=shade(col, -0.35) + (255,), width=int(5 * SS))
    elif kind == 'ziphoodie':
        det.line([(cx, cy - int(190 * s)), (cx, cy + int(250 * s))], fill=shade(col, -0.45) + (255,), width=int(5 * SS))
    elif kind in ('jacket', 'jacket_w', 'bomber', 'blazer'):
        det.line([(cx, cy - int(150 * s)), (cx, cy + int(250 * s))], fill=shade(col, -0.42) + (255,), width=int(4 * SS))
    elif kind in ('jeans', 'jeans_w', 'pants', 'pants_w', 'chino', 'cargo'):
        det.line([(cx, cy - int(240 * s)), (cx, cy - int(60 * s))], fill=shade(col, -0.3) + (255,), width=int(3 * SS))
        for sign in (-1, 1):
            det.arc([cx + sign * int(70 * s) - int(46 * s), cy - int(220 * s),
                     cx + sign * int(70 * s) + int(46 * s), cy - int(120 * s)],
                    0, 180, fill=shade(col, 0.32) + (255,), width=int(2 * SS))
        if kind == 'cargo':
            for sign in (-1, 1):
                det.rounded_rectangle([cx + sign * int(120 * s) - int(40 * s), cy - int(20 * s),
                                       cx + sign * int(120 * s) + int(40 * s), cy + int(90 * s)],
                                      radius=int(8 * s), fill=shade(col, -0.16) + (255,))
    elif kind == 'belt':
        det.rounded_rectangle([cx + int(210 * s), cy - int(70 * s), cx + int(320 * s), cy + int(70 * s)],
                              radius=int(14 * s), outline=shade(col, 0.55) + (255,), width=int(9 * SS))
    elif kind == 'cap':
        det.line([(cx, cy - int(130 * s)), (cx, cy + int(60 * s))], fill=shade(col, -0.25) + (255,), width=int(3 * SS))

    if label:
        f = font(int(21 * SS))
        tw = det.textlength(label, font=f)
        det.text((cx - tw / 2, int(H * 0.925)), label, fill=shade(INK, 0.35) + (255,), font=f)

    canvas = canvas.convert('RGB')
    noise = Image.effect_noise((W, H), 10).convert('L').point(lambda v: 0 if v < 200 else 16)
    canvas = Image.composite(Image.new('RGB', (W, H), (255, 252, 246)), canvas, noise)
    canvas = canvas.resize((w, h), Image.LANCZOS)
    canvas.save(out_path, 'JPEG', quality=88, optimize=True, progressive=True)


def render_wide(kind, colour, out_path, size=(800, 600)):
    w, h = size
    W, H = w * SS, h * SS
    canvas = paper((W, H)).convert('RGBA')
    cx, cy = W // 2, int(H * 0.5)
    s = (min(W, H) / 900) * 1.05
    mask = build_mask(kind, cx, cy, s, (W, H)).filter(ImageFilter.GaussianBlur(1.2 * SS))
    shadow = Image.new('RGBA', (W, H), (0, 0, 0, 0))
    shadow.paste((58, 44, 32, 90), (0, int(14 * SS)), mask.filter(ImageFilter.GaussianBlur(24 * SS)))
    canvas = Image.alpha_composite(canvas, shadow)
    body = fabric_layer(hex_rgb(colour), (W, H))
    layer = Image.new('RGBA', (W, H), (0, 0, 0, 0))
    layer.paste(body, (0, 0), mask)
    canvas = Image.alpha_composite(canvas, layer).convert('RGB')
    canvas.resize((w, h), Image.LANCZOS).save(out_path, 'JPEG', quality=86, optimize=True, progressive=True)


def render_hero(out_path, colour='#2b2724'):
    w, h = 1400, 1750
    W, H = w * SS, h * SS
    canvas = paper((W, H)).convert('RGBA')
    cx, cy = W // 2, int(H * 0.5)
    s = (min(W, H) / 900) * 1.15
    mask = build_mask('hoodie', cx, cy, s, (W, H)).filter(ImageFilter.GaussianBlur(1.4 * SS))
    shadow = Image.new('RGBA', (W, H), (0, 0, 0, 0))
    shadow.paste((52, 40, 30, 110), (0, int(22 * SS)), mask.filter(ImageFilter.GaussianBlur(34 * SS)))
    canvas = Image.alpha_composite(canvas, shadow)
    body = fabric_layer(hex_rgb(colour), (W, H))
    layer = Image.new('RGBA', (W, H), (0, 0, 0, 0))
    layer.paste(body, (0, 0), mask)
    canvas = Image.alpha_composite(canvas, layer).convert('RGB')
    canvas.resize((w, h), Image.LANCZOS).save(out_path, 'JPEG', quality=88, optimize=True, progressive=True)


if __name__ == '__main__':
    spec = json.load(open(sys.argv[1], encoding='utf-8'))
    for item in spec:
        os.makedirs(os.path.dirname(item['out']), exist_ok=True)
        if item.get('wide'):
            render_wide(item['kind'], item['colour'], item['out'])
        else:
            render(item['kind'], item['colour'], item.get('label', ''), item['out'])
    print('rendered', len(spec), 'images')

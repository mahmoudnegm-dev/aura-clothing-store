import re

p = 'tools/gen_images.py'
s = open(p, encoding='utf-8').read()

s = s.replace(
    "        d.ellipse([cx - neck_w, cy - body_h // 2 - int(neck_w * 0.7), cx + neck_w, cy - body_h // 2 + int(neck_w * 0.9)], fill=0)",
    "        d.ellipse([cx - neck_w, cy - body_h // 2 - int(neck_w * 0.95), cx + neck_w, cy - body_h // 2 + int(neck_w * 1.05)], fill=0)")
s = s.replace("tee(int(320 * s), int(520 * s), int(230 * s), int(118 * s), int(50 * s))",
              "tee(int(330 * s), int(520 * s), int(220 * s), int(112 * s), int(64 * s))")
open(p, 'w', encoding='utf-8').write(s)
print('tuned')

import json, os

CATS = [
    ("tshirts", "تيشيرتات", "T-Shirts", "تيشيرتات قطنية بقصات مختلفة، من الأساسي للاوفرسايز.", "Cotton tees in every cut, from essentials to oversized.", "tee", "#2a2622"),
    ("shirts", "قمصان", "Shirts", "قمصان كتان وأكسفورد وساتان تلبس شغل وخروج.", "Linen, oxford and satin shirts for work and weekends.", "shirt", "#cfc3ad"),
    ("hoodies", "هوديز", "Hoodies", "هوديز ثقيلة ناعمة من جوه، بقصات أوفرسايز وكروب.", "Heavyweight hoodies, soft inside, oversized and cropped cuts.", "hoodie", "#3a3f46"),
    ("jackets", "جاكيتات", "Jackets", "جاكيتات جينز وبومبر وبليزر تدوم أكتر من موسم.", "Denim, bomber and tailored jackets built to outlast a season.", "jacket", "#3f5a74"),
    ("pants", "بناطيل", "Trousers", "بناطيل قماش وشينو وكارجو بقصات مريحة.", "Tailored, chino and cargo trousers in relaxed cuts.", "pants", "#6b6157"),
    ("jeans", "جينز", "Jeans", "جينز بقصات سليم ومام وواسع بخامة دنم ثقيلة.", "Slim, mom and loose jeans in heavy denim.", "jeans", "#2f4257"),
    ("sportswear", "ملابس رياضية", "Sportswear", "قطع رياضية بتتحمل التمرين والغسيل.", "Training pieces that survive the workout and the wash.", "leggings", "#1c1c1c"),
    ("accessories", "إكسسوارات", "Accessories", "كابات وشنط وأحزمة وسكارفات تكمل اللوك.", "Caps, totes, belts and scarves that finish the look.", "cap", "#23262b"),
]

TOPS = ["S", "M", "L", "XL", "XXL"]
PANTS = ["28", "30", "32", "34", "36"]
ONE = ["One size"]
KID = ["4Y", "6Y", "8Y", "10Y"]

P = [
    # slug, ar, en, cat, gender, price, compare, kind, colour, colour_ar, colour_en, material_ar, material_en, sizes, stock, featured, desc_ar, desc_en
    ("essential-cotton-tee", "تيشيرت قطن أساسي", "Essential Cotton Tee", "tshirts", "unisex", 349, 449, "tee", "#1f1d1b", "أسود", "Black", "قطن مصري 100%", "100% Egyptian cotton", TOPS, 24, True,
     "تيشيرت قطن مصري 180 جرام، قصّة عادية مش واسعة ولا ضيقة، ومقاوم للوبان بعد الغسيل.", "A 180gsm Egyptian cotton tee with a regular cut that keeps its shape after washing."),
    ("oversized-graphic-tee", "تيشيرت أوفرسايز جرافيك", "Oversized Graphic Tee", "tshirts", "men", 429, None, "tee", "#d8cfc2", "بيج", "Sand", "قطن 100%", "100% cotton", TOPS, 18, False,
     "قصّة أوفرسايز كتفها منزّل، جرافيك مطبوع على الصدر بيكمل مع الجينز الواسع.", "Dropped-shoulder oversized fit with a front print that works with wide jeans."),
    ("pique-polo-tee", "تيشيرت بولو بيكيه", "Piqué Polo Tee", "tshirts", "men", 549, None, "polo", "#2f4a3e", "أخضر غامق", "Forest", "بيكيه قطن", "Cotton piqué", TOPS, 12, False,
     "بولو بيكيه بيتهوي، ياقة ثابتة مش بتلخبط، ومناسب للشغل والشياكة.", "Breathable cotton piqué with a collar that holds its shape, for work and weekends."),
    ("ribbed-fitted-tee", "تيشيرت نسائي ضيق", "Ribbed Fitted Tee", "tshirts", "women", 299, None, "tee_w", "#b9899a", "وردي قديم", "Dusty rose", "قطن مضلع", "Ribbed cotton", TOPS, 20, False,
     "تيشيرت مضلع بيلزق على الجسم من غير ما يضغط، بيطول مع البنطلون الواسع.", "Ribbed tee that skims the body without squeezing, great with wide trousers."),
    ("ribbed-crop-top", "توب كروب مضلع", "Ribbed Crop Top", "tshirts", "women", 349, None, "tee_w", "#d9c3c8", "روز", "Rose", "قطن مضلع", "Ribbed cotton", TOPS, 15, False,
     "كروب قصير عند الوسط، بيتلبس لوحده أو تحت قميص مفتوح.", "A cropped rib top that sits at the waist, worn alone or under an open shirt."),
    ("everyday-crew-tee", "تيشيرت رجالي بيسك", "Everyday Crew Tee", "tshirts", "men", 299, 379, "tee", "#f4f1ea", "أوف وايت", "Off-white", "قطن 100%", "100% cotton", TOPS, 30, False,
     "التيشيرت اللي بتلبسه كل يوم: قطن ناعم، رقبة مش بتتمطط، وسعر بيسمح تجيب منه أكتر من لون.", "The tee you reach for daily: soft cotton, a neckline that keeps its shape, priced to buy in more than one colour."),
    ("kids-printed-tee", "تيشيرت أطفال مطبوع", "Kids Printed Tee", "tshirts", "kids", 249, None, "tee", "#e3b23c", "أصفر", "Sun", "قطن 100%", "100% cotton", KID, 22, False,
     "تيشيرت أطفال قطن ناعم على الجلد، طبعة بتستحمل الغسيل المتكرر.", "Soft kids cotton tee with a print that survives repeated washing."),
    ("linen-summer-shirt", "قميص كتان صيفي", "Linen Summer Shirt", "shirts", "men", 899, 1099, "shirt", "#cfc3ad", "بيج كتان", "Flax", "كتان 100%", "100% linen", TOPS, 14, True,
     "قميص كتان خفيف بيتهوي في الحر، قصّة مستقيمة تلبسه مفتوح فوق تيشيرت.", "Lightweight linen that breathes in the heat, cut straight to wear open over a tee."),
    ("classic-oxford-shirt", "قميص أكسفورد كلاسيك", "Classic Oxford Shirt", "shirts", "men", 949, None, "shirt", "#f2efe8", "أبيض", "White", "قطن أكسفورد", "Oxford cotton", TOPS, 16, False,
     "قميص أكسفورد بخامة سميكة شوية وياقة زرار، ينفع مكتب ومناسبة.", "A slightly heavier oxford with a button-down collar, for the office and beyond."),
    ("satin-relaxed-shirt", "قميص ساتان نسائي", "Satin Relaxed Shirt", "shirts", "women", 799, None, "shirt_w", "#7d2f36", "نبيتي", "Burgundy", "ساتان بولي", "Satin blend", TOPS, 13, False,
     "قميص ساتان لامع بشكل هادي، واسع شوية على الجسم وبيلمع في الإضاءة.", "A softly lustrous satin shirt, relaxed through the body."),
    ("striped-poplin-shirt", "قميص مقلم بوبلين", "Striped Poplin Shirt", "shirts", "men", 849, None, "shirt", "#dfe3e6", "مقلم أزرق", "Blue stripe", "بوبلين قطن", "Cotton poplin", TOPS, 15, False,
     "قميص مقلم بخطوط رفيعة، خامة بوبلين مكوية بسهولة.", "Fine-striped poplin shirt that irons flat in seconds."),
    ("linen-shirt-dress", "قميص كتان طويل نسائي", "Linen Shirt Dress", "shirts", "women", 1299, None, "shirt_w", "#b8a48c", "بيج فاتح", "Oat", "كتان مخلوط", "Linen blend", TOPS, 9, True,
     "قميص طويل من الكتان المخلوط بحزام وسط، ينفع شغل وخروجة.", "A long linen-blend shirt dress with a waist belt, office to evening."),
    ("heavyweight-hoodie", "هودي ثقيل بقبعة", "Heavyweight Hoodie", "hoodies", "unisex", 1099, 1299, "hoodie", "#3a3f46", "رمادي فحمي", "Charcoal", "قطن مفرش 400 جرام", "400gsm brushed cotton", TOPS, 17, True,
     "هودي 400 جرام مفرش من جوه، كابوشة مبطنة وجيب كنغر، بيدفى من غير ما يتقل.", "A 400gsm brushed-back hoodie with a lined hood and kangaroo pocket, warm without the bulk."),
    ("zip-up-hoodie", "هودي زيبر", "Zip-Up Hoodie", "hoodies", "men", 1199, None, "ziphoodie", "#55524d", "رمادي", "Grey", "قطن مفرش", "Brushed cotton", TOPS, 14, False,
     "هودي بسحاب كامل، بيتلبس مفتوح فوق تيشيرت أو مقفول لوحده.", "Full-zip hoodie that layers open over a tee or closes on its own."),
    ("cropped-hoodie", "هودي نسائي كروب", "Cropped Hoodie", "hoodies", "women", 899, None, "hoodie_w", "#c9a27a", "كاميل", "Camel", "قطن مفرش خفيف", "Light brushed cotton", TOPS, 11, False,
     "كروب هودي عند الوسط، مناسب مع بنطلون هاي وست.", "Cropped hoodie that lands at the waist, made for high-waist bottoms."),
    ("kids-hoodie", "هودي أطفال", "Kids Hoodie", "hoodies", "kids", 599, None, "hoodie", "#4f6f8f", "أزرق", "Blue", "قطن مفرش", "Brushed cotton", KID, 20, False,
     "هودي أطفال ناعم من جوه، بيتغسل في الغسالة من غير ما يفقد لونه.", "Soft-lined kids hoodie that keeps its colour in the machine."),
    ("oversized-hoodie", "هودي أوفرسايز", "Oversized Hoodie", "hoodies", "unisex", 1249, None, "hoodie", "#8a7f74", "رمادي دافي", "Warm grey", "قطن مفرش", "Brushed cotton", TOPS, 10, False,
     "أوسع من الهودي العادي بدرجة، أكمام أطول وجيب أعمق.", "A size up from a regular hoodie, with longer sleeves and a deeper pocket."),
    ("denim-trucker-jacket", "جاكيت جينز", "Denim Trucker Jacket", "jackets", "unisex", 1599, None, "jacket", "#3f5a74", "أزرق دنم", "Denim blue", "دنم 12 أونصة", "12oz denim", TOPS, 8, True,
     "جاكيت دنم 12 أونصة، بيطلع أحلى مع الوقت ومع كل غسلة.", "A 12oz denim trucker that only looks better with wear and washing."),
    ("bomber-jacket", "جاكيت بومبر", "Bomber Jacket", "jackets", "men", 1899, 2199, "bomber", "#23262b", "أسود", "Black", "بولي مقاوم للمياه", "Water-resistant poly", TOPS, 7, False,
     "بومبر خفيف بيقفل على الجو، أستيك في الأكمام والوسط.", "A light bomber that cuts the wind, ribbed cuffs and hem."),
    ("tailored-blazer", "بليزر نسائي", "Tailored Blazer", "jackets", "women", 1749, None, "blazer", "#4a4038", "بني", "Brown", "خامة صوف مخلوطة", "Wool blend", TOPS, 6, False,
     "بليزر بقصّة مستقيمة وكتف مظبوط، ينفع على قميص أو تيشيرت.", "A straight-cut blazer with a clean shoulder, over a shirt or a tee."),
    ("faux-leather-jacket", "جاكيت جلد صناعي", "Faux Leather Jacket", "jackets", "women", 1999, None, "jacket_w", "#1a1a1c", "أسود", "Black", "جلد صناعي", "Faux leather", TOPS, 5, True,
     "جاكيت جلد صناعي بخامة طرية، سحاب ميتال ومبطن من جوه.", "Soft faux leather with a metal zip and a full lining."),
    ("wide-leg-trousers", "بنطلون قماش واسع", "Wide-Leg Trousers", "pants", "women", 899, None, "pants_w", "#6b6157", "رمادي بني", "Taupe", "بولي مخلوط", "Poly blend", PANTS, 12, False,
     "بنطلون واسع بخصر عالي وكسرة أمامية، بيطول مع الكعب.", "High-waist wide-leg trousers with a front crease, cut long for heels."),
    ("slim-chino", "بنطلون شينو", "Slim Chino", "pants", "men", 749, None, "chino", "#a89272", "بيج", "Khaki", "قطن تويل", "Cotton twill", PANTS, 18, False,
     "شينو قطن تويل بقصّة سليم مش ضيقة، فيه جيوب جانبية مخفية.", "Slim-not-tight cotton twill chinos with hidden side pockets."),
    ("cargo-pants", "بنطلون كارجو", "Cargo Pants", "pants", "men", 949, 1099, "cargo", "#4b4f3f", "زيتي", "Olive", "قطن ريبستوب", "Cotton ripstop", PANTS, 15, False,
     "كارجو ريبستوب بجيوب واسعة وأستيك في الخصر، عملي ومريح.", "Ripstop cargos with roomy pockets and an elastic waist."),
    ("kids-joggers", "بنطلون أطفال جوج", "Kids Joggers", "pants", "kids", 399, None, "pants", "#6d6a63", "رمادي", "Grey", "قطن مخلوط", "Cotton blend", KID, 24, False,
     "جوج أطفال بخصر مطاطي، بيتحرك فيه براحته.", "Kids joggers with an elastic waist, built for running around."),
    ("tapered-joggers", "بنطلون رياضي", "Tapered Joggers", "sportswear", "unisex", 699, None, "pants", "#2f3b3f", "رمادي غامق", "Slate", "قطن بولي", "Cotton poly", TOPS, 16, False,
     "جوج ضيق من تحت، خامة بتشد العرق وبتنشف بسرعة.", "Tapered joggers in a quick-drying sweat-wicking blend."),
    ("slim-fit-jeans", "جينز سليم", "Slim Fit Jeans", "jeans", "men", 1099, None, "jeans", "#2f4257", "أزرق غامق", "Indigo", "دنم 11 أونصة", "11oz denim", PANTS, 14, True,
     "جينز سليم بدنم 11 أونصة، مرن شوية عشان الحرك��.", "Slim jeans in 11oz denim with a touch of stretch for movement."),
    ("mom-fit-jeans", "جينز مام فيت", "Mom Fit Jeans", "jeans", "women", 999, 1199, "jeans_w", "#5b7c9d", "أزرق فاتح", "Light blue", "دنم 100% قطن", "100% cotton denim", PANTS, 13, False,
     "مام فيت بخصر عالي وطرف مشدود، شكل التسعينات.", "High-waist mom jeans with a tapered leg, straight out of the nineties."),
    ("loose-fit-jeans", "جينز واسع", "Loose Fit Jeans", "jeans", "unisex", 1149, None, "jeans", "#3b4a5c", "أزرق متوسط", "Mid blue", "دنم 12 أونصة", "12oz denim", PANTS, 11, False,
     "جينز واسع من الفخذ، بيفضل مظبوط عند الكاحل.", "Loose through the thigh with a clean line to the ankle."),
    ("straight-jeans", "جينز مستقيم", "Straight Jeans", "jeans", "men", 1049, None, "jeans", "#4a5b6d", "أزرق", "Blue", "دنم 12 أونصة", "12oz denim", PANTS, 12, False,
     "قصّة مستقيمة كلاسيك، بتقعد صح على أي مقاس.", "A classic straight leg that sits right at every size."),
    ("performance-leggings", "ليجن رياضي", "Performance Leggings", "sportswear", "women", 649, None, "leggings", "#1c1c1c", "أسود", "Black", "بولي إيلاستين", "Poly elastane", TOPS, 20, True,
     "ليجن بخصر عالي وجيب مخفي، مش شفاف مهما اتحرك.", "High-waist leggings with a hidden pocket that stay opaque through any movement."),
    ("training-tank", "توب رياضي", "Training Tank", "sportswear", "women", 449, None, "tank", "#7a8b6f", "زيتي فاتح", "Sage", "بولي مخلوط", "Poly blend", TOPS, 18, False,
     "توب رياضي بظهر مفتوح، خفيف وبيتهوي.", "An open-back training tank, light and breathable."),
    ("training-shorts", "شورت رياضي", "Training Shorts", "sportswear", "men", 499, None, "shorts", "#2a3138", "رمادي", "Graphite", "بولي ريبستوب", "Poly ripstop", TOPS, 22, False,
     "شورت 7 بوصة ببطانة داخلية وجيب للسكينة.", "7-inch training shorts with a liner and a phone pocket."),
    ("fleece-training-hoodie", "هودي رياضي", "Fleece Training Hoodie", "sportswear", "men", 999, None, "hoodie", "#38414a", "رمادي مزرق", "Blue grey", "قطن مفرش", "Brushed cotton", TOPS, 12, False,
     "هودي رياضي بخامة مفرش، بيتلبس قبل وبعد التمرين.", "A brushed fleece hoodie for before and after training."),
    ("cotton-cap", "كاب قطن", "Cotton Cap", "accessories", "unisex", 249, None, "cap", "#23262b", "أسود", "Black", "قطن تويل", "Cotton twill", ONE, 30, False,
     "كاب قطن بقفل معدني في الضهر، مقاسه بيتظبط.", "A cotton cap with an adjustable metal clasp."),
    ("canvas-tote", "شنطة كتف كانفس", "Canvas Tote", "accessories", "unisex", 399, None, "tote", "#c4b39a", "بيج", "Natural", "كانفس 12 أونصة", "12oz canvas", ONE, 25, False,
     "توت كانفس سميك بيشيل لابتوب 14 بوصة.", "A heavy canvas tote that swallows a 14-inch laptop."),
    ("leather-belt", "حزام جلد", "Leather Belt", "accessories", "men", 549, None, "belt", "#3a2a20", "بني غامق", "Dark brown", "جلد طبيعي", "Full-grain leather", ONE, 20, False,
     "حزام جلد طبيعي بإبزيم مطفي، بيدوم سنين.", "Full-grain leather with a matte buckle, built to last years."),
    ("wool-scarf", "سكارف صوف", "Wool Scarf", "accessories", "unisex", 449, 549, "scarf", "#7d3a34", "نبيتي", "Burgundy", "صوف مخلوط", "Wool blend", ONE, 16, False,
     "سكارف صوف ناعم مش بيحرش، طويل كفاية يتلف مرتين.", "A soft non-itch wool scarf, long enough to wrap twice."),
    ("silk-scarf", "سكارف حرير", "Silk Scarf", "accessories", "women", 499, None, "scarf", "#9c6b4f", "كاراميل", "Caramel", "حرير مخلوط", "Silk blend", ONE, 14, False,
     "سكارف حرير خفيف، ينفع على الرقبة أو على شنطة.", "A light silk scarf for the neck or a bag handle."),
    ("beanie", "طاقية بيفي", "Beanie", "accessories", "unisex", 199, None, "cap", "#6b4b3a", "بني", "Brown", "صوف أكريليك", "Acrylic knit", ONE, 28, False,
     "طاقية تريكو بمطاط، مقاس واحد يلبس الكل.", "Ribbed knit beanie, one size fits most."),
]

REVIEWS = {
    "essential-cotton-tee": [("أحمد سامي", 5, "القطن حقيقي وتقيل، مش بيفتح من تحت بعد الغسيل."), ("Mariam H.", 4, "مقاسه مظبوط، بس كنت أتمنى الألوان أكتر.")],
    "heavyweight-hoodie": [("يوسف عادل", 5, "أتقل من المتوقع بالخير، دافي جدًا وشكله شيك."), ("Nour", 5, "طلبت مقاسي وطلع مظبوط، الخامة ممتازة."), ("كريم", 4, "الجيب الكبير مريح، بس اللون أغمق شوية من الصورة.")],
    "denim-trucker-jacket": [("Omar T.", 5, "الدنم سميك وبيتحسن مع الوقت."), ("حسام", 4, "الطول مناسب، بس الأكمام طويلة شوية.")],
    "linen-summer-shirt": [("مصطفى", 5, "كتان خفيف فعلاً، مريح في الحر."), ("Ali", 4, "بيكرمش بسرعة زي أي كتان، بس ده طبيعي.")],
    "slim-fit-jeans": [("محمود ع.", 5, "مرن ومريح، مش ضيق على الرجل."), ("Tarek", 4, "اللون جميل، الطول محتاج تقصير بسيط.")],
    "performance-leggings": [("Sara", 5, "مش شفاف خالص وماسك كويس."), ("منة", 5, "الخصر العالي مريح جدًا في التمرين.")],
    "pique-polo-tee": [("هشام", 4, "الياقة ثابتة والخامة بتتهوي.")],
    "mom-fit-jeans": [("Dina", 5, "القصّة تحفة، بيلبس مع أي حاجة.")],
    "canvas-tote": [("Rania", 5, "شايلة اللابتوب والكتب من غير ما تتني.")],
    "wool-scarf": [("عمرو", 4, "دافي ومش بيحرش، لونه غامق حلو.")],
    "cotton-cap": [("زياد", 4, "مقاسه بيتظبط وخامة نضيفة.")],
    "training-shorts": [("Kareem", 5, "خفيف وبينشف بسرعة، الجيب الداخلي مفيد.")],
}

CAT_IMG = {
    "tshirts": ("tee", "#2a2622"),
    "shirts": ("shirt", "#cfc3ad"),
    "hoodies": ("hoodie", "#3a3f46"),
    "jackets": ("jacket", "#3f5a74"),
    "pants": ("pants", "#6b6157"),
    "jeans": ("jeans", "#2f4257"),
    "sportswear": ("leggings", "#1c1c1c"),
    "accessories": ("cap", "#23262b"),
}

products = []
image_spec = []

for (slug, ar, en, cat, gender, price, compare, kind, colour, car, cen, mar, men_, sizes, stock, featured, dar, den) in P:
    img = "images/products/%s.jpg" % slug
    products.append({
        "slug": slug, "name_ar": ar, "name_en": en, "category": cat, "gender": gender,
        "price": price, "compare_price": compare, "colour_hex": colour,
        "colour_ar": car, "colour_en": cen, "material_ar": mar, "material_en": men_,
        "sizes": sizes, "stock": stock, "featured": featured,
        "description_ar": dar, "description_en": den, "image": img,
        "reviews": [{"name": n, "rating": r, "comment": c} for (n, r, c) in REVIEWS.get(slug, [])],
    })
    image_spec.append({"kind": kind, "colour": colour, "label": en.upper(), "out": "public/" + img})

categories = []
for (slug, ar, en, dar, den, kind, colour) in CATS:
    categories.append({
        "slug": slug, "name_ar": ar, "name_en": en,
        "description_ar": dar, "description_en": den,
        "image": "images/categories/%s.jpg" % slug,
    })
    image_spec.append({"kind": kind, "colour": colour, "label": "", "out": "public/images/categories/%s.jpg" % slug})

os.makedirs("database/data", exist_ok=True)
json.dump({"categories": categories, "products": products}, open("database/data/catalog.json", "w", encoding="utf-8"), ensure_ascii=False, indent=2)
json.dump(image_spec, open("/tmp/image_spec.json", "w", encoding="utf-8"), ensure_ascii=False)
print("products:", len(products), "categories:", len(categories), "images:", len(image_spec))

"""Build the private photo sheet: python -m pip install Pillow pillow-heif"""
from pathlib import Path
import math
import json
import random
from PIL import Image, ImageOps
from pillow_heif import register_heif_opener

register_heif_opener()
root = Path(__file__).resolve().parents[1]
files = sorted(p for p in (root / "Asset_First").rglob("*")
               if p.suffix.lower() in {".jpg", ".jpeg", ".png", ".webp", ".heic"})
if not files:
    raise SystemExit("Asset_First does not contain photos")
random.Random(17).shuffle(files)
columns = math.ceil(math.sqrt(len(files)))
rows = math.ceil(len(files) / columns)
size = 240
atlas = Image.new("RGB", (columns * size, rows * size))
for index, path in enumerate(files):
    with Image.open(path) as photo:
        photo.draft("RGB", (800, 800))
        tile = ImageOps.fit(ImageOps.exif_transpose(photo).convert("RGB"), (size, size))
        atlas.paste(tile, (index % columns * size, index // columns * size))
folder = root / "storage/app/private/story"
folder.mkdir(exist_ok=True, parents=True)
atlas.save(folder / "album.webp", quality=83)
(folder / "album.json").write_text(json.dumps(dict(count=len(files), columns=columns, rows=rows)))
print(f"{len(files)} photos, {columns} x {rows} tiles")

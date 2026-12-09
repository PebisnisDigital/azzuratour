"""Build deterministic lightweight brochure variants, retain original assets."""
from pathlib import Path
from PIL import Image
import json
p=Path("public/images")
rows=[]
for name in ("nisfu-syaban","itikaf-tanah-suci","garuda-november"):
    original=p/(name+".webp")
    target=p/(name+"-640.webp")
    with Image.open(original) as im:
        assert im.width>640, original
        width,height=im.size
        assert width>640 and height>0, (name,im.size)
        im=im.convert("RGB").resize((640,round(height*640/width)),Image.Resampling.LANCZOS)
        im.save(target,"WEBP",quality=86,method=6)
    assert target.stat().st_size < original.stat().st_size*.8, name
    rows.append({"asset":name,"original":original.stat().st_size,"variant":target.stat().st_size})
print("OPTIMIZE_ASSETS "+json.dumps(rows),flush=True)

"""Verify approved transparent asset, shared branding and fallback paths."""
from pathlib import Path
from PIL import Image
import hashlib
p=Path('public/images/azzura-logo-transparent-v1.webp')
assert hashlib.sha256(p.read_bytes()).hexdigest()=='b00ba6dc8ced7035897de915fbdf360ff3a956cd4b57ec54b2ba6ffde838fab9'
with Image.open(p) as im:
    assert im.size==(240,144) and im.mode=='RGBA'
    assert im.getchannel('A').getextrema()==(0,255)
for path in ['home.blade.php','partials/public-header.blade.php','partials/public-footer.blade.php']:
    assert 'AzzuraSite::logo()' in (Path('resources/views')/path).read_text()
print('LOGO_ASSET_PASS exact WebP checksum, transparent alpha and shared logo',flush=True)

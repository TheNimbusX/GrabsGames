"""Pictures for the site's letters: headers, game cards, button caps and social icons.

    python tools/mail_art.py            writes frontend/public/media/mail/*

Mail clients know no clip-path, skew or web fonts, so everything slanted is drawn here once with the
site's own art and saved at double size. Needs Google Chrome and Pillow.
"""
import json
import os
import subprocess
import sys
import tempfile
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / 'frontend/public/media/mail'
ART = ROOT / 'backend/storage/app/public/games'
HERO = ROOT / 'frontend/public/media/hero'
LOGO = ROOT / 'frontend/public/media/studio/logo-light.png'
ICONS = ROOT / 'frontend/node_modules/@iconify-json'
CHROME = os.environ.get('CHROME', r'C:\Program Files\Google\Chrome\Application\chrome.exe')

INK, INK2, NIGHT, BLACK = '#0f101c', '#150a1c', '#191a33', '#07070e'
MAGENTA, GOLD, CORAL, CREAM = '#d03791', '#ffcf4d', '#ff6a3d', '#f6f2e8'

BASE = '*{margin:0;padding:0;box-sizing:border-box}html,body{background:transparent;overflow:hidden}.a{position:absolute}'


def shot(name: str, w: int, h: int, body: str, css: str = '') -> Image.Image:
    """Render an HTML fragment at double size and return it as an image."""
    with tempfile.TemporaryDirectory() as tmp:
        page, png = Path(tmp) / 'p.html', Path(tmp) / 'p.png'
        page.write_text(f'<!doctype html><meta charset="utf-8"><style>{BASE}{css}</style>{body}', encoding='utf-8')
        subprocess.run([CHROME, '--headless=new', '--disable-gpu', '--hide-scrollbars', '--no-first-run',
                        '--allow-file-access-from-files', '--force-device-scale-factor=2',
                        '--default-background-color=00000000', f'--user-data-dir={tmp}/u',
                        f'--window-size={max(w, 500)},{h + 200}', f'--screenshot={png}', page.as_uri()],
                       check=True, capture_output=True, timeout=60)
        return Image.open(png).convert('RGBA').crop((0, 0, w * 2, h * 2))


def jpg(image: Image.Image, name: str, quality: int = 84) -> None:
    flat = Image.new('RGB', image.size, INK)
    flat.paste(image, (0, 0), image)
    flat.save(OUT / name, quality=quality, optimize=True, progressive=True)


# Bottom of every header: a slanted cut into the letter's background with two hard stripes.
def cut(first: str, second: str) -> str:
    return f'''
    <svg class="a" style="left:0;top:0" width="640" height="320" viewBox="0 0 640 320">
      <polygon points="0,262 640,296 640,320 0,320" fill="{BLACK}"/>
      <polygon points="0,266 640,300 640,320 0,320" fill="{first}"/>
      <polygon points="0,276 640,305 640,320 0,320" fill="{second}"/>
      <polygon points="0,281 640,310 640,320 0,320" fill="{INK}"/>
    </svg>'''


RAYS = '''<div class="a" style="inset:-200px;opacity:.5;mix-blend-mode:screen;
  background:repeating-conic-gradient(from 7deg at 62% 58%, rgba(255,207,77,.20) 0 1.1deg, transparent 1.1deg 5deg,
  rgba(255,255,255,.12) 5deg 5.6deg, transparent 5.6deg 13deg);
  -webkit-mask:radial-gradient(circle at 62% 58%, transparent 22%, #000 60%)"></div>'''

PLATE = f'''<div class="a" style="left:26px;bottom:18px;transform:skewX(-8deg);background:{INK};border:3px solid {BLACK};
  box-shadow:6px 6px 0 {{shadow}};padding:10px 20px 10px 18px">
  <img src="{LOGO.as_uri()}" style="display:block;height:62px;transform:skewX(8deg)"></div>'''


def headers() -> None:
    owhap, games = (HERO / 'owhap.webp').as_uri(), (HERO / 'olympus-games.webp').as_uri()
    frame = 'position:relative;width:640px;height:320px;overflow:hidden;background:' + INK

    # Both games meet on a slanted split, like a versus screen.
    jpg(shot('studio', 640, 320, f'''<div style="{frame}">
      <div class="a" style="inset:0;background:url({owhap}) -306px -34px/ 780px auto"></div>
      {RAYS}
      <div class="a" style="inset:0;clip-path:polygon(376px 0,640px 0,640px 320px,300px 320px);background:{BLACK}"></div>
      <div class="a" style="inset:0;clip-path:polygon(380px 0,640px 0,640px 320px,304px 320px);background:{GOLD}"></div>
      <div class="a" style="inset:0;clip-path:polygon(387px 0,640px 0,640px 320px,311px 320px);background:{MAGENTA}"></div>
      <div class="a" style="inset:0;clip-path:polygon(392px 0,640px 0,640px 320px,316px 320px);background:{BLACK}"></div>
      <div class="a" style="inset:0;clip-path:polygon(396px 0,640px 0,640px 320px,320px 320px);
        background:url({games}) -26px -14px/ 1010px auto"></div>
      {cut(MAGENTA, GOLD)}
      {PLATE.format(shadow=MAGENTA)}
    </div>'''), 'header-studio.jpg')

    jpg(shot('night', 640, 320, f'''<div style="{frame}">
      <div class="a" style="inset:0;background:url({owhap}) -40px -34px/ 720px auto"></div>
      <div class="a" style="inset:0;background:linear-gradient(90deg,rgba(15,16,28,.72),transparent 62%)"></div>
      {RAYS}
      <img class="a" src="{(ART / 'owhap/logo.png').as_uri()}" style="left:28px;top:58px;width:318px;filter:drop-shadow(0 4px 0 {BLACK})">
      {cut(MAGENTA, GOLD)}
    </div>'''), 'header-night.jpg')

    jpg(shot('games', 640, 320, f'''<div style="{frame}">
      <div class="a" style="inset:0;background:url({games}) -72px 0/ 936px auto"></div>
      {cut(CORAL, '#ffcf74')}
      <img class="a" src="{(ART / 'olympus-games/logo.png').as_uri()}" style="left:18px;top:196px;width:204px;filter:drop-shadow(4px 5px 0 rgba(28,16,32,.85))">
    </div>'''), 'header-games.jpg')


def cards() -> None:
    frame = f'position:relative;width:280px;height:158px;overflow:hidden;border:3px solid {BLACK}'
    owhap, games = (HERO / 'owhap.webp').as_uri(), (HERO / 'olympus-games.webp').as_uri()
    jpg(shot('card-night', 280, 158, f'''<div style="{frame};background:url({owhap}) -96px -26px/ 390px auto">
      <div class="a" style="inset:0;background:linear-gradient(0deg,rgba(15,16,28,.88),transparent 72%)"></div>
      <img class="a" src="{(ART / 'owhap/logo.png').as_uri()}" style="left:14px;bottom:10px;width:172px"></div>'''), 'card-olympus-we-have-a-problem.jpg')
    jpg(shot('card-games', 280, 158, f'''<div style="{frame};background:url({games}) -112px -2px/ 500px auto">
      <img class="a" src="{(ART / 'olympus-games/logo.png').as_uri()}" style="left:70px;bottom:5px;width:132px"></div>'''), 'card-olympus-games.jpg')


def buttons() -> None:
    """The slanted button in two end caps; the middle is plain cells of the letter, as wide as the text."""
    for name, fill, shadow in (('night', MAGENTA, GOLD), ('games', CORAL, '#ffcf74')):
        image = shot(name, 220, 61, f'''<div class="a" style="left:4px;top:0;width:200px;height:56px;background:{fill};
          border:3px solid {BLACK};box-shadow:5px 5px 0 {shadow};transform:skewX(-8deg)"></div>''')
        image.crop((0, 0, 48, 122)).save(OUT / f'btn-{name}-l.png', optimize=True)
        image.crop((2 * 188, 0, 2 * 214, 122)).save(OUT / f'btn-{name}-r.png', optimize=True)


def divider() -> None:
    jpg(shot('cut', 640, 26, f'''<svg width="640" height="26"><rect width="640" height="26" fill="{INK}"/>
      <polygon points="0,18 640,0 640,26 0,26" fill="#353587"/><polygon points="0,20 640,2 640,26 0,26" fill="{INK2}"/></svg>'''), 'cut.jpg', 92)


SOCIALS = {'steam': 'steam', 'itch': 'itchdotio', 'discord': 'discord', 'youtube': 'youtube', 'tiktok': 'tiktok',
           'instagram': 'instagram', 'x': 'x', 'reddit': 'reddit', 'telegram': 'telegram', 'bluesky': 'bluesky'}


def socials() -> None:
    simple = json.loads((ICONS / 'simple-icons/icons.json').read_text(encoding='utf-8'))
    lucide = json.loads((ICONS / 'lucide/icons.json').read_text(encoding='utf-8'))
    sources = {k: simple['icons'][v]['body'] for k, v in SOCIALS.items()} | {'other': lucide['icons']['link']['body']}
    row = ''.join(f'''<div class="a" style="left:{i * 60 + 4}px;top:2px;width:36px;height:36px;transform:skewX(-8deg);background:{NIGHT};
      border:2px solid #353587;display:flex;align-items:center;justify-content:center;color:{CREAM}">
      <svg width="17" height="17" viewBox="0 0 24 24" style="transform:skewX(8deg)">{body}</svg></div>''' for i, body in enumerate(sources.values()))
    sheet = shot('socials', len(sources) * 60, 40, row)
    for i, key in enumerate(sources):
        sheet.crop((i * 120, 0, i * 120 + 88, 80)).save(OUT / f'social-{key}.png', optimize=True)


if __name__ == '__main__':
    OUT.mkdir(parents=True, exist_ok=True)
    jobs = {'headers': headers, 'cards': cards, 'buttons': buttons, 'divider': divider, 'socials': socials}
    chosen = sys.argv[1:] or list(jobs)
    with ThreadPoolExecutor(3) as pool:
        for job in [pool.submit(jobs[name]) for name in chosen]:
            job.result()
    for file in sorted(OUT.glob('*.*')):
        print(f'{file.stat().st_size // 1024:>5} KB  {file.name}')

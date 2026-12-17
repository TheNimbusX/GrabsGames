"""Copy and convert art from the two game repositories into the site.

Reads only from the game folders. Writes:
  frontend/public/media/...          design assets (studio logo, parallax layers, share image)
  backend/storage/app/public/...     content the admin panel can replace (game art, loops, press kits, founder photo)

Run: python tools/import_assets.py [--skip-video]
"""

from __future__ import annotations

import shutil
import subprocess
import sys
import zipfile
from pathlib import Path

from PIL import Image

ROOT = Path(__file__).resolve().parent.parent
OWHAP_SRC = Path(r"C:\Users\d.grab\Desktop\the-game-td-train")
OG_SRC = Path(r"C:\Users\d.grab\Desktop\Myth Happens")

PUBLIC = ROOT / "frontend" / "public" / "media"
STORAGE = ROOT / "backend" / "storage" / "app" / "public"

SKIP_VIDEO = "--skip-video" in sys.argv


def out(path: Path) -> Path:
    path.parent.mkdir(parents=True, exist_ok=True)
    return path


def webp(src: Path, dst: Path, width: int | None = None, quality: int = 86, pixel: bool = False, lossless: bool = False) -> None:
    im = Image.open(src)
    im = im.convert("RGBA" if im.mode in ("RGBA", "LA", "P") else "RGB")
    if width and im.width != width:
        h = round(im.height * width / im.width)
        im = im.resize((width, h), Image.NEAREST if pixel else Image.LANCZOS)
    im.save(out(dst), "WEBP", quality=quality, lossless=lossless, method=6)
    print("img ", dst.relative_to(ROOT))


def png(src: Path, dst: Path, width: int | None = None) -> None:
    im = Image.open(src).convert("RGBA")
    if width and im.width > width:
        im = im.resize((width, round(im.height * width / im.width)), Image.LANCZOS)
    im.save(out(dst), "PNG", optimize=True)
    print("png ", dst.relative_to(ROOT))


def clip(src: Path, dst: Path, start: float, length: float = 6.0, width: int = 960, crf: int = 29) -> None:
    if SKIP_VIDEO and dst.exists():
        return
    out(dst)
    vf = f"scale={width}:-2:flags=area,fps=30"
    subprocess.run([
        "ffmpeg", "-y", "-loglevel", "error", "-ss", str(start), "-t", str(length), "-i", str(src),
        "-vf", vf, "-c:v", "libx264", "-preset", "slow", "-crf", str(crf), "-pix_fmt", "yuv420p",
        "-an", "-movflags", "+faststart", str(dst),
    ], check=True)
    poster = dst.with_suffix(".jpg")
    subprocess.run(["ffmpeg", "-y", "-loglevel", "error", "-i", str(dst), "-frames:v", "1", "-q:v", "4", str(poster)], check=True)
    webp(poster, dst.with_name(dst.stem + "-poster.webp"), quality=80)
    poster.unlink()
    print("vid ", dst.relative_to(ROOT), f"{dst.stat().st_size // 1024} KB")


def press_kit(name: str, files: list[tuple[Path, str]]) -> None:
    dst = out(STORAGE / "games" / name / "presskit.zip")
    with zipfile.ZipFile(dst, "w", zipfile.ZIP_DEFLATED) as z:
        for src, arc in files:
            if src.exists():
                z.write(src, arc)
    print("zip ", dst.relative_to(ROOT), f"{dst.stat().st_size // 1024} KB")


# ---------------------------------------------------------------- studio
def favicons(logo: Path) -> None:
    """Icons with only the hand from the studio logo (no lettering), cream on ink.
    Small sizes get thicker lines so the hand still reads at 16-48 px."""
    from PIL import ImageFilter

    src = Image.open(logo).convert("RGBA")
    hand = src.crop((622, 0, 1072, src.height))  # the hand sits right of the lettering
    hand = hand.crop(hand.getbbox())
    hand.save(out(ROOT / "tools" / "src" / "studio_hand.png"))

    def icon(size: int, pad: float, thicken: int) -> Image.Image:
        h = hand
        if thicken:
            alpha = h.split()[3].filter(ImageFilter.MaxFilter(thicken))
            h = Image.merge("RGBA", (*Image.new("RGB", h.size, (246, 242, 232)).split(), alpha))
        box = int(size * (1 - 2 * pad))
        k = box / max(h.size)
        h = h.resize((max(1, round(h.width * k)), max(1, round(h.height * k))), Image.LANCZOS)
        bg = Image.new("RGBA", (size, size), (21, 10, 28, 255))
        bg.alpha_composite(h, ((size - h.width) // 2, (size - h.height) // 2))
        return bg

    pub = ROOT / "frontend" / "public"
    icon(48, 0.1, 13).save(out(pub / "favicon.png"))
    icon(180, 0.16, 5).save(pub / "apple-touch-icon.png")
    icon(512, 0.16, 3).save(pub / "icon-512.png")
    icon(256, 0.08, 11).save(pub / "favicon.ico", sizes=[(16, 16), (32, 32), (48, 48)])
    print("ico  favicon.ico, favicon.png, apple-touch-icon.png, icon-512.png")


def studio() -> None:
    s = OWHAP_SRC / "Marketing" / "Studio"
    png(s / "grabs_games_logo_light_glow.png", PUBLIC / "studio" / "logo-glow.png", 900)
    png(s / "grabs_games_logo_light.png", PUBLIC / "studio" / "logo-light.png", 600)
    favicons(s / "grabs_games_logo_light.png")
    webp(OWHAP_SRC / "Marketing" / "Pitch" / "portrait_denis.png", STORAGE / "studio" / "founder.webp", 900)


# ---------------------------------------------------------------- Olympus, We Have A Problem
def owhap() -> None:
    g = STORAGE / "games" / "owhap"
    # The flat art layer of the Steam capsule PSD: the whole picture without the logo and without
    # the cut-out parallax layers (those have seams). Upscaled x2 with nearest neighbour to keep pixels sharp.
    flat = OWHAP_SRC / "Marketing" / "Steam" / "PSD_work" / "main_capsule__Слой 1.png"
    composite = ROOT / "tools" / "src" / "owhap_keyart_2464.png"
    art = Image.open(flat).convert("RGB")
    art.resize((art.width * 2, art.height * 2), Image.NEAREST).save(composite)
    webp(composite, PUBLIC / "hero" / "owhap.webp", 2464, quality=90)
    webp(composite, g / "hero.webp", 2464, quality=88)
    webp(composite, g / "cover.webp", 1232, quality=86)
    png(ROOT / "tools" / "src" / "owhap_logo_cut.png", g / "logo.png", 1200)

    shots = OWHAP_SRC / "Marketing" / "Steam" / "Screenshots" / "10-12-26-en"
    order = [3, 7, 9, 13, 4, 8, 12, 11, 6, 10, 5, 14]
    for i, n in enumerate(order, 1):
        webp(shots / f"{n}.png", g / "shots" / f"{i:02d}.webp", quality=88)
    webp(shots / "10.png", g / "features" / "constellations.webp", 1280)

    if not SKIP_VIDEO or not (g / "video").exists():
        broll = OWHAP_SRC / "Marketing" / "BRoll_2026-12-10"
        for src, name, start in [
            ("01_a1_horde_wide.mp4", "horde", 2.0),
            ("02_a1_gods_close.mp4", "gods", 2.0),
            ("06_wrath_zeus.mp4", "wrath-zeus", 2.5),
            ("07_wrath_poseidon.mp4", "wrath-poseidon", 2.5),
            ("17_boss_kronos.mp4", "kronos", 2.0),
            ("18_weather_storm.mp4", "storm", 2.0),
        ]:
            clip(broll / src, g / "video" / f"{name}.mp4", start, 7.0)

    press_kit("owhap", [
        (ROOT / "tools" / "src" / "owhap_logo_cut.png", "logo/olympus-we-have-a-problem-logo.png"),
        (composite, "key-art/key-art-2464x1412.png"),
        *[(shots / f"{n}.png", f"screenshots/{i:02d}.png") for i, n in enumerate(order, 1)],
        (OWHAP_SRC / "Marketing" / "Studio" / "grabs_games_logo_light_glow.png", "studio/grabs-games-logo-light.png"),
        (OWHAP_SRC / "Marketing" / "Studio" / "grabs_games_logo_dark.png", "studio/grabs-games-logo-dark.png"),
    ])


# ---------------------------------------------------------------- Olympus Games
def olympus_games() -> None:
    g = STORAGE / "games" / "olympus-games"
    steam = OG_SRC / "Marketing" / "Steam" / "PNG"
    ui = OG_SRC / "ui_mockups"
    png(steam / "Library" / "Logo_1280x488.png", g / "logo.png", 1280)
    plate = OG_SRC / "Marketing" / "Steam" / "Source" / "Plates" / "Hero.png"
    webp(plate, g / "hero.webp", 2560, quality=86)
    webp(plate, g / "cover.webp", 1600, quality=86)
    webp(plate, PUBLIC / "hero" / "olympus-games.webp", 2560, quality=86)

    shots = [
        ui / "menu" / "lobby_play" / "Menu-2A.png",
        ui / "storm" / "game_strike.png",
        ui / "chariots" / "Windows_track4.jpg",
        ui / "glass_bridge" / "Athena_Unity.jpg",
        ui / "cyclops" / "Saddle_Chase.jpg",
        ui / "big_olive" / "Large_Goal.jpg",
        ui / "icarus" / "Icarus_ClearStart.jpg",
        ui / "towers" / "UnityForge.jpg",
        ui / "race" / "race_play.png",
        ui / "shop" / "shop_glow.png",
    ]
    for i, s in enumerate(shots, 1):
        webp(s, g / "shots" / f"{i:02d}.webp", 1920, quality=86)

    disciplines = {
        "cheese": ui / "intro_names" / "raw" / "cheese_cut_en.png",
        "medusa": ui / "intro_names" / "raw" / "medusa_cut_en.png",
        "storm": ui / "storm" / "game_strike.png",
        "race": ui / "intro_names" / "raw" / "race_cut_en.png",
        "chariots": ui / "chariots" / "Windows_track4.jpg",
        "cyclops": ui / "cyclops" / "Saddle_Chase.jpg",
        "bridge": ui / "glass_bridge" / "Athena_Unity.jpg",
        "olive": ui / "big_olive" / "Large_Goal.jpg",
        "icarus": ui / "icarus" / "Icarus_ClearStart.jpg",
        "towers": ui / "towers" / "UnityForge.jpg",
        "shootout": ui / "cloud_bow" / "Preview1.png",
        "arena": ui / "intro_names" / "raw" / "arena_cut_en.png",
        "prometheus": ui / "prometheus" / "Cup_04B.png",
        "atlas": ui / "atlas_final" / "Gold.png",
    }
    for key, src in disciplines.items():
        webp(src, g / "disciplines" / f"{key}.webp", 800, quality=82)

    webp(ui / "shop" / "shop_glow.png", g / "features" / "shop.webp", 1280)
    webp(ui / "signup" / "signup_2_stall.png", g / "features" / "signup.webp", 1280)

    if not SKIP_VIDEO or not (g / "video").exists():
        for src, name, start in [
            (ui / "menu" / "menu_unity.mp4", "menu", 1.0),
            (ui / "cloud_bow" / "SkyShootout.mp4", "shootout", 12.0),
            (ui / "glass_bridge" / "Bridge_Unity.mp4", "bridge", 8.0),
            (ui / "icarus" / "Icarus_Unity.mp4", "icarus", 3.0),
            (ui / "big_olive" / "Olive_Unity.mp4", "olive", 30.0),
            (ui / "dish" / "dish_round.mp4", "cheese", 20.0),
        ]:
            clip(src, g / "video" / f"{name}.mp4", start, 7.0)

    press_kit("olympus-games", [
        (steam / "Library" / "Logo_1280x488.png", "logo/olympus-games-logo.png"),
        (steam / "Library" / "Hero_3840x1240.png", "key-art/hero-3840x1240.png"),
        (steam / "Store" / "Header_920x430.png", "key-art/header-920x430.png"),
        *[(s, f"screenshots/{i:02d}{s.suffix}") for i, s in enumerate(shots, 1)],
        (OWHAP_SRC / "Marketing" / "Studio" / "grabs_games_logo_light_glow.png", "studio/grabs-games-logo-light.png"),
    ])


def share_image() -> None:
    """1200x630 default social preview: the night key art with the studio logo."""
    base = Image.open(ROOT / "tools" / "src" / "owhap_keyart_2464.png").convert("RGBA")
    base = base.resize((1200, round(base.height * 1200 / base.width)), Image.LANCZOS)
    top = (base.height - 630) // 2
    base = base.crop((0, top, 1200, top + 630))
    shade = Image.new("RGBA", base.size, (15, 16, 28, 120))
    base.alpha_composite(shade)
    logo = Image.open(OWHAP_SRC / "Marketing" / "Studio" / "grabs_games_logo_light_glow.png").convert("RGBA")
    logo = logo.resize((560, round(logo.height * 560 / logo.width)), Image.LANCZOS)
    base.alpha_composite(logo, ((1200 - logo.width) // 2, (630 - logo.height) // 2))
    base.convert("RGB").save(out(PUBLIC / "share" / "default.jpg"), quality=88)
    print("img ", "share/default.jpg")


if __name__ == "__main__":
    studio()
    owhap()
    olympus_games()
    share_image()
    print("done")

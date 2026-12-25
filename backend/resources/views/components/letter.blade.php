{{--
    The one template of every letter from the site. Usage:

    <x-letter theme="studio|night|games" :preheader="..." :kicker="..." :title="..." :unsubscribe="$url" :games="true">
        <x-letter.text>...</x-letter.text>
        <x-letter.button :url="$url">...</x-letter.button>
    </x-letter>

    Tables and inline styles on purpose: Gmail, Outlook and Yandex drop most of modern CSS.
--}}
@props(['theme' => 'studio', 'preheader' => null, 'kicker' => null, 'title' => null, 'games' => true, 'unsubscribe' => null, 'reason' => null])
@php
    use App\Support\Letter;
    $t = Letter::theme($theme);
    $display = "Unbounded,'Arial Black',Arial,sans-serif";
    $sans = "Manrope,'Segoe UI',Roboto,Helvetica,Arial,sans-serif";
    $cards = $games ? Letter::games() : [];
    $socials = Letter::socials();
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="dark">
<meta name="supported-color-schemes" content="dark">
<meta name="x-apple-disable-message-reformatting">
<meta name="format-detection" content="telephone=no,date=no,address=no,email=no">
<title>{{ $title }}</title>
<style>
@@font-face{font-family:Unbounded;font-weight:200 900;src:url({{ Letter::art('fonts/unbounded-latin.woff2') }}) format('woff2')}
@@font-face{font-family:Unbounded;font-weight:200 900;src:url({{ Letter::art('fonts/unbounded-cyrillic.woff2') }}) format('woff2');unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}
@@font-face{font-family:Manrope;font-weight:200 800;src:url({{ Letter::art('fonts/manrope-latin.woff2') }}) format('woff2')}
@@font-face{font-family:Manrope;font-weight:200 800;src:url({{ Letter::art('fonts/manrope-cyrillic.woff2') }}) format('woff2');unicode-range:U+0301,U+0400-045F,U+0490-0491,U+04B0-04B1,U+2116}
</style>
<style>
:root{color-scheme:dark;supported-color-schemes:dark}
body{margin:0;padding:0;width:100%!important;-webkit-text-size-adjust:100%}
table{border-collapse:separate;border-spacing:0}
img{border:0;display:block}
a{color:#ffcf4d}
/* Gmail on iPhone flips colours in dark mode; the blend pair turns the text back to light. Harmless elsewhere. */
u + .body .blend-screen{background:#000;mix-blend-mode:screen}
u + .body .blend-difference{background:#000;mix-blend-mode:difference}
@@media only screen and (max-width:639px){
.wide{width:100%!important}
.fluid{width:100%!important;height:auto!important}
.pad{padding-left:22px!important;padding-right:22px!important}
.title{font-size:25px!important;line-height:30px!important}
.card{display:block!important;width:100%!important;padding:0 0 26px 0!important}
.gap{display:none!important}
}
</style>
</head>
<body class="body" style="margin:0;padding:0;background-color:#07070e;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;color:#07070e;font-size:1px;line-height:1px;">{{ $preheader ?? $title }}{!! str_repeat('&#847;&zwnj;&nbsp;', 60) !!}</div>
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" bgcolor="#07070e" style="background-color:#07070e;background-image:linear-gradient(#07070e,#07070e);">
<tr><td align="center">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" class="wide" width="640" bgcolor="#0f101c" style="width:640px;max-width:640px;background-color:#0f101c;background-image:linear-gradient(#0f101c,#0f101c);">
<tr><td>
<a href="{{ Letter::site() ?: '/' }}" style="text-decoration:none;color:#f6f2e8;font-family:{{ $display }};font-size:22px;"><img class="fluid" src="{{ Letter::art("header-{$t['header']}.jpg") }}" width="640" height="320" alt="Grab's Games" style="width:640px;height:320px;max-width:100%;"></a>
</td></tr>
<tr><td class="pad" style="padding:22px 44px 26px 44px;">
@if ($kicker)
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:14px;"><tr>
<td width="34" style="padding-right:12px;"><div style="height:3px;line-height:3px;font-size:0;background-color:{{ $t['accent'] }};background-image:linear-gradient({{ $t['accent'] }},{{ $t['accent'] }});">&nbsp;</div></td>
<td><div class="blend-screen"><div class="blend-difference" style="font-family:'JetBrains Mono',Consolas,'Courier New',monospace;font-size:12px;line-height:18px;letter-spacing:2px;text-transform:uppercase;color:{{ $t['accent2'] }};">{{ $kicker }}</div></div></td>
</tr></table>
@endif
@if ($title)
<div class="blend-screen"><div class="blend-difference">
<h1 class="title" style="margin:0 0 18px 0;font-family:{{ $display }};font-weight:800;font-size:33px;line-height:39px;letter-spacing:-0.6px;text-transform:uppercase;color:#f6f2e8;">{{ $title }}</h1>
</div></div>
@endif
{{ $slot }}
</td></tr>
@if ($cards)
<tr><td style="font-size:0;line-height:0;"><img class="fluid" src="{{ Letter::art('cut.jpg') }}" width="640" height="26" alt="" style="width:640px;height:26px;max-width:100%;"></td></tr>
<tr><td class="pad" bgcolor="#150a1c" style="padding:22px 44px 14px 44px;background-color:#150a1c;background-image:linear-gradient(#150a1c,#150a1c);">
<div class="blend-screen"><div class="blend-difference" style="padding-bottom:18px;font-family:{{ $display }};font-weight:800;font-size:18px;line-height:24px;text-transform:uppercase;color:#f6f2e8;">{{ __('mail.layout.games') }}</div></div>
@foreach (array_chunk($cards, 2) as $row)
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%"><tr>
@foreach ($row as $i => $game)
@if ($i)
<td class="gap" width="16" style="font-size:0;">&nbsp;</td>
@endif
<td class="card" width="268" valign="top" style="width:268px;padding-bottom:26px;">
<a href="{{ $game['url'] }}" style="text-decoration:none;color:#f6f2e8;">
@if ($game['image'])
<img class="fluid" src="{{ $game['image'] }}" width="268" height="151" alt="{{ $game['title'] }}" style="width:268px;height:151px;max-width:100%;font-family:{{ $display }};font-size:16px;color:#f6f2e8;">
@endif
<span class="blend-screen" style="display:block;"><span class="blend-difference" style="display:block;padding-top:12px;font-family:{{ $sans }};font-weight:700;font-size:15px;line-height:21px;color:#f6f2e8;">{{ $game['title'] }}<br><span style="font-family:'JetBrains Mono',Consolas,'Courier New',monospace;font-weight:400;font-size:12px;color:#ffcf4d;">{{ $game['release'] }}@if ($game['genre'])<span style="color:#a9a5cf;"> / {{ $game['genre'] }}</span>@endif</span></span></span>
</a>
</td>
@endforeach
@if (count($row) === 1)
<td class="gap" width="284" style="font-size:0;">&nbsp;</td>
@endif
</tr></table>
@endforeach
</td></tr>
@endif
<tr><td class="pad" bgcolor="#0b0b15" style="padding:28px 44px 34px 44px;background-color:#0b0b15;background-image:linear-gradient(#0b0b15,#0b0b15);border-top:3px solid #07070e;">
@if ($socials)
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:18px;"><tr>
@foreach ($socials as $social)
<td style="padding-right:8px;"><a href="{{ $social['url'] }}" style="text-decoration:none;color:#f6f2e8;font-family:{{ $sans }};font-size:12px;"><img src="{{ $social['icon'] }}" width="44" height="40" alt="{{ $social['name'] }}" style="width:44px;height:40px;"></a></td>
@endforeach
</tr></table>
@endif
<div class="blend-screen"><div class="blend-difference" style="font-family:{{ $sans }};font-size:13px;line-height:20px;color:#a9a5cf;">
<a href="{{ Letter::site() ?: '/' }}" style="color:#f6f2e8;font-weight:700;text-decoration:none;">Grab's Games</a><br>
{{ __('mail.layout.about') }}
@if ($reason || $unsubscribe)
<br><br>{{ $reason }}
@if ($unsubscribe)
<a href="{{ $unsubscribe }}" style="color:#d2cfec;text-decoration:underline;">{{ __('mail.post.unsubscribe') }}</a>
@endif
@endif
</div></div>
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>

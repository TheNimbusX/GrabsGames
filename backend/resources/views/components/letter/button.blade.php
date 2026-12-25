{{-- The site's slanted button: two drawn end caps and a plain middle that grows with the text. --}}
@props(['url', 'theme' => 'studio'])
@php
    use App\Support\Letter;
    $t = Letter::theme($theme);
    $fill = "background-color:{$t['accent']};background-image:linear-gradient({$t['accent']},{$t['accent']});";
    $shadow = "background-color:{$t['accent2']};background-image:linear-gradient({$t['accent2']},{$t['accent2']});";
@endphp
<table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:8px 0 22px 0;"><tr>
<td width="24" valign="top" style="font-size:0;line-height:0;"><a href="{{ $url }}"><img src="{{ Letter::art("btn-{$t['button']}-l.png") }}" width="24" height="61" alt="" style="width:24px;height:61px;"></a></td>
<td valign="top">
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%">
<tr><td height="50" align="center" bgcolor="{{ $t['accent'] }}" style="height:50px;{{ $fill }}border-top:3px solid #07070e;border-bottom:3px solid #07070e;white-space:nowrap;"><a href="{{ $url }}" style="display:block;font-family:Unbounded,'Arial Black',Arial,sans-serif;font-weight:700;font-size:13px;line-height:50px;letter-spacing:0.5px;text-transform:uppercase;text-decoration:none;color:{{ $t['onAccent'] }};">{{ $slot }}</a></td></tr>
<tr><td height="5" bgcolor="{{ $t['accent2'] }}" style="height:5px;font-size:0;line-height:5px;{{ $shadow }}">&nbsp;</td></tr>
</table>
</td>
<td width="26" valign="top" style="font-size:0;line-height:0;"><a href="{{ $url }}"><img src="{{ Letter::art("btn-{$t['button']}-r.png") }}" width="26" height="61" alt="" style="width:26px;height:61px;"></a></td>
</tr></table>

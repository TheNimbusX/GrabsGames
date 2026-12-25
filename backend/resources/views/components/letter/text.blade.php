@props(['small' => false])
<div class="blend-screen"><div class="blend-difference">
<p style="margin:0 0 {{ $small ? 0 : 18 }}px 0;font-family:Manrope,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;font-size:{{ $small ? 13 : 17 }}px;line-height:{{ $small ? 20 : 27 }}px;color:{{ $small ? '#a9a5cf' : '#d2cfec' }};">{{ $slot }}</p>
</div></div>

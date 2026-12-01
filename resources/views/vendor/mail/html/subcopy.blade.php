<table class="subcopy" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td>
@php
    $slotString = (string) $slot;
    $cleanSlot = mb_check_encoding($slotString, 'UTF-8')
        ? $slotString
        : mb_convert_encoding($slotString, 'UTF-8', 'ISO-8859-1, WINDOWS-1252, UTF-8');
@endphp
{{ Illuminate\Mail\Markdown::parse($cleanSlot) }}
</td>
</tr>
</table>

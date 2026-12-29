{{-- Logo letterhead for dompdf documents. Expects $title, optional $subtitle. Table layout: dompdf has no flexbox. --}}
<table style="width: 100%; border-collapse: collapse; margin-bottom: 18px; font-family: Helvetica, Arial, sans-serif;">
    <tr>
        <td style="width: 240px; padding: 0 0 12px; border: none; border-bottom: 2px solid #a4c9d9; vertical-align: middle;">
            <img src="{{ public_path('images/brand/veloxa-logo.png') }}" alt="Veloxa Aesthetics" style="width: 220px; height: auto;">
        </td>
        <td style="padding: 0 0 12px; border: none; border-bottom: 2px solid #a4c9d9; vertical-align: middle; text-align: right;">
            <div style="font-size: 18px; font-weight: bold; color: #14232b;">{{ $title }}</div>
            @if(!empty($subtitle))
                <div style="font-size: 12px; color: #3d525c; margin-top: 3px;">{{ $subtitle }}</div>
            @endif
            <div style="font-size: 10px; color: #71848d; margin-top: 3px;">Generated {{ now()->format('d M Y, h:i A') }}</div>
        </td>
    </tr>
</table>

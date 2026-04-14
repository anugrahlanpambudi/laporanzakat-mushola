@props(['url'])
<tr>
    <td class="header" style="padding: 25px 0; text-align: center;">
        <a href="{{ $url }}" style="display: inline-block; text-decoration: none;">
            @if (trim($slot) === 'Laravel' || trim($slot) === config('app.name'))
                {{-- ICON LOGO BULAT --}}
                <div style="background-color: #2563eb; width: 50px; height: 50px; border-radius: 14px; margin: 0 auto 10px; line-height: 50px; text-align: center;">
                    <span style="color: #ffffff; font-size: 24px; font-weight: bold; font-family: Arial, sans-serif;">Z</span>
                </div>
                
                {{-- NAMA APLIKASI --}}
                <h1 style="color: #1e293b; font-size: 20px; font-weight: bold; margin: 0; font-family: Arial, sans-serif; letter-spacing: -0.02em;">
                    {{ config('app.name') }}
                </h1>
            @else
                {!! $slot !!}
            @endif
        </a>
    </td>
</tr>
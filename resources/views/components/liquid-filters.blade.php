{{--
    Filtros SVG de refracción óptica (se montan una vez en el layout).

    Refracción sin ruido aleatorio: el mapa de desplazamiento sale de la FORMA del control.
    1. Se vuelve sólida la silueta y se desenfoca su alfa → un "bisel" que sube suave del borde al centro.
    2. Se mide su pendiente en X y en Y → mapa de normales (rojo = horizontal, verde = vertical, 0.5 = plano).
    3. feDisplacementMap desvía los píxeles según esas normales: la luz se curva en el borde y el centro queda nítido.
    4. feSpecularLighting usa el mismo bisel como relieve → brillo en el canto superior.
--}}
@php
    $filters = [
        // Cápsulas: selector segmentado y burbuja del menú
        ['id' => 'liquid-glass-refraction', 'bevel' => 3, 'probe' => 2, 'scale' => 10, 'surfaceScale' => 2.5, 'specularExponent' => 18],
        // Gota (pulgar) del interruptor: más pequeña, bisel más fino
        ['id' => 'liquid-droplet-lens', 'bevel' => 2, 'probe' => 1.5, 'scale' => 6, 'surfaceScale' => 2, 'specularExponent' => 16],
    ];
    // Matrices de color (filas R, G, B, A ; columnas r g b a + constante)
    $solidShape = '0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 4 0'; // ×4: sólido pero conserva el antialiasing del borde
    $height = '0 0 0 2 0  0 0 0 2 0  0 0 0 2 0  0 0 0 0 1';     // altura en color (×2: bisel más marcado)
    $heightInv = '0 0 0 -2 1  0 0 0 -2 1  0 0 0 -2 1  0 0 0 0 1'; // 1 − altura
    $keepRed = '1 0 0 0 0  0 0 0 0 0  0 0 0 0 0  0 0 0 0 1';
    $keepGreen = '0 0 0 0 0  0 1 0 0 0  0 0 0 0 0  0 0 0 0 1';
@endphp
<svg aria-hidden="true" width="0" height="0" style="position: fixed; width: 0; height: 0; pointer-events: none">
    <defs>
        @foreach ($filters as $f)
            <filter id="{{ $f['id'] }}" x="-15%" y="-15%" width="130%" height="130%" color-interpolation-filters="sRGB">
                <feColorMatrix in="SourceAlpha" type="matrix" values="{{ $solidShape }}" result="shape" />
                <feGaussianBlur in="shape" stdDeviation="{{ $f['bevel'] }}" result="bevel" />
                <feColorMatrix in="bevel" type="matrix" values="{{ $height }}" result="h" />
                <feColorMatrix in="bevel" type="matrix" values="{{ $heightInv }}" result="hInv" />

                {{-- Pendiente X → rojo: ½·h(x−d) + ½·(1 − h(x+d)) = 0.5 + ½·Δ --}}
                <feOffset in="h" dx="{{ -$f['probe'] }}" result="hLeft" />
                <feOffset in="hInv" dx="{{ $f['probe'] }}" result="hRight" />
                <feComposite in="hLeft" in2="hRight" operator="arithmetic" k2="0.5" k3="0.5" result="slopeX" />
                <feColorMatrix in="slopeX" type="matrix" values="{{ $keepRed }}" result="normalX" />

                {{-- Pendiente Y → verde --}}
                <feOffset in="h" dy="{{ -$f['probe'] }}" result="hTop" />
                <feOffset in="hInv" dy="{{ $f['probe'] }}" result="hBottom" />
                <feComposite in="hTop" in2="hBottom" operator="arithmetic" k2="0.5" k3="0.5" result="slopeY" />
                <feColorMatrix in="slopeY" type="matrix" values="{{ $keepGreen }}" result="normalY" />

                <feComposite in="normalX" in2="normalY" operator="arithmetic" k2="1" k3="1" result="normalMap" />

                <feDisplacementMap in="SourceGraphic" in2="normalMap" scale="{{ $f['scale'] }}" xChannelSelector="R" yChannelSelector="G" result="displaced" />
                {{-- Recorte a la silueta original: la refracción no sale de la cápsula --}}
                <feComposite in="displaced" in2="shape" operator="in" result="refracted" />

                {{-- Brillo especular: luz rasante desde arriba a la izquierda, solo ilumina el canto --}}
                <feSpecularLighting in="bevel" surfaceScale="{{ $f['surfaceScale'] }}" specularConstant="0.85" specularExponent="{{ $f['specularExponent'] }}" lighting-color="#fffbeb" result="specular">
                    <feDistantLight azimuth="235" elevation="28" />
                </feSpecularLighting>
                <feComposite in="specular" in2="shape" operator="in" result="rim" />
                <feBlend in="refracted" in2="rim" mode="screen" />
            </filter>
        @endforeach
    </defs>
</svg>

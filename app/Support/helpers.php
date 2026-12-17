<?php

/*
| Helpers globales del sitio INCUSEG (cargados desde composer.json → autoload.files)
*/

if (! function_exists('incuseg_photo')) {
    /**
     * Devuelve la foto real si existe en public/assets/img/fotos/{nombre}.{jpg|jpeg|webp|png};
     * si no, el placeholder SVG de public/assets/img/.
     */
    function incuseg_photo(string $name, string $placeholder): string
    {
        foreach (['jpg', 'jpeg', 'webp', 'png'] as $ext) {
            $rel = "assets/img/fotos/{$name}.{$ext}";
            if (is_file(public_path($rel))) {
                return asset($rel).'?v='.filemtime(public_path($rel));
            }
        }

        return asset('assets/img/'.$placeholder);
    }
}

if (! function_exists('incuseg_asset')) {
    /** asset() con versión por fecha de modificación (evita caché vieja del CSS/JS). */
    function incuseg_asset(string $path): string
    {
        $file = public_path('assets/'.ltrim($path, '/'));

        return asset('assets/'.ltrim($path, '/')).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}

if (! function_exists('incuseg_whatsapp')) {
    /** Enlace wa.me o null si INCUSEG_WHATSAPP está vacío. */
    function incuseg_whatsapp(string $text = 'Hola INCUSEG, quisiera información sobre sus servicios.'): ?string
    {
        $n = preg_replace('/\D/', '', (string) config('incuseg.contact.whatsapp'));

        return $n ? 'https://wa.me/'.$n.'?text='.rawurlencode($text) : null;
    }
}

if (! function_exists('incuseg_dms')) {
    /** Convierte decimal a grados/minutos/segundos: -2.1709 → 02°10'15" S */
    function incuseg_dms(float $v, string $pos, string $neg): string
    {
        $a = abs($v);
        $d = floor($a);
        $m = floor(($a - $d) * 60);
        $s = round((($a - $d) * 60 - $m) * 60);

        return sprintf('%02d°%02d\'%02d" %s', $d, $m, $s, $v < 0 ? $neg : $pos);
    }
}

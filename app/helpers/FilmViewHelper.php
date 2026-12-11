<?php

namespace app\helpers;

class FilmViewHelper
{
    private const MOIS = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin',
                          'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];

    public static function decorate(array $f): array
    {
        $hue = crc32($f['titre'] ?? '') % 360;
        $f['c1'] = "hsl($hue, 55%, 25%)";
        $f['c2'] = 'hsl(' . (($hue + 40) % 360) . ', 70%, 50%)';

        $f['categorie'] = $f['categorie'] ?? 'Sans catégorie';

        if (!empty($f['date_creation'])) {
            $t = strtotime($f['date_creation']);
            $f['date_ajout'] = date('j', $t) . ' ' . self::MOIS[(int) date('n', $t)] . ' ' . date('Y', $t);
        }
        if (!empty($f['date_suppression'])) {
            $f['date_suppression'] = date('d/m/Y', strtotime($f['date_suppression']));
        }
        return $f;
    }

    public static function decorateAll(array $films): array
    {
        return array_map([self::class, 'decorate'], $films);
    }
}
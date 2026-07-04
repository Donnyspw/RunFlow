<?php

namespace App\Services;

class KategoriLombaNormalizer
{
    private const ALIASES = [
        '5k'         => '5K',
        '5km'        => '5K',
        '5 km'       => '5K',
        '10k'        => '10K',
        '10km'       => '10K',
        '10 km'      => '10K',
        '21k'        => '21K',
        '21km'       => '21K',
        'half'       => '21K',
        'half marathon' => '21K',
        'halfmarathon'  => '21K',
        '42k'        => '42K',
        '42km'       => '42K',
        'full marathon' => '42K',
        'marathon'   => '42K',
        'fun run'    => 'Fun Run',
        'funrun'     => 'Fun Run',
        'family run' => 'Family Run',
        'familyrun'  => 'Family Run',
    ];

    public static function normalize(string $input): string
    {
        $trimmed = trim($input);
        if ($trimmed === '') {
            return '';
        }

        $key = strtolower(preg_replace('/\s+/', ' ', $trimmed));

        if (isset(self::ALIASES[$key])) {
            return self::ALIASES[$key];
        }

        // Preserve common patterns like 5K, 10K
        if (preg_match('/^(\d+)\s*k(m)?$/i', $key, $m)) {
            return strtoupper($m[1]) . 'K';
        }

        return ucwords(strtolower($trimmed));
    }

    /**
     * @param  iterable<EventKategoriLomba>  $definedCategories
     */
    public static function resolve(string $input, iterable $definedCategories): ?object
    {
        $normalized = self::normalize($input);
        if ($normalized === '') {
            return null;
        }

        foreach ($definedCategories as $cat) {
            if (strcasecmp($cat->nama_kategori, $normalized) === 0) {
                return $cat;
            }
        }

        return null;
    }
}

<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class Format
{
    public static function rupiah(int|float|string|null $value): string
    {
        if ($value === null || !is_numeric($value)) {
            return 'Rp 0';
        }

        return 'Rp ' . number_format((float) $value, 0, ',', '.');
    }

    public static function tanggal(CarbonInterface|string|null $value): string
    {
        if (!$value) {
            return '-';
        }

        $dt = $value instanceof CarbonInterface
            ? $value
            : Carbon::parse($value);

        return $dt->timezone(config('app.timezone', 'Asia/Jakarta'))
            ->locale('id')
            ->translatedFormat('d M Y, H:i');
    }
}

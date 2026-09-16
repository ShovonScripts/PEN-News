<?php

use Illuminate\Support\Carbon;

if (! function_exists('bn_digits')) {
    /** Convert Latin digits in a string to Bengali digits. */
    function bn_digits(string $value): string
    {
        return strtr($value, [
            '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
            '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
        ]);
    }
}

if (! function_exists('bn_carbon')) {
    /** Normalize any date-like value to a Carbon instance, or null. */
    function bn_carbon(mixed $date): ?Carbon
    {
        if ($date === null || $date === '') {
            return null;
        }

        return $date instanceof Carbon ? $date : Carbon::instance($date instanceof DateTimeInterface ? $date : Carbon::parse($date));
    }
}

if (! function_exists('bn_month')) {
    /** Bengali month name for a 1-based month number. */
    function bn_month(int $n): string
    {
        $months = [
            1 => 'জানুয়ারি', 2 => 'ফেব্রুয়ারি', 3 => 'মার্চ', 4 => 'এপ্রিল',
            5 => 'মে', 6 => 'জুন', 7 => 'জুলাই', 8 => 'আগস্ট',
            9 => 'সেপ্টেম্বর', 10 => 'অক্টোবর', 11 => 'নভেম্বর', 12 => 'ডিসেম্বর',
        ];

        return $months[$n] ?? '';
    }
}

if (! function_exists('bn_clock')) {
    /** Bengali 12-hour clock text, e.g. ০৩:৪৫ অপরাহ্ণ */
    function bn_clock(Carbon $c): string
    {
        $suffix = $c->hour < 12 ? 'পূর্বাহ্ণ' : 'অপরাহ্ণ';

        return bn_digits($c->format('h:i')).' '.$suffix;
    }
}

if (! function_exists('bn_date')) {
    /** Full Bengali date, e.g. ১৫ সেপ্টেম্বর ২০২৬ */
    function bn_date(mixed $date): string
    {
        $c = bn_carbon($date);
        if (! $c) {
            return '';
        }

        return bn_digits($c->format('j')).' '.bn_month($c->month).' '.bn_digits($c->format('Y'));
    }
}

if (! function_exists('bn_date_short')) {
    /** Numeric Bengali date, e.g. ১৫/০৯/২০২৬ */
    function bn_date_short(mixed $date): string
    {
        $c = bn_carbon($date);

        return $c ? bn_digits($c->format('d/m/Y')) : '';
    }
}

if (! function_exists('bn_date_time')) {
    /** Numeric date + Bengali clock, e.g. ১৫/০৯/২০২৬, ০৩:৪৫ অপরাহ্ণ */
    function bn_date_time(mixed $date): string
    {
        $c = bn_carbon($date);

        return $c ? bn_date_short($c).', '.bn_clock($c) : '';
    }
}

if (! function_exists('bn_date_long')) {
    /** Full date + Bengali clock, e.g. ১৫ সেপ্টেম্বর ২০২৬, ০৩:৪৫ অপরাহ্ণ */
    function bn_date_long(mixed $date): string
    {
        $c = bn_carbon($date);

        return $c ? bn_date($c).', '.bn_clock($c) : '';
    }
}

if (! function_exists('bn_date_min')) {
    /** Day + month only, e.g. ১৬/০৯ */
    function bn_date_min(mixed $date): string
    {
        $c = bn_carbon($date);

        return $c ? bn_digits($c->format('d/m')) : '';
    }
}

if (! function_exists('bn_age')) {
    /** Relative time in Bengali, e.g. ৩ ঘন্টা আগে */
    function bn_age(mixed $date): string
    {
        $c = bn_carbon($date);
        if (! $c) {
            return '';
        }

        $text = $c->locale('bn')->diffForHumans();
        // Fall back to manual translation if the bn locale file is missing
        if (preg_match('/\b(ago|from now)\b/i', $text)) {
            $text = str_replace(['ago', 'from now'], ['আগে', 'পরে'], $text);
        }

        return bn_digits($text);
    }
}

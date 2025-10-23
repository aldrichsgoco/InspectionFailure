<?php


namespace App\Service;


use DateTimeImmutable;
use DateTimeInterface;


class DateHelper
{
    public static function parseYmd(?string $date): ?DateTimeImmutable
    {
        if(!$date) { return null; }
        
        $d = DateTimeImmutable::createFromFormat('Y-m-d|', $date);
        if ($d instanceof DateTimeImmutable) { return $d; }
        // Try broader parsers (Y-m-d H:i:s, etc.)
        $ts = strtotime($date);
        return $ts === false ? null : (new DateTimeImmutable('@' . $ts))->setTimezone(new \DateTimeZone(date_default_timezone_get())) ;
    }


    public static function ymd(DateTimeInterface $d): string
    {
        return $d->format('Y-m-d');
    }


    public static function weekOfYear(DateTimeInterface $d): string
    {
        // ISO-8601 week number
        return $d->format('W');
    }
}
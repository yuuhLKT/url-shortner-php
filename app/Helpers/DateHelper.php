<?php

declare(strict_types=1);

namespace App\Helpers;

use DateTime;

class DateHelper
{

    public static function now(): string
    {
        $now = new DateTime();
        return $now->format('d-m-Y H:i:s');
    }

    public static function toSeconds(string $date)
    {
        $date = DateTime::createFromFormat('d-m-Y H:i:s', $date);
        $inSeconds = $date->getTimestamp();
        return $inSeconds;
    }
}

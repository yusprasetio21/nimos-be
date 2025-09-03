<?php

declare(strict_types=1);

namespace App\Support\Facades;

class DataHelper
{
    /**
     * @param  string  $filename
     * @param  string  $delimiter
     * @return array|false
     */
    public static function importCSV($filename, $delimiter = ','): array|false
    {
        if (! file_exists($filename) || ! is_readable($filename)) {
            return false;
        }
        $header = null;
        $data = [];
        if (($handle = fopen($filename, 'r')) !== false) {
            while (($row = fgetcsv($handle, 1000000, $delimiter)) !== false) {
                if (! $header) {
                    $header = $row;
                } else {
                    $data[] = array_combine($header, $row);
                }
            }
            fclose($handle);
        }

        return $data;
    }

    /**
     * Check whether input is Integer
     *
     * @param  mixed  $input
     * @return bool
     */
    public static function isInteger(mixed $input): bool
    {
        return ctype_digit(strval($input));
    }

    /**
     * Convert seconds to interval string
     *
     * @param  int  $inputSeconds
     * @return string
     */
    public static function secondsToInterval(int $inputSeconds): string
    {
        $secondsInAMinute = 60;
        $secondsInAnHour = 60 * $secondsInAMinute;
        $secondsInADay = 24 * $secondsInAnHour;

        // Extract days
        $days = floor($inputSeconds / $secondsInADay);

        // Extract hours
        $hourSeconds = $inputSeconds % $secondsInADay;
        $hours = floor($hourSeconds / $secondsInAnHour);

        // Extract minutes
        $minuteSeconds = $hourSeconds % $secondsInAnHour;
        $minutes = floor($minuteSeconds / $secondsInAMinute);

        // Extract the remaining seconds
        $remainingSeconds = $minuteSeconds % $secondsInAMinute;
        $seconds = ceil($remainingSeconds);

        // Format and return
        $timeParts = [];
        $sections = [
            'D' => (int) $days,
            'H' => (int) $hours,
            'M' => (int) $minutes,
            'S' => (int) $seconds,
        ];

        foreach ($sections as $name => $value) {
            if ($value > 0) {
                $timeParts[] = $value.$name;
            }
        }

        return 'PT'.implode('', $timeParts);
    }
}

<?php

namespace App;

class ArabicToRoman
{
    /**
     * Receive an arabic number and return a string with its roman counterpart
     *
     * @param int $arabicNumber Arabic number to be transformed (e.g. 121)
     *
     * @return ?string The roman number equivalent (e.g. CXXI) or null if out of range
     */
    public static function transform(int $arabicNumber): ?string
    {
        if ($arabicNumber < 1 || $arabicNumber > 3999) {
            return null;
        }

        $mapping = [
            1000 => 'M',
            900  => 'CM',
            500  => 'D',
            400  => 'CD',
            100  => 'C',
            90   => 'XC',
            50   => 'L',
            40   => 'XL',
            10   => 'X',
            9    => 'IX',
            5    => 'V',
            4    => 'IV',
            1    => 'I',
        ];

        $romanNumber = '';
        foreach ($mapping as $value => $symbol) {
            if ($arabicNumber === 0) {
                break;
            }

            $count = intdiv($arabicNumber, $value);
            if ($count > 0) {
                $romanNumber .= str_repeat($symbol, $count);
                $arabicNumber -= $count * $value;
            }
        }

        return $romanNumber;
    }
}
<?php

namespace App;

class ArabicToRoman
{
    /**
     * Receive an arabic number and return a string with its roman counterpart
     *
     * @param int $arabicNumber Arabic number to be transformed (e.g. 121)
     *
     * @return string The roman number equivalent (e.g. CXXI)
     */
    public static function transform(int $arabicNumber): ?string
    {
        // Los números romanos no representan cero ni negativos,
        if ($arabicNumber <= 0) {
            return null;
        }

        // Tabla de equivalencias ordenada de mayor a menor.
        // Incluye las combinaciones "sustractivas" como IV, IX, CM, etc.
        $map = [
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

        // Acumulador del resultado.
        $romanNumber = '';

        // Recorre el mapa y va restando valores al número arábigo.
        foreach ($map as $value => $symbol) {

            // Mientras el número arábigo aún sea mayor o igual al valor,
            // añade el símbolo romano correspondiente.
            while ($arabicNumber >= $value) {
                $romanNumber .= $symbol;
                $arabicNumber -= $value;
            }
        }

        return $romanNumber;
    }
}
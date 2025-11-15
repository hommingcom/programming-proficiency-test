<?php

namespace App;

class Bakery
{
    /**
     * Calculate the output of cakes for a giver recipe
     *
     * @param array $recipe      Contains the necessary ingredients to make one cake
     * @param array $ingredients Contains the amount of ingredients you have available to bake
     *
     * @return int The number of cakes you can bake
     */
    public static function calculateOutput(array $recipe, array $ingredients): int
    {
        // Usa PHP_INT_MAX como valor inicial para ir encontrando el minimo.
        // Cualquier número real de pasteles sera menor que esto.
        $numberOfCakes = PHP_INT_MAX;
    
        // Recorre unicamentre el array de la receta.
        // Esto hace que la funcion sea O(n) donde n = número de ingredientes REQUERIDOS,
        foreach ($recipe as $key => $req) {
    
            // Si la receta pide un ingrediente que NO existe en los disponibles,
            // devuelve 0 inmediatamente.
            if (!isset($ingredients[$key])) {
                return 0;
            }
    
            // Calcula cuantos pasteles se pueden hacer.
            $qty = intdiv($ingredients[$key], $req);
    
            // El ingrediente mas limitante (el que dé menor cantidad)
            // determina cuántos pasteles puede hacer en total.
            if ($qty < $numberOfCakes) {
                $numberOfCakes = $qty;
            }
        }
    
        // Si por algún motivo la receta estuviera vacia,
        // numberOfCakes seguiria siendo PHP_INT_MAX. En ese caso devuelve 0.
        return $numberOfCakes === PHP_INT_MAX ? 0 : $numberOfCakes;
    }
    
}
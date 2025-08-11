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
        $maxCakesPossible = PHP_INT_MAX;

        foreach ($recipe as $ingredientName => $requiredAmount) {
            if (!array_key_exists($ingredientName, $ingredients)) {
                return 0;
            }

            if ($requiredAmount <= 0) {
                return 0;
            }

            $availableAmount = $ingredients[$ingredientName];
            $possibleWithThisIngredient = intdiv((int)$availableAmount, (int)$requiredAmount);
            if ($possibleWithThisIngredient < $maxCakesPossible) {
                $maxCakesPossible = $possibleWithThisIngredient;
                if ($maxCakesPossible === 0) {
                    return 0;
                }
            }
        }

        return $maxCakesPossible === PHP_INT_MAX ? 0 : $maxCakesPossible;
    }
}
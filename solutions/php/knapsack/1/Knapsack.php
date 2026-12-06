<?php

/*
 * By adding type hints and enabling strict type checking, code can become
 * easier to read, self-documenting and reduce the number of potential bugs.
 * By default, type declarations are non-strict, which means they will attempt
 * to change the original type to match the type specified by the
 * type-declaration.
 *
 * In other words, if you pass a string to a function requiring a float,
 * it will attempt to convert the string value to a float.
 *
 * To enable strict mode, a single declare directive must be placed at the top
 * of the file.
 * This means that the strictness of typing is configured on a per-file basis.
 * This directive not only affects the type declarations of parameters, but also
 * a function's return type.
 *
 * For more info review the Concept on strict type checking in the PHP track
 * <link>.
 *
 * To disable strict typing, comment out the directive below.
 */

declare(strict_types=1);

class Knapsack
{
    public function getMaximumValue(int $maximumWeight, array $items): int
    {
        $res = 0;
 
      
        $all = [];
        for ($i = 0; $i < 3000; $i++) {
           shuffle($items);        
           $all[] = $this->getComb($items, $maximumWeight, [], $all );
        }
        foreach ($all AS $record) {
            $new = 0;
             
            foreach ($record AS $item) {
                $new += $item['value'];
            }
             
            if ($new > $res) {
                $res = $new;
            }
        }
        return $res;
    }

    public function getComb($items, $weight, $choosen, &$all) {
        foreach ($items AS $key => $item) {
            if ($item['weight'] <= $weight) {
                $new = $choosen;
                $new[] = $items[$key];
                $nitems = $items;
                unset($nitems[$key]);
                return $this->getComb($nitems,  $weight - $item['weight'], $new, $all );
 
            }
        }
      
       
        return $choosen;
    }
}

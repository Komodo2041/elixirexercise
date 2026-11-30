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

function findFewestCoins(array $coins, int $amount): array
{
    if ($amount < 0) {
        throw new InvalidArgumentException("Cannot make change for negative value");
    }
    if ($amount == 0 ) {
        return [];
    }
    if ($amount < $coins[0]) {
        throw new InvalidArgumentException("No coins small enough to make change");
    }
 
    if (in_array($amount, $coins)) {
        return [$amount];
    } 
    $coins = array_filter($coins, function($c) use ($amount) {return $c < $amount;});
     
      rsort($coins);
   
    $all = [];  

 
 $result = epso($coins, $amount );
    if (!$result) {
        throw new InvalidArgumentException("No combination can add up to target");
    }
    sort($result);
    return $result;
 
    
}


function epso($coins, $amount ) {

    
    $maxcoins = 7;

    $isdiff = 1;
    for ($i = 1; $i < count($coins); $i++) {
        if ($coins[0] % $coins[$i] != 0) {
              $isdiff = 0;
        }
    }

    $reso = [0 => []];
    if ($isdiff && $amount - $coins[0] > $coins[0]) {
        $how = (int) floor( ($amount - $coins[0]) / $coins[0]);
        $res = [];
        for ($i = 0; $i < $how; $i++) {
            $res[] = $coins[0];
        }
        $reso  = [$res];
    } 

    $onlyone = [];
    for ($i = 1; $i < count($coins); $i++) {
   
        if ($coins[$i-1] / $coins[$i] == 2) {
            $onlyone[] = $coins[$i];
        }
    }
   
     

    for ($j = 0; $j < $maxcoins; $j++) {  
         foreach ($reso AS $key => $record) {
            for ($i = 0; $i < count($coins); $i++) {

                if (in_array($coins[1], $onlyone) && in_array($coins[1], $record)) {
                    continue;
                }
                       $new = $record;
                       $new[] = $coins[$i];
                       if (array_sum($new) == $amount) {
                           return $new;
                       } elseif (array_sum($new) < $amount) {
                            $reso[] = $new;
                       }
 
            }    
        }  
    }
    return false;
    
}

 

 

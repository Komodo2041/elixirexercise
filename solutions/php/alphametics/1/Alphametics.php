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

class Alphametics
{
    public function solve(string $puzzle): ?array
    {
        $puzzle = str_replace(" ", "", $puzzle);
        $part = explode("==", $puzzle);
        $left = explode("+", $part[0]);
        $letters = [];
        $cond = [];
        $right = str_split(strrev($part[1]));
  
        for ($i = 0; $i < strlen($part[1]); $i++) {
            $res = [];
            foreach ($left AS $l) {
                $l = strrev($l);
                if (isset($l[$i])) {
                    $res[] = $l[$i];
                    if (!in_array( $l[$i], $letters)) {
                        $letters[] = $l[$i];
                    }
                }
            }
            if (!in_array( $right[$i], $letters)) {
               $letters[] = $right[$i];
            }            
            $cond[$i] = [$res, $right[$i]];
            
        }

         
        foreach ($cond AS $key => $pom) {
            
            $tab = [];
            foreach ($pom[0] AS $ch ) {
               if (isset($tab[$ch])) {
                   $tab[$ch]++;
               } else {
                   $tab[$ch]= 1;
               }
            }
            $cond[$key][2] = $tab;
        }
 
        
        $power = 1;
        for ($i = 10; $i > 10 - count($letters); $i-- ) {
            $power *= $i;
        }   
 
        
        $example = [0, 1, 2, 3, 4, 5, 6, 7, 8, 9];
        
        $res = null;
        
        var_dump($power);  
        for ($j = 0; $j <  $power ; $j++) {
             $numbers = [];
             $ster = $power;
             $lastster = $j;
            for ($i = 10; $i > 10 - count($letters); $i-- ) {
                $ster = (int) floor($ster / $i);
                  
                $nr = (int) floor ($lastster / $ster);
                $numbers[] = $nr;
                 
                $lastster = $lastster % $ster;
            }  
 
             if (max($numbers) >= 10) {
                 break;
             }
            $values = $this->createValues($letters, $numbers, $example);
            if ($this->checkOneCond($cond[0], $cond[1], $values)) {
                if ($this->checkCond($left, $part[1], $values )) {
                    $res = $values;
                    break;
                 }   
            }  
        }
 
        return $res;
    }

    public function checkOneCond($part, $part2, $values) {
        $sum = 0;
 
        foreach ($part[2] AS $key => $val) {
            $sum += $values[$key] * $val;
        }
       
        $res = $sum % 10 == $values[$part[1]];
        if  (!$res) {
            return false;
        }
        $addo = (int) floor ($sum / 10);
        $sum2 = 0;
        foreach ($part2[2] AS $key => $val) {
            $sum2 += $values[$key] * $val;
        }          
        $res2 = ($sum2 + $addo) % 10 == $values[$part2[1]];
        return $res && $res2;
    }

    public function createValues($letters, $numbers, $example) {
        $res = [];
        foreach ($letters AS $key => $val) {
            $res[$val] = $example[$numbers[$key]];
            unset($example[$numbers[$key]]);
            $example = array_values($example);      
            
        }
        return $res;
    }
    
    public function checkCond($left, $right, $values ) {
        $res = false;
        $newleft = [];
        $newright =  0;
        foreach ($left AS $key2 => $word) {  
            foreach ($values AS $key => $value) {
                $value = (string) $value;
                $word = str_replace($key,  $value, $word);
            }
            $newleft[] = $word;
        }
        foreach ($values AS $key => $value) {
            $value = (string) $value;
            $right = str_replace($key, $value, $right);
         }      
   
         if ($right[0] == 0) {
             return false;
         }       
          $newright = (int) $right;
        $sum = 0;
        foreach ($newleft AS $val) {
            $sum += (int) $val;
        }

        foreach ($newleft AS $val) {
            if ($val[0] == "0") {
                return false;
            }
        }
        
        if ($sum == $newright) {
            $res = true;
       
        } 
        return $res;
        
    }
}

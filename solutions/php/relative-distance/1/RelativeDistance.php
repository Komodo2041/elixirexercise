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

function degreeOfSeparation(array $familyTree, string $personA, string $personB): int
{
    $res1 = [];
    $search1 = $personA;
    do { 
       $parent = null; 
        foreach ($familyTree AS $key => $row) {
            if (in_array($search1, $row)) {
                $parent = $key;
                $res1[] = $parent;
                $search1 = $parent;
                break;
            }
        }
        
    } while ($parent != null);

    $res2 = [];
    $search1 = $personB;
    do { 
       $parent = null; 
        foreach ($familyTree AS $key => $row) {
            if (in_array($search1, $row)) {
                $parent = $key;
                $res2[] = $parent;
                $search1 = $parent;
                break;
            }
        }
        
    } while ($parent != null);

    if (in_array($personA, $res2)) {
        $x = array_search($personA, $res2);
        return $x + 1;
    }
    if (in_array($personB, $res1)) {
        $x = array_search($personB, $res1);
         return $x + 1;
    }    

    var_dump($res1);
    var_dump($res2);
    
    $x = 0;
    foreach ($res2 AS $check) {
        if (in_array($check, $res1)) {
            $y = array_search($check, $res1);
            return $x + $y + 1;
        }
        $x++;
    }
 

    return -1;
}

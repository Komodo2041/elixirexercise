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

function recognize(array $input): string
{
    $all = $input;
    if (count($input) % 4 != 0) {
        throw new InvalidArgumentException();
    }
    if (strlen($input[0]) % 3 != 0) {
        throw new InvalidArgumentException();
    }
    
  
    $result = [];
    for ($i = 0; $i < count($all); $i+= 4) {
        $res = "";
        for ($j = 0; $j < strlen($all[0]); $j+= 3) {
            $res .=  read($all, $i, $j);
        }
         $result [] = $res;
    }
    return implode(",",  $result );
}

function read($all, $i, $j) {
    for ($x = 0; $x < 4; $x++) {
          $part[$x] = substr($all[$i + $x], $j, 3);
    }
     
$res = "?"; 
    if ($part[0] == " _ " && $part[1] == "| |" && $part[2] == "|_|" && $part[3] == "   ") { 
        $res = "0";
    }
    if ($part[0] == "   " && $part[1] == "  |" && $part[2] == "  |" && $part[3] == "   ") {
        $res = "1";
    }    
    if ($part[0] == " _ " && $part[1] == " _|" && $part[2] == "|_ " && $part[3] == "   ") {
        $res = "2";
    }      
    if ($part[0] == " _ " && $part[1] == " _|" && $part[2] == " _|" && $part[3] == "   ") {
        $res = "3";
    }
    if ($part[0] == "   " && $part[1] == "|_|" && $part[2] == "  |" && $part[3] == "   ") {
        $res = "4";
    }
    if ($part[0] == " _ " && $part[1] == "|_ " && $part[2] == " _|" && $part[3] == "   ") {
        $res = "5";
    }
    if ($part[0] == " _ " && $part[1] == "|_ " && $part[2] == "|_|" && $part[3] == "   ") {
        $res = "6";
    }  
   if ($part[0] == " _ " && $part[1] == "  |" && $part[2] == "  |" && $part[3] == "   ") {
        $res = "7";
    } 
   if ($part[0] == " _ " && $part[1] == "|_|" && $part[2] == "|_|" && $part[3] == "   ") {
        $res = "8";
    }
   if ($part[0] == " _ " && $part[1] == "|_|" && $part[2] == " _|" && $part[3] == "   ") {
        $res = "9";
    }    
    return $res;
}

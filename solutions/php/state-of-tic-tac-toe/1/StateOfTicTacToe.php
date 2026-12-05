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

enum State
{
    case Win;
    case Ongoing;
    case Draw;
}

class StateOfTicTacToe
{
    public function gameState(array $board): State
    {
        $calcX = 0;
        $calcY = 0;
        for ($i = 0; $i < 3; $i++) {
            for ($j = 0; $j < 3; $j++) {
                if ($board[$i][$j] == "X") {
                    $calcX++;
                }
                if ($board[$i][$j] == "O") {
                    $calcY++;
                }                
            }
        }

        if ($calcY != $calcX && ($calcY + 1) != $calcX) {
            if ($calcX  - $calcY == 2) {
                 throw new RuntimeException("Wrong turn order: X went twice");
            }
            if ($calcY > $calcX ) {
                throw new RuntimeException("Wrong turn order: O started");
            }
            throw new RuntimeException("");
        }

        $winX = 0;
        $winO = 0;
        
        $wins = [ [[0, 0], [0, 1], [0, 2]],  [[1, 0], [1, 1], [1, 2]], [[2, 0], [2, 1], [2, 2]], [[0, 0], [1, 0], [2, 0]], [[0, 1], [1, 1], [2, 1]], [[0, 2], [1, 2], [2, 2]], [[0, 0], [1, 1], [2, 2]], [[2, 0], [1, 1], [0, 2]] ];
        foreach ($wins  AS $check) {
           
            if ($board[$check[0][0]][$check[0][1]] == "X" && $board[$check[1][0]][$check[1][1]] == "X" 
                && $board[$check[2][0]][$check[2][1]] == "X") {
                 $winX = 1;
            }
        }
        foreach ($wins  AS $check) {
            if ($board[$check[0][0]][$check[0][1]] == "O" && $board[$check[1][0]][$check[1][1]] == "O" 
                && $board[$check[2][0]][$check[2][1]] == "O") {
                 $winO = 1;
            }
        }
 
        if ($winX == 1 && $winO == 1) {
            throw new RuntimeException("Impossible board: game should have ended after the game was won");
        }
        if ($winX == 1 || $winO == 1) {
            if ($winX == 1 && $calcX <= $calcY) {
                throw new RuntimeException("Impossible board: game should have ended after the game was won");
            }
            if ($winO == 1 && $calcX > $calcY) {
                 throw new RuntimeException("Impossible board: game should have ended after the game was won");
            }
            return State::Win;
        }
        if ( $calcX +  $calcY == 9) {
             return State::Draw;
        }
        return State::Ongoing;
    }
}

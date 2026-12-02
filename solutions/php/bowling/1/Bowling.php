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

class Game
{

    public $frames = [];
    public $throws = [];
    
    public function score(): int
    {
        $poins = 0;
        $frames = [];
        $nr = 0;
        $extraPoints = 0;
        $round = 0;
        $good = 0;
        for ($i = 0; $i < count($this->throws); $i++) {
            if ($round >= 10) {
                continue;;
            }            
            $poins += $this->throws[$i];

            if ($round == 9 && $nr == 0) {
                $good = $i;
                if (!isset($this->throws[$i + 1])) {
                     throw new Exception();
                }
                $needs = $i + 2;
                if ($this->throws[$i] == 10 || $this->throws[$i] + $this->throws[$i + 1] == 10) {
                    $needs = $i + 3;
                }
                if ($needs != count($this->throws)) {
                      throw new Exception();
                }
            } 
            
            if ($nr == 0 && $this->throws[$i] == 10) {
                    // STRIKE
                    if (isset($this->throws[$i + 1])) {
                        $extraPoints += $this->throws[$i + 1];
                    }      
                    if (isset($this->throws[$i + 2])) {
                        $extraPoints += $this->throws[$i + 2];
                    } 
                    if ($round == 9) {
                        if ($this->throws[$i + 1] + $this->throws[$i + 2] > 10 && $this->throws[$i + 1] < 10) {
                            throw new Exception();
                        }
                    }
                $round++;
            }              
            if ($nr == 1) {
                if ($this->throws[$i] + $this->throws[$i - 1] > 10) {
                    throw new Exception();
                }
                if ($this->throws[$i] + $this->throws[$i - 1] == 10) {
                    // SPARE
                    if (isset($this->throws[$i + 1])) {
                        $extraPoints += $this->throws[$i + 1];
                    }
                     
                }                
                $nr = 0;
                $round++;
            } elseif ($nr == 0 && $this->throws[$i] < 10) {
                $nr = 1;
            }                
        }

        if ($round < 9) {
             throw new Exception();
        }
 
        return $poins + $extraPoints;
    }

    public function roll(int $pins): void
    {
        if ($pins < 0 || $pins > 10) {
            throw new \BadMethodCallException("Implement the roll function");
        }
        
        $this->throws[] = $pins;  
  
    }
}

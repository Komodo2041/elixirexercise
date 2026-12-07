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

class Solution 
    {
        public $numberOfActions;
        public $nameOfBucketWithDesiredLiters;
        public $litersLeftInOtherBucket;
        public function __construct($m, $b, $l) {
            $this->numberOfActions = $m;
            $this->nameOfBucketWithDesiredLiters = $b;
            $this->litersLeftInOtherBucket = $l;
        }
    }

class TwoBucket
{
 
    public $numberOfActions = 111;
     public $nameOfBucketWithDesiredLiters  = "DSDSD";
  public $litersLeftInOtherBucket  = 11111;
    
    public function solve(int $sizeBucketOne, int $sizeBucketTwo, int $goal, string $startBucket)
    {

        if ($sizeBucketOne < $goal && $sizeBucketTwo < $goal) {
            throw new Exception();
        }
        $startA = 0;
        $startB = 0;
        $des = 0;
        if ($startBucket == "one") {
            $startA = $sizeBucketOne;
            $des = 1;
        } else {
            $startB = $sizeBucketTwo;
            $des = 2;
        }

        if  ($sizeBucketTwo == $goal && $startB == 0) {
             return new Solution(2, 'two' ,  $startA);
        }


              
        $best = -1;
        $op = [];
        $intwo = 0;
        for ($i = 0; $i < 5000; $i++) {
            $res = $this->trystartAB($startA, $sizeBucketOne, $startB, $sizeBucketTwo, $goal, 0, [], $des);  
            if ($res[1] == $goal || $res[2] == $goal ) {
                if ($best == -1 ) {
                    $best = count($res[0]) + 1;
                    if ($res[1] == $goal) {
                       $nameOfBucketWithDesiredLiters = "one";
                        $intwo = $res[2];
                    } else {
                      $nameOfBucketWithDesiredLiters = "two";
                          $intwo = $res[1];
                    }
                    $op = $res[0];
                } elseif (count($res[0]) + 1 < $best) {
                    $best = count($res[0]) + 1;
                    if ($res[1] == $goal) {
                       $nameOfBucketWithDesiredLiters = "one";
                          $intwo = $res[2];
                    } else {
                      $nameOfBucketWithDesiredLiters = "two";
                          $intwo = $res[1];
                    }       
                     $op = $res[0];
                }
            }
        }
 
         $this->numberOfActions = $best;
         if ($best > 0) {
 
             return new Solution($best, $nameOfBucketWithDesiredLiters , $intwo);
         }
        throw new Exception();
    }

   
     public function trystartAB($startA, $sizeBucketOne, $startB, $sizeBucketTwo, $goal, $step, $operations, $des  ) {

         $nonce = [];
         while ($step < 300 && $goal != $startA && $startB != $goal ) {
 
            $last = "";
            if ($operations) {
                $last = $operations[count($operations) - 1][0];
             
            }
  
              if (count($nonce) > 5) {
                  // ERROR
                  return  [$operations, $startA , $startB];
              }
              $rand = $this->getRand($nonce);
             $step++;
      
             switch ($rand) {
                 case 0:
                    if ($startA == 0 || $startB == 0 || $last == "AN" ) {
                        $step--;
                        $nonce[] = 0;
                    } else {
                        $startA = 0; 
                        $operations[] = ["AW", $startA , $startB] ;
                         $nonce = [];
                    }
                 break;
                  case 1: 
                    if ($startB == 0 || $startA == 0 || $last == "BN" ) {
                        $step--;
                        $nonce[] = 1;
                    } else {
                        $startB = 0;
                        $operations[] = ["BW", $startA , $startB] ;
                         $nonce = [];
                    }                 
                 break;
                 case 2: 
                    if ($startA == $sizeBucketOne || $startB == $sizeBucketTwo || ($des == 2 && $step == 1)) {
                        if ($des == 2 && $step == 1) {
                             $operations[] = ["NN", $startA , $startB] ;
                             $nonce = [];
                        } else {
                            $step--;
                             $nonce[] = 2;
                        }
                    } else {
                        $startA = $sizeBucketOne;
                        $operations[] = ["AN1", $startA , $startB] ;
                         $nonce = [];
                    }                 
                 break;
                 case 3: 
                    if ($startB == $sizeBucketTwo || $startA == $sizeBucketOne || ($des == 1 && $step == 1)) {
                        if ($des == 1 && $step == 1) {
                             $operations[] = ["NN", $startA , $startB] ;
                             $nonce = [];                            
                       } else {
                            $step--;
                             $nonce[] = 3;
                        }
                    } else {
                        $startB = $sizeBucketTwo;
                        $operations[] = ["BN",  $startA , $startB] ;
                         $nonce = [];
                    }                   
                 break; 
                 case 4: 
                   if ($startA == 0 || $startB == $sizeBucketTwo || $last == "PBA" || $last == "PAB") {
                         $step--;
                        $nonce[] = 4;
                   } else {
                       $diffToMax = $sizeBucketTwo - $startB;
                       if ($diffToMax > $startA) {
                             $startB = $startB + $startA;
                           $startA = 0;
                          
                       } else {
                           $startA = $startA -  $diffToMax;
                           $startB = $sizeBucketTwo;
                       }
                        $operations[] = ["PAB", $startA , $startB] ;
                        $nonce = [];
                   }
                 break; 
                 case 5: 
                   if ($startB == 0 || $startA == $sizeBucketOne  || $last == "PBA" || $last == "PAB" ) {
                         $step--;
                         $nonce[] = 5;
                   } else {
                       $diffToMax = $sizeBucketOne - $startA;
                       if ($diffToMax > $startB) {
                            $startA = $startB + $startA;
                           $startB = 0;
                           
                       } else {
                           $startB = $startB -  $diffToMax;
                           $startA = $sizeBucketOne;
                       }
                        $operations[] = ["PBA", $startA , $startB] ;
                       $nonce = [];
                   }                 
                 break;                
             }
         
            if (($des == 1 && $startB == $sizeBucketTwo &&  $startA == 0) || ($des == 2 && $startA == $sizeBucketOne &&  $startB == 0))  {  
                $last = array_pop($operations);
                $startA =  $operations[count($operations) - 1][1];
                $startB =  $operations[count($operations) - 1][2];
            } 

             
         }
          return  [$operations, $startA , $startB];
     }

    public function getRand($nonce) {
        do {
            $rand = rand(0, 5);
        
        } while(in_array($rand, $nonce));
        return $rand;
    }
    
}

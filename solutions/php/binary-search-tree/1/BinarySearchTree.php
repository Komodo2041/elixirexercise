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

class BinarySearchTree
{
    public ?BinarySearchTree $left;
    public ?BinarySearchTree $right;
    public int $data;

    public function __construct(int $d) {
        $this->data = $d; 
        $this->left = null;
        $this->right = null;
    }
    
    public function insert(int $data)
    {    
        if ( $data <= $this->data) {
            if (is_null($this->left)) {  
                $this->left = new BinarySearchTree($data);
            } else {
                $this->left->insert($data);
            } 
        } else {
            if (is_null($this->right)) {
                $this->right = new BinarySearchTree($data);
            } else {
                $this->right->insert($data);
            }                 
           
        }    
    }

    public function getSortedData(): array
    {
        $res = [];
        if (!is_null($this->left)) {
            $left = $this->left->getSortedData();
            $res = array_merge($left, $res);         
        }
        $res[] = $this->data;
        if (!is_null($this->right)) {
            $right = $this->right->getSortedData();
            $res = array_merge($res, $right);         
        }        
      
        return $res;
    }


 
}

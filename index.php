<?php 

class Crud{
    public $arr;
   
    public function __construct($arr){
        $this->arr=$arr;
      
    }

    public function create($num){
        $this->arr[]=$num;
        foreach($this->arr as $va){
            echo $va ." ";
        }
    }
    public function read($index){
        echo $this->arr[$index];
    }

    public function update($index,$value){
        $this->arr[$index]=$value;
        foreach($this->arr as $va){
            echo $va." ";
        }
    }
    public function delete($index){
        unset($this->arr[$index]);
        $this->arr=array_values($this->arr);
        foreach($this->arr as $va){
            echo $va." ";
        }

    }
}

$test = new Crud([1,2,3,4,5]);

$test->create(6);
$test->read(1);
$test->update( 2,8);
$test->delete(4)

?>
<?php 
    class book {
        public $title;
        public function setTitle($param){
            $this->title = $param;
        }
    }


    $bk = new book();
    $bk->setTitle("Dank Souls");
    echo $bk->title;
    
    $bk2 = new book();
    $bk2->setTitle("Dank Souls 2");
    echo $bk2->title;
?>
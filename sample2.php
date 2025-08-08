<?php 
class book {
    public $title, $author, $type;
    public function __construct($title, $author, $type){
        $this->setTitle($title);
        $this->author = $author;
        $this->type = $type;
    }
    public function __destruct(){
        echo "Title: ".$this->title. "<br>";
        echo "Author: ".$this->author. "<br>";
        echo "Type: ".$this->type. "<br><br>";
    }
    public function setTitle($param) {
        $this->title = $param;
    }
    
}

class Manga extends book {
    const _MESSAGE = "Greetings!<br>";
    public function links() {
        echo 'Libre Manga dine <a href="#">link</a><br>';
    }
}

$manga1 = new Manga("Glen-Moril", "vicn", "RPG");
echo Manga::_MESSAGE;
$manga1->links();

?>
<?php

require 'class.php';

class Post {
    public $titolo;
    public $categoria;
    public $tag;

    public function __construct($titolo, $categoria, $tag) {
        $this->titolo = $titolo;
        $this->categoria = $categoria;
        $this->tag = $tag;
    }

    public function mostraArticolo() {
        echo "Titolo: " . $this->titolo . "\n";
        echo "Categoria: ";
        $this->categoria->getMyCategory();
        echo "Tag: " . $this->tag . "\n\n";
    }

}

$post1 = new Post("La crisi climatica", new Attualità(), "ambiente");
$post2 = new Post("La finale di Champions League", new Sport(), "calcio");
$post3 = new Post("Il nuovo album di Taylor Swift", new Gossip(), "musica");
$post4 = new Post("La storia dell'antica Roma", new Storia(), "storia");
$post1->mostraArticolo();
$post2->mostraArticolo();
$post3->mostraArticolo();
$post4->mostraArticolo();
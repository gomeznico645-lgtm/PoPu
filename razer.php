<?php
class pila {
    private $Animales = array();  
    public function push($animal) { 
        array_push($this->Animales, $animal);
        echo "Animal '$animal' apilado.<br>"; 
    }

    public function pop() {
        if ($this->isEmpty()) {
            echo "la pila esta vacia, no se puede desapilar.<br>";  
            return null;
        } else {
            $elemento = array_pop($this->Animales);  
            echo "elemento '$elemento' desapilado.<br>"; 
            return $elemento;
        }
    }

    public function peek() {
        if ($this->isEmpty()) {
            echo "la pila esta vacia.<br>";
            return null;
        } else {  
            $top = end($this->Animales);  
            echo "el elemento en el tope es: '$top'.<br>";
            return $top;
        }
    }

    public function isEmpty() {
        return empty($this->Animales);   
    }

    public function mostrar() {
        if ($this->isEmpty()) {
            echo "la pila esta vacia.<br>";
        } else {
            echo "contenido de la pila (de base a tope):<br>";
            foreach ($this->Animales as $animal) { 
                echo "- $animal<br>";
            }
        }
    }
}

$pila = new pila();  

$pila->push("Ornitorrinco"); 
$pila->push("Pulpo");
$pila->push("Demonio de tasmania");
$pila->push("Loro");
$pila->push("Elefante");
$pila->push("Jirafa");

$pila->mostrar();  
?>
<?php

class Carta {
    public $valor;
    public $palo;

    public function __construct($valor, $palo) {
        $this->valor = $valor;
        $this->palo = $palo;
    }

    public function mostrar() {
        return $this->valor . " de " . $this->palo;
    }
}

class Mazo {
    public $palos = ["Corazones", "Diamantes", "Tréboles", "Picas"];
    public $valores = ["As", "2", "3", "4", "5", "6", "7", "8", "9", "10", "J", "Q", "K"];
    public $cartas = [];

    public function __construct() {
        $this->crearMazo();
    }

    public function crearMazo() {
        foreach ($this->palos as $palo) {
            foreach ($this->valores as $valor) {
                $carta = new Carta($valor, $palo);
                $this->cartas[] = $carta;
            }
        }
    }

    public function barajar() {
        shuffle($this->cartas);
    }

    public function repartir($cantidad) {
        $mano = array_slice($this->cartas, 0, $cantidad);

        $this->cartas = array_slice($this->cartas, $cantidad);
        return $mano;
    }
}

class Juego {
    public $mazo;
    public $mano;

    public function __construct() {
        $this->mazo = new Mazo();
        $this->mazo->barajar();
        $this->mano = $this->mazo->repartir(5);
    }

    public function mostrarMano() {
        foreach ($this->mano as $carta) {
            echo "Tienes " . $carta->mostrar() .PHP_EOL;
        }
    }

    public function evaluarMano() {
        $valoresMano = [];
        $palosMano = [];

        foreach ($this->mano as $carta) {
            $valoresMano[] = $carta->valor;
            $palosMano[] = $carta->palo;
        }

        $cuentaValores = array_count_values($valoresMano);
        $cuentaPalos = array_count_values($palosMano);

        $esColor = false;
        foreach ($cuentaPalos as $palo => $cantidad) {
            if ($cantidad == 5) {
                $esColor = true;
            }
        }

        $ordenValores = [
            "As" => 14, "K" => 13, "Q" => 12, "J" => 11,
            "10" => 10, "9" => 9, "8" => 8, "7" => 7, "6" => 6,
            "5" => 5, "4" => 4, "3" => 3, "2" => 2
        ];

        $numeros = [];
        foreach ($valoresMano as $v) {
            $numeros[] = $ordenValores[$v];
        }
        sort($numeros);

        $esEscalera = true;
        for ($i = 1; $i < count($numeros); $i++) {
            if ($numeros[$i] != $numeros[$i - 1] + 1) {
                $esEscalera = false;
                break;
            }
        }

        if ($esColor && $esEscalera && max($numeros) == 14) {
            echo "Tienes Escalera Real".PHP_EOL;
        } elseif ($esColor && $esEscalera) {
            echo "Tienes Escalera de Color".PHP_EOL;
        } elseif (in_array(4, $cuentaValores)) {
            echo "Tienes Póker".PHP_EOL;
        } elseif (in_array(3, $cuentaValores) && in_array(2, $cuentaValores)) {
            echo "Tienes Full House".PHP_EOL;
        } elseif ($esColor) {
            echo "Tienes Color".PHP_EOL;
        } elseif ($esEscalera) {
            echo "Tienes Escalera".PHP_EOL;
        } elseif (in_array(3, $cuentaValores)) {
            echo "Tienes Trío".PHP_EOL;
        } elseif (count(array_filter($cuentaValores, function ($c) { return $c == 2; })) == 2) {
            echo "Tienes Dos Pares".PHP_EOL;
        } elseif (in_array(2, $cuentaValores)) {
            echo "Tienes Un Par".PHP_EOL;
        } else {
            
            $maxValor = max($numeros);
            $cartaAlta = "";
            foreach ($ordenValores as $clave => $valor) {
                if ($valor == $maxValor) {
                    $cartaAlta = $clave;
                }
            }
            echo "Carta Alta: " . $cartaAlta .PHP_EOL;
        }
    }
}

$juego = new Juego();
$juego->mostrarMano();
$juego->evaluarMano();
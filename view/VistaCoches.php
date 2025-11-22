<?php

class VistaCoches {

    public function mensaje($txt) {
        echo "<p>$txt</p>";
    }

    public function mostrarCoche(Coche $coche) {
        echo "<p>{$coche->getMatricula()}: {$coche->getVelocidad()} km/h</p>";
    }

    public function mostrarLista($lista) {
        foreach($lista as $coche) {
            $this->mostrarCoche($coche);
        }
    }
}

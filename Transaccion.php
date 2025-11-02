<?php

class Transaccion {
    protected Libro $libro;
    protected string $usuario;
    protected DateTime $fechaPrestamo;

    public function __construct(Libro $libro, string $usuario) {
        $this->libro = $libro;
        $this->usuario = $usuario;
        $this->fechaPrestamo = new DateTime();
    }

    public function getDetalle(): string {
        return "Préstamo del libro '{$this->libro->getTitulo()}' al usuario {$this->usuario} en la fecha {$this->fechaPrestamo->format('Y-m-d')}.";
    }
}


class TransaccionMulta extends Transaccion {
    private float $montoMulta;

    public function setMontoMulta(float $monto) {
        $this->montoMulta = $monto;
    }
    

    public function getDetalle(): string {
        $base = parent::getDetalle();
        if (isset($this->montoMulta)) {
            return $base . " Se aplica una multa de {$this->montoMulta}$.";
        }
        return $base;
    }
}
?>
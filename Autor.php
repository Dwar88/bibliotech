<?php

class Autor {
    private string $id;
    private string $nombre;
    private string $nacionalidad;

    public function __construct(string $id, string $nombre, string $nacionalidad) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->nacionalidad = $nacionalidad;
    }


    public function getNombre(): string {
        return $this->nombre;
    }

    public function getId(): string {
        return $this->id;
    }
}
?>
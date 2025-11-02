<?php

class Libro {
    private string $isbn;
    private string $titulo;
    private Autor $autor;
    private string $categoria;
    private bool $disponible; 

    public function __construct(string $isbn, string $titulo, Autor $autor, string $categoria) {
        $this->isbn = $isbn;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->disponible = true; 
    }

    
    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getAutor(): Autor {
        return $this->autor;
    }

    public function getCategoria(): string {
        return $this->categoria;
    }

    public function isDisponible(): bool {
        return $this->disponible;
    }

    
    public function prestar(): bool {
        if ($this->disponible) {
            $this->disponible = false;
            return true;
        }
        return false;
    }
    
    public function devolver(): void {
        $this->disponible = true;
    }
}
?>
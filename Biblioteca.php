<?php

class Biblioteca {
    private array $libros = [];
    private array $autores = [];
    private array $transacciones = [];


    public function agregarLibro(Libro $libro): void {
        $this->libros[] = $libro;

        $autorId = $libro->getAutor()->getId();
        if (!isset($this->autores[$autorId])) {
            $this->autores[$autorId] = $libro->getAutor();
        }
        echo "Libro '{$libro->getTitulo()}' agregado.\n";
    }


    public function buscarLibros(string $criterio, string $valor): array {
        $resultados = [];
        $valor = strtolower($valor);

        foreach ($this->libros as $libro) {
            $match = false;

            if ($criterio === 'titulo' && str_contains(strtolower($libro->getTitulo()), $valor)) {
                $match = true;
            } 

            elseif ($criterio === 'autor' && str_contains(strtolower($libro->getAutor()->getNombre()), $valor)) {
                $match = true;
            } 

            elseif ($criterio === 'categoria' && str_contains(strtolower($libro->getCategoria()), $valor)) {
                $match = true;
            }

            if ($match) {
                $resultados[] = $libro;
            }
        }
        return $resultados;
    }


    public function prestarLibro(string $titulo, string $usuarioId): string {

        $librosEncontrados = $this->buscarLibros('titulo', $titulo);
        
        if (empty($librosEncontrados)) {
            return "Error: Libro '{$titulo}' no encontrado.";
        }

        $libroAPrestar = $librosEncontrados[0]; 


        if (!$libroAPrestar->isDisponible()) {
            return "Error: Libro '{$libroAPrestar->getTitulo()}' no está disponible.";
        }

        
        if ($libroAPrestar->prestar()) {
            $transaccion = new Transaccion($libroAPrestar, $usuarioId);
            $this->transacciones[] = $transaccion;
            return "Préstamo exitoso. " . $transaccion->getDetalle();
        }
        return "Error desconocido al intentar prestar el libro.";
    }

    
}
?>
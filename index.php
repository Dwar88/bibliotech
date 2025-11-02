<?php

require_once 'Autor.php';
require_once 'Libro.php';
require_once 'Transaccion.php';
require_once 'Biblioteca.php';

echo "=== Sistema de Gestión de Libros (POO) ===\n";


$biblioteca = new Biblioteca();


$autor1 = new Autor("A001", "Gabriel Garcia Marquez", "Colombiano");
$autor2 = new Autor("A002", "Isabel Allende", "Chilena");

$libro1 = new Libro("ISBN001", "Cien años de soledad", $autor1, "Ficción Mágica");
$libro2 = new Libro("ISBN002", "El amor en los tiempos del cólera", $autor1, "Romance");
$libro3 = new Libro("ISBN003", "La casa de los espíritus", $autor2, "Ficción");


$biblioteca->agregarLibro($libro1);
$biblioteca->agregarLibro($libro2);
$biblioteca->agregarLibro($libro3);

echo "\n--- Búsqueda de Libros ---\n";


$resultadosAutor = $biblioteca->buscarLibros('autor', 'Allende');
echo "Búsqueda por Autor 'Allende': " . count($resultadosAutor) . " resultados.\n";
foreach ($resultadosAutor as $libro) {
    echo " -> [{$libro->getCategoria()}] {$libro->getTitulo()} (Disponible: " . ($libro->isDisponible() ? 'Sí' : 'No') . ")\n";
}


echo "\n--- Préstamo de Libros ---\n";
echo $biblioteca->prestarLibro("Cien años de soledad", "Usuario_101") . "\n";
echo $biblioteca->prestarLibro("La casa de los espíritus", "Usuario_102") . "\n";


echo "\n--- Segundo Intento de Préstamo ---\n";
echo $biblioteca->prestarLibro("Cien años de soledad", "Usuario_103") . "\n";
?>
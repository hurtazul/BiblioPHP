<?php
    // Excepción base de la aplicación: todas las demás heredan de ella.
    class BibliotecaException extends Exception {}

    // Se lanza cuando un dato no cumple las reglas (titulo vacio, email mal escrito..)
    class ValidacionException extends BibliotecaException {}

    // Se lanza cuando se busca un id que no existe en el archivo JSON
    class NoEncontradoException extends BibliotecaException {}

    // Se lanza cuando se intenta prestar un libro que ya está prestado
    class NoDisponibleExeception extends BibliotecaException {}

    // Mejora 2: se lanza cuando un socio ya tiene el máximo de préstamos activos
    class LimitePrestamosException extends BibliotecaException {}
?>
<?php

    // Clase de servicio: contiene las reglas de negocio que afectan
    // a varias entidades.

    class Biblioteca {

        public const MAX_PRESTAMOS = 3;
        private Repositorio $libros;
        private Repositorio $socios;
        private Repositorio $prestamos;

        public function __construct(Repositorio $libros, Repositorio $socios, Repositorio $prestamos)
        {
            $this->libros = $libros;
            $this->socios = $socios;
            $this->prestamos = $prestamos;
        }

        public function prestar(int $libroId, int $socioId) : Prestamo {
            $libro = $this->libros->buscar($libroId);
            $socio = $this->socios->buscar($socioId); // Lanza NoEncontradoException si el socio no existe

            // Mejora 2: se comprueba el límite antes de modificar nada
            if ($this->contarPrestamosActivos($socioId) >= self::MAX_PRESTAMOS) {
                throw new LimitePrestamosException("{$socio->getNombre()} ya tiene " . self::MAX_PRESTAMOS . " préstamos activos");
            }

            $libro->marcarPrestado(); // Lanza NodisponibleException si ya está prestado
            $this->libros->guardar($libro);

            $prestamo = new Prestamo($libroId, $socioId);
            $this->prestamos->guardar($prestamo);

            return $prestamo;
        }

        public function devolver(int $prestamoId):void {
            $prestamo = $this->prestamos->buscar($prestamoId);
            $prestamo->registrarDevolucion();
            $this->prestamos->guardar($prestamo);

            $libro = $this->libros->buscar($prestamo->getLibroId());
            $libro->marcarDevuelto();
            $this->libros->guardar($libro);
        }
        public function prestamosActivos(): array {
            return array_values(array_filter($this->prestamos->todos(), fn(Prestamo $p) => $p->estaActivo()));
        }

        public function contarPrestamosActivos(int $socioId): int {
            $total = 0;
            foreach ($this->prestamosActivos() as $prestamo) {
                if ($prestamo->getSocioId() === $socioId) {
                    $total++;
                }
            }
            return $total;
        }

        public function eliminarSocio(int $socioId): void {
            foreach ($this->prestamosActivos() as $prestamo) {
                if($prestamo->getSocioId() === $socioId) {
                    throw new BibliotecaException("No se puede eliminar un socio con préstamos activos.");
                }
            }
            $this->socios->eliminar($socioId);
        }
    }

    
?>
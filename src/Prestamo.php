<?php

    class Prestamo extends Entidad {

        // Mejora 3: días dura un préstamo
        public const DIAS_PRESTAMO = 15;
        private int $libroId;
        private int $socioId;
        private string $fechaPrestamo;
        private ?string $fechaDevolucion = null;

        public function __construct(int $libroId, int $socioId, ?string $fechaPrestamo = null){
            $this->libroId = $libroId;
            $this->socioId = $socioId;
            //Si no indica fecha, se usa la de hoy.
            $this->fechaPrestamo = $fechaPrestamo ?? date('d-m-Y');        
        }

        public function getLibroId(): int {
            return $this->libroId;
        }

        public function getSocioId(): int {
            return $this->socioId;
        }

        public function getFechaPrestamo(): string {
            return $this->fechaPrestamo;
        }

        public function getFechaDevolucion(): string {
            return $this->fechaDevolucion;
        }

        // Mejora 3: fecha límite = fecha de préstamos + DIAS PRESTAMO
        public function getFechaLimite(): DateTimeImmutable {
             return (new DateTimeImmutable($this->fechaPrestamo))
                ->modify('+' . self::DIAS_PRESTAMO . ' days');
        }

        /*
            $f->modify('+1 day');
            $f->modify('-2 weeks');
            $f->modify('+3 months');
            $f->modify('+1 year');
            $f->modify('next monday');
            $f->modify('last day of this month');
            $f->modify('first day of next month');
            $f->modify('17:30');
        */

        // Mejora 3: un préstamos está vencido si sigue activo y la fecha de hoy es posterior a la fecha límite
        public function estaVencido(?string $hoy = null): bool {
            $hoy = $hoy ?? date('Y-m-d');
            return $this->estaActivo() && $hoy > $this->getFechaLimite(); 
        }
        
        public function estaActivo(): bool {
            return $this->fechaDevolucion === null;
        }

        public function registrarDevolucion():void {
            if(!$this->estaActivo()) {
                throw new BibliotecaException("Este prestamo ya estaba devuelto");
            }
            $this->fechaDevolucion = date('d-m-Y');
        }

        public function toArray():array {
            return [
                'id'=>$this->id,
                'libroId'=>$this->libroId,
                'socioId'=>$this->socioId,
                'fechaPrestamo'=>$this->fechaPrestamo,
                'fechaDevolucion'=>$this->fechaDevolucion,
            ];
        }

        public static function fromArray(array $datos): Prestamo {
            $prestamo = new Prestamo ((int)$datos['libroId'], (int)$datos['socioId'], $datos['fechaPrestamo']);
            $prestamo->setId((int)$datos['id']);
            $prestamo->fechaDevolucion = $datos['fechaDevolucion'];
            return $prestamo;
        }
    }
?>
<?php
    require_once __DIR__ . '/../bootstrap.php';

    $tituloPagina = "Préstamos";
    $mensaje = '';
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            if ($_POST['accion'] === 'prestar') {
                $prestamo = $biblioteca->prestar((int) $_POST['libroId'], (int) $_POST['socioId']);
                $mensaje = "Préstamo registrado con id {$prestamo->getId()}.";
            } elseif ($_POST['accion'] === "devolver") {
                $biblioteca->devolver((int) $_POST['id']);
                $mensaje = "Devolución registrada";
            }
        } catch (BibliotecaException $e) {
            $error = $e->getMessage();
        }
    }

    // Solo ofrecer los libros que estén disponibles
    $librosDiponibles = array_filter($repoLibros->todos(), fn(Libro $l) => $l->estaDisponible());
    $socios = $repoSocios->todos();
    $activos = $biblioteca->prestamosActivos();

    require __DIR__ . '/../vistas/cabecera.php';
?>
<h2>Nuevo préstamo</h2>
<form method="post" class="alta">
    <input type="hidden" name="accion" value="prestar">
    <select name="libroId" required>
        <option value="">-- Elige libro--</option>
        <?php foreach ($librosDiponibles as $libro): ?>
            <option value="<?= $libro->getId() ?>"><?= e($libro->getTitulo()) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="socioId" required>
        <option value="">-- Elige Socio --</option>
        <?php foreach ($socios as $socio): ?>
            <option value="<?=  $socio->getId() ?>"><?= e($socio->getNombre()) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Prestar</button>
</form>

<h2>Préstamos activos (<?= count($activos) ?>)</h2>
<table>
    <tr><th>Id</th><th>Lbro</th><th>Socio</th><th>Fecha</th><th>Fecha límite</th><th></th></tr>
    <?php foreach ($activos as $prestamo): ?>
        <tr class="<?= $prestamo->estaVencido() ? 'vencido' : ''?>">
            <td><?= $prestamo->getId() ?></td>
            <td><?= e($repoLibros->buscar($prestamo->getLibroId())->getTitulo()) ?></td>
            <td><?= e($repoSocios->buscar($prestamo->getSocioId())->getNombre()) ?></td>
            <td><?= e($prestamo->getFechaPrestamo()) ?></td>
            <td>
                <?= e($prestamo->getFechaLimite()->format('d-m-Y')) ?>
                <?php if ($prestamo->estaVencido()): ?>
                    <strong>VENCIDO</strong>
                <?php endif; ?>
            </td>
            <td>
                <form method="post">
                    <input type="hidden" name="accion" value="devolver">
                    <input type="hidden" name="id" value="<?= $prestamo->getId() ?>">
                    <button type="submit">Devolver</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . '/../vistas/pie.php';

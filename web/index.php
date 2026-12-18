<?php
require __DIR__ . '/db.php';

const VERSION = '2.0';

const PERSONAJES = [
    'Papá Noel' => '🎅',
    'Melchor'   => '👑',
    'Gaspar'    => '👑',
    'Baltasar'  => '👑',
    'Rudolph'   => '🦌',
    'Elfo navideño' => '🧝',
];

$db = conectar();
$errores = [];
$old = ['testigo' => '', 'personaje' => '', 'ciudad' => '', 'descripcion' => '', 'credibilidad' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Eliminar (ampliación)
    if (isset($_POST['eliminar'])) {
        eliminarAvistamiento($db, (int)$_POST['eliminar']);
        header('Location: index.php');
        exit;
    }

    foreach ($old as $campo => $_) {
        $old[$campo] = trim($_POST[$campo] ?? '');
    }

    foreach ($old as $campo => $valor) {
        if ($valor === '') {
            $errores[] = "El campo «$campo» es obligatorio.";
        }
    }
    if ($old['personaje'] !== '' && !array_key_exists($old['personaje'], PERSONAJES)) {
        $errores[] = 'Personaje no válido.';
    }
    if ($old['credibilidad'] !== '' && (!ctype_digit($old['credibilidad']) || $old['credibilidad'] < 1 || $old['credibilidad'] > 5)) {
        $errores[] = 'La credibilidad debe estar entre 1 y 5.';
    }
    if (mb_strlen($old['testigo']) > 50 || mb_strlen($old['ciudad']) > 80 || mb_strlen($old['descripcion']) > 500) {
        $errores[] = 'Algún campo supera la longitud máxima.';
    }

    if (!$errores) {
        insertarAvistamiento($db, $old);
        header('Location: index.php?ok=1');
        exit;
    }
}

$filtro = $_GET['personaje'] ?? '';
if (!array_key_exists($filtro, PERSONAJES)) {
    $filtro = '';
}

$todos = listarAvistamientos($db);
$lista = $filtro ? listarAvistamientos($db, $filtro) : $todos;
$total = count($todos);
$ultimo = $todos[0] ?? null;

// Ranking de personajes
$ranking = [];
foreach ($todos as $a) {
    $ranking[$a['personaje']] = ($ranking[$a['personaje']] ?? 0) + 1;
}
arsort($ranking);

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Radar de Navidad</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="nieve" aria-hidden="true"></div>

<header>
    <h1>🎄 Radar de Navidad 🎄</h1>
    <p>Registra los avistamientos de los personajes más esperados</p>
    <p class="version">Versión 2.0</p>
    <p id="cuenta"></p>
</header>

<main>
    <section class="resumen">
        <div class="tarjeta">
            <span class="num"><?= $total ?></span>
            <span>avistamientos</span>
        </div>
        <div class="tarjeta">
            <?php if ($ultimo): ?>
                <span class="num"><?= PERSONAJES[$ultimo['personaje']] ?? '' ?></span>
                <span>Último: <strong><?= e($ultimo['personaje']) ?></strong> en <?= e($ultimo['ciudad']) ?></span>
            <?php else: ?>
                <span class="num">❄️</span>
                <span>Aún no hay avistamientos</span>
            <?php endif; ?>
        </div>
        <div class="tarjeta">
            <strong>🏆 Ranking</strong>
            <?php if ($ranking): foreach ($ranking as $p => $n): ?>
                <span><?= PERSONAJES[$p] ?? '' ?> <?= e($p) ?>: <?= $n ?></span>
            <?php endforeach; else: ?>
                <span>—</span>
            <?php endif; ?>
        </div>
    </section>

    <section class="formulario">
        <h2>🔭 Nuevo avistamiento</h2>
        <?php if (isset($_GET['ok'])): ?>
            <p class="ok">¡Avistamiento registrado! 🎁</p>
        <?php endif; ?>
        <?php if ($errores): ?>
            <ul class="error">
                <?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <form method="post" action="index.php">
            <label>Testigo (nombre o alias)
                <input type="text" name="testigo" maxlength="50" required value="<?= e($old['testigo']) ?>">
            </label>
            <label>Personaje
                <select name="personaje" required>
                    <option value="">-- Elige --</option>
                    <?php foreach (PERSONAJES as $nombre => $icono): ?>
                        <option value="<?= e($nombre) ?>" <?= $old['personaje'] === $nombre ? 'selected' : '' ?>>
                            <?= $icono ?> <?= e($nombre) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Ciudad o localidad
                <input type="text" name="ciudad" maxlength="80" required value="<?= e($old['ciudad']) ?>">
            </label>
            <label>Descripción
                <textarea name="descripcion" rows="3" maxlength="500" required><?= e($old['descripcion']) ?></textarea>
            </label>
            <label>Credibilidad (1-5)
                <select name="credibilidad" required>
                    <option value="">-- Elige --</option>
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <option value="<?= $i ?>" <?= $old['credibilidad'] == $i ? 'selected' : '' ?>><?= str_repeat('⭐', $i) ?></option>
                    <?php endfor; ?>
                </select>
            </label>
            <button type="submit">Registrar 🎅</button>
        </form>
    </section>

    <section>
        <h2>📜 Avistamientos</h2>
        <form method="get" class="filtro">
            <label>Filtrar:
                <select name="personaje" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <?php foreach (PERSONAJES as $nombre => $icono): ?>
                        <option value="<?= e($nombre) ?>" <?= $filtro === $nombre ? 'selected' : '' ?>><?= $icono ?> <?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>

        <div class="lista">
        <?php if (!$lista): ?>
            <p>No hay avistamientos que mostrar.</p>
        <?php endif; ?>
        <?php foreach ($lista as $a): ?>
            <article class="aviso">
                <div class="icono"><?= PERSONAJES[$a['personaje']] ?? '🎁' ?></div>
                <div>
                    <h3><?= e($a['personaje']) ?> · <?= e($a['ciudad']) ?></h3>
                    <p><?= nl2br(e($a['descripcion'])) ?></p>
                    <small>
                        Testigo: <strong><?= e($a['testigo']) ?></strong> ·
                        <?= str_repeat('⭐', (int)$a['credibilidad']) ?> ·
                        <?= e($a['fecha']) ?>
                    </small>
                </div>
                <form method="post" onsubmit="return confirm('¿Eliminar este testimonio?')">
                    <input type="hidden" name="eliminar" value="<?= (int)$a['id'] ?>">
                    <button class="borrar" title="Eliminar">🗑️</button>
                </form>
            </article>
        <?php endforeach; ?>
        </div>
    </section>
</main>

<footer>Radar de Navidad · Versión <?= VERSION ?></footer>
<script src="app.js"></script>
</body>
</html>

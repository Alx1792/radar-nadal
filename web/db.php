<?php
// Conexión a SQLite y creación de la tabla si no existe.
function conectar(): PDO
{
    $ruta = getenv('DB_PATH') ?: '/datos/navidad.sqlite';
    $conexion = new PDO("sqlite:" . $ruta);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $conexion->exec("CREATE TABLE IF NOT EXISTS avistamientos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        testigo TEXT NOT NULL,
        personaje TEXT NOT NULL,
        ciudad TEXT NOT NULL,
        descripcion TEXT NOT NULL,
        credibilidad INTEGER NOT NULL,
        fecha TEXT NOT NULL
    )");

    return $conexion;
}

function insertarAvistamiento(PDO $db, array $d): void
{
    $sql = "INSERT INTO avistamientos (testigo, personaje, ciudad, descripcion, credibilidad, fecha)
            VALUES (:testigo, :personaje, :ciudad, :descripcion, :credibilidad, :fecha)";
    $st = $db->prepare($sql);
    $st->execute([
        ':testigo'      => $d['testigo'],
        ':personaje'    => $d['personaje'],
        ':ciudad'       => $d['ciudad'],
        ':descripcion'  => $d['descripcion'],
        ':credibilidad' => (int)$d['credibilidad'],
        ':fecha'        => date('Y-m-d H:i:s'),
    ]);
}

function listarAvistamientos(PDO $db, string $personaje = ''): array
{
    if ($personaje !== '') {
        $st = $db->prepare("SELECT * FROM avistamientos WHERE personaje = :p ORDER BY fecha DESC, id DESC");
        $st->execute([':p' => $personaje]);
        return $st->fetchAll();
    }
    return $db->query("SELECT * FROM avistamientos ORDER BY fecha DESC, id DESC")->fetchAll();
}

function eliminarAvistamiento(PDO $db, int $id): void
{
    $st = $db->prepare("DELETE FROM avistamientos WHERE id = :id");
    $st->execute([':id' => $id]);
}

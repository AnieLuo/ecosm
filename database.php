<?php
// database.php
declare(strict_types=1);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ecosm');
define('DB_USER', 'root');
define('DB_PASS', ''); // en WAMP por defecto está vacío

class Database {
    private static $pdo = null;

    public static function connect(): PDO {
        if (self::$pdo === null) {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ];
            try {
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                die("Error de conexión a la base de datos: " . $e->getMessage());
            }
        }
        return self::$pdo;
    }

    // --- Funciones de acceso a datos ---
    public static function getNoticias(int $limit = 5): array {
        $pdo = self::connect();
        $stmt = $pdo->prepare("SELECT * FROM noticias ORDER BY fecha_publicacion DESC LIMIT :lim");
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getMetricasUltimosDias(int $dias = 7): array {
        $pdo = self::connect();
        $stmt = $pdo->prepare("SELECT fecha, toneladas_recolectadas, toneladas_recicladas FROM metricas_basura WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL ? DAY) ORDER BY fecha ASC");
        $stmt->execute([$dias]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function buscarWiki(string $q, int $limit = 20): array {
        $pdo = self::connect();
        $stmt = $pdo->prepare("SELECT * FROM wiki WHERE nombre LIKE :q OR descripcion LIKE :q LIMIT :lim");
        $stmt->bindValue(':q', "%$q%", PDO::PARAM_STR);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getPuntos(): array {
        $pdo = self::connect();
        $stmt = $pdo->query("SELECT * FROM puntos");
        return $stmt->fetchAll();
    }

    public static function getPremios(): array {
        $pdo = self::connect();
        $stmt = $pdo->query("SELECT * FROM premios ORDER BY fecha_actualizacion DESC");
        return $stmt->fetchAll();
    }

    public static function guardarReporte(array $data): bool {
        $pdo = self::connect();
        $stmt = $pdo->prepare("INSERT INTO reportes (razon, descripcion, ubicacion, lat, lng, fotos) VALUES (:razon,:descripcion,:ubicacion,:lat,:lng,:fotos)");
        return $stmt->execute([
            ':razon' => $data['razon'],
            ':descripcion' => $data['descripcion'],
            ':ubicacion' => $data['ubicacion'] ?? null,
            ':lat' => $data['lat'] ?? null,
            ':lng' => $data['lng'] ?? null,
            ':fotos' => $data['fotos'] ?? null
        ]);
    }
}

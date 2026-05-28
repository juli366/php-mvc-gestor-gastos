<?php
class GastoModel {
    private PDO $db;

    public const CATEGORIAS_GASTO = [
        'alimentacion' => ['label' => 'Alimentación', 'icon' => 'bi-basket',        'color' => '#e94560'],
        'transporte'   => ['label' => 'Transporte',   'icon' => 'bi-bus-front',     'color' => '#0f3460'],
        'vivienda'     => ['label' => 'Vivienda',     'icon' => 'bi-house',         'color' => '#6f42c1'],
        'salud'        => ['label' => 'Salud',        'icon' => 'bi-heart-pulse',   'color' => '#20c997'],
        'ocio'         => ['label' => 'Ocio',         'icon' => 'bi-controller',    'color' => '#fd7e14'],
        'educacion'    => ['label' => 'Educación',    'icon' => 'bi-book',          'color' => '#0dcaf0'],
        'otros_gasto'  => ['label' => 'Otros',        'icon' => 'bi-three-dots',    'color' => '#6c757d'],
    ];

    public const CATEGORIAS_INGRESO = [
        'salario'      => ['label' => 'Salario',      'icon' => 'bi-briefcase',     'color' => '#198754'],
        'freelance'    => ['label' => 'Freelance',    'icon' => 'bi-laptop',        'color' => '#0d6efd'],
        'venta'        => ['label' => 'Venta',        'icon' => 'bi-bag-check',     'color' => '#fd7e14'],
        'inversion'    => ['label' => 'Inversión',    'icon' => 'bi-graph-up-arrow','color' => '#6f42c1'],
        'otros_ingreso'=> ['label' => 'Otros',        'icon' => 'bi-plus-circle',   'color' => '#20c997'],
    ];

    public function __construct() {
        $this->db = new PDO('sqlite:' . __DIR__ . '/../db/gastos.sqlite');
        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS gastos (
                id          INTEGER PRIMARY KEY AUTOINCREMENT,
                descripcion TEXT    NOT NULL,
                monto       REAL    NOT NULL,
                categoria   TEXT    NOT NULL DEFAULT 'otros_gasto',
                tipo        TEXT    NOT NULL DEFAULT 'gasto',
                fecha       TEXT    NOT NULL DEFAULT (date('now','localtime'))
            )
        ");
        // Migración: agregar columna tipo si no existe
        try {
            $this->db->exec("ALTER TABLE gastos ADD COLUMN tipo TEXT NOT NULL DEFAULT 'gasto'");
        } catch (PDOException) {}
    }

    public function todos(string $mes): array {
        $stmt = $this->db->prepare("
            SELECT * FROM gastos
            WHERE strftime('%Y-%m', fecha) = ?
            ORDER BY fecha DESC, id DESC
        ");
        $stmt->execute([$mes]);
        return $stmt->fetchAll();
    }

    public function resumenGastos(string $mes): array {
        $stmt = $this->db->prepare("
            SELECT categoria, SUM(monto) as total, COUNT(*) as cantidad
            FROM gastos
            WHERE strftime('%Y-%m', fecha) = ? AND tipo = 'gasto'
            GROUP BY categoria ORDER BY total DESC
        ");
        $stmt->execute([$mes]);
        return $stmt->fetchAll();
    }

    public function totalGastos(string $mes): float {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(monto),0) FROM gastos WHERE strftime('%Y-%m', fecha)=? AND tipo='gasto'");
        $stmt->execute([$mes]);
        return (float)$stmt->fetchColumn();
    }

    public function totalIngresos(string $mes): float {
        $stmt = $this->db->prepare("SELECT COALESCE(SUM(monto),0) FROM gastos WHERE strftime('%Y-%m', fecha)=? AND tipo='ingreso'");
        $stmt->execute([$mes]);
        return (float)$stmt->fetchColumn();
    }

    public function mesesDisponibles(): array {
        return $this->db->query("
            SELECT DISTINCT strftime('%Y-%m', fecha) as mes FROM gastos ORDER BY mes DESC
        ")->fetchAll(PDO::FETCH_COLUMN);
    }

    public function crear(string $descripcion, float $monto, string $categoria, string $fecha, string $tipo = 'gasto'): void {
        $stmt = $this->db->prepare("INSERT INTO gastos (descripcion, monto, categoria, fecha, tipo) VALUES (?,?,?,?,?)");
        $stmt->execute([trim($descripcion), $monto, $categoria, $fecha, $tipo]);
    }

    public function eliminar(int $id): void {
        $this->db->prepare("DELETE FROM gastos WHERE id=?")->execute([$id]);
    }
}

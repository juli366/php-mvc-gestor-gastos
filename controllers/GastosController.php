<?php
require_once __DIR__ . '/../models/GastoModel.php';

class GastosController {
    private GastoModel $model;

    public function __construct() {
        $this->model = new GastoModel();
    }

    public function index(): void {
        $pageTitle    = 'Gestor de Gastos';
        $pageSubtitle = 'Registra y analiza tus gastos mensuales';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
            $desc  = trim($_POST['descripcion'] ?? '');
            $monto = floatval($_POST['monto'] ?? 0);
            $cat   = $_POST['categoria'] ?? 'otros';
            $fecha = $_POST['fecha'] ?? date('Y-m-d');
            if ($desc && $monto > 0) {
                $this->model->crear($desc, $monto, $cat, $fecha);
            }
            header('Location: index.php?mes=' . substr($fecha, 0, 7));
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
            $this->model->eliminar((int)($_POST['id'] ?? 0));
            header('Location: index.php?mes=' . ($_POST['mes'] ?? date('Y-m')));
            exit;
        }

        $mes        = $_GET['mes'] ?? date('Y-m');
        $gastos     = $this->model->todos($mes);
        $resumen    = $this->model->resumenPorCategoria($mes);
        $totalMes   = $this->model->totalMes($mes);
        $meses      = $this->model->mesesDisponibles();
        $categorias = GastoModel::CATEGORIAS;

        if (!in_array($mes, $meses) && !empty($meses)) {
            $meses = array_unique(array_merge([$mes], $meses));
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/gastos/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}

<?php
require_once __DIR__ . '/../models/GastoModel.php';

class GastosController {
    private GastoModel $model;

    public function __construct() { $this->model = new GastoModel(); }

    public function index(): void {
        $pageTitle    = 'Gestor de Gastos';
        $pageSubtitle = 'Registra tus ingresos y gastos mensuales';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
            $desc  = trim($_POST['descripcion'] ?? '');
            $monto = floatval($_POST['monto'] ?? 0);
            $cat   = $_POST['categoria'] ?? 'otros_gasto';
            $fecha = $_POST['fecha']     ?? date('Y-m-d');
            $tipo  = $_POST['tipo']      ?? 'gasto';
            if ($desc && $monto > 0) {
                $this->model->crear($desc, $monto, $cat, $fecha, $tipo);
            }
            header('Location: index.php?mes=' . substr($fecha, 0, 7));
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
            $this->model->eliminar((int)($_POST['id'] ?? 0));
            header('Location: index.php?mes=' . ($_POST['mes'] ?? date('Y-m')));
            exit;
        }

        $mes              = $_GET['mes'] ?? date('Y-m');
        $todos            = $this->model->todos($mes);
        $resumen          = $this->model->resumenGastos($mes);
        $totalGastos      = $this->model->totalGastos($mes);
        $totalIngresos    = $this->model->totalIngresos($mes);
        $balance          = $totalIngresos - $totalGastos;
        $meses            = $this->model->mesesDisponibles();
        $categoriasGasto  = GastoModel::CATEGORIAS_GASTO;
        $categoriasIngreso = GastoModel::CATEGORIAS_INGRESO;

        if (!in_array($mes, $meses)) {
            $meses = array_unique(array_merge([$mes], $meses));
            rsort($meses);
        }

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/gastos/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}

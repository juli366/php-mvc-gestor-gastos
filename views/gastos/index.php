<?php
$mesLabel = date('F Y', strtotime($mes . '-01'));
setlocale(LC_TIME, 'es_ES.UTF-8');
?>

<!-- Selector de mes + stats -->
<div class="row g-3 mb-4 align-items-start">
    <div class="col-md-4">
        <div class="stat-card p-4 text-center h-100 d-flex flex-column justify-content-center">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Total del mes</div>
            <div class="fw-bold text-danger" style="font-size:2.2rem;">$<?= number_format($totalMes, 2) ?></div>
            <div class="text-muted small mt-1"><?= date('F Y', strtotime($mes . '-01')) ?></div>
            <!-- Selector mes -->
            <form method="GET" action="index.php" class="mt-3">
                <select name="mes" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                    <?php
                    $opsMeses = array_unique(array_merge([$mes], $meses));
                    sort($opsMeses);
                    $opsMeses = array_reverse($opsMeses);
                    foreach ($opsMeses as $m):
                    ?>
                    <option value="<?= $m ?>" <?= $m === $mes ? 'selected' : '' ?>>
                        <?= date('F Y', strtotime($m . '-01')) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>

    <!-- Resumen por categoría -->
    <div class="col-md-8">
        <div class="app-card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-2 text-primary"></i>Por categoría</div>
            <div class="card-body py-3">
                <?php if (empty($resumen)): ?>
                    <p class="text-muted text-center mb-0">Sin gastos este mes.</p>
                <?php else: foreach ($resumen as $r):
                    $cat = $categorias[$r['categoria']] ?? $categorias['otros'];
                    $pct = $totalMes > 0 ? round(($r['total'] / $totalMes) * 100) : 0;
                ?>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:36px;height:36px;background:<?= $cat['color'] ?>20;">
                        <i class="bi <?= $cat['icon'] ?>" style="color:<?= $cat['color'] ?>"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold"><?= $cat['label'] ?></span>
                            <span class="text-muted">$<?= number_format($r['total'], 2) ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="progress" style="height:6px;border-radius:10px;">
                            <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $cat['color'] ?>;border-radius:10px;"></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Formulario -->
    <div class="col-lg-4">
        <div class="card app-card">
            <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Nuevo gasto</div>
            <div class="card-body">
                <form method="POST" action="index.php">
                    <input type="hidden" name="accion" value="crear">
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Descripción</label>
                        <input type="text" name="descripcion" class="form-control" placeholder="Ej: Almuerzo" maxlength="200" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Monto</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" name="monto" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Categoría</label>
                        <div class="row g-2">
                            <?php foreach ($categorias as $key => $cat): ?>
                            <div class="col-6">
                                <input type="radio" class="btn-check" name="categoria" id="cat_<?= $key ?>" value="<?= $key ?>" <?= $key === 'alimentacion' ? 'checked' : '' ?>>
                                <label class="btn btn-outline-secondary btn-sm w-100 text-start" for="cat_<?= $key ?>" style="font-size:.75rem;">
                                    <i class="bi <?= $cat['icon'] ?> me-1" style="color:<?= $cat['color'] ?>"></i><?= $cat['label'] ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary small text-uppercase">Fecha</label>
                        <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                        <i class="bi bi-plus-lg me-1"></i>Registrar gasto
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Lista de gastos -->
    <div class="col-lg-8">
        <div class="app-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-list-ul me-2 text-primary"></i>Gastos del mes</span>
                <span class="badge bg-primary rounded-pill"><?= count($gastos) ?></span>
            </div>
            <div class="card-body p-0" style="max-height:520px;overflow-y:auto;">
                <?php if (empty($gastos)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size:3rem;opacity:.2;"></i>
                    <p class="mt-3 mb-0">Sin gastos registrados este mes.</p>
                </div>
                <?php else: foreach ($gastos as $i => $g):
                    $cat = $categorias[$g['categoria']] ?? $categorias['otros'];
                ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3 <?= $i > 0 ? 'border-top' : '' ?>"
                     style="transition:.15s;" onmouseover="this.style.background='#f8f9ff'" onmouseout="this.style.background=''">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:40px;height:40px;background:<?= $cat['color'] ?>20;">
                        <i class="bi <?= $cat['icon'] ?>" style="color:<?= $cat['color'] ?>"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small"><?= htmlspecialchars($g['descripcion']) ?></div>
                        <div class="text-muted" style="font-size:.72rem;">
                            <span class="me-2"><?= $cat['label'] ?></span>
                            <i class="bi bi-calendar3 me-1"></i><?= $g['fecha'] ?>
                        </div>
                    </div>
                    <div class="fw-bold text-danger me-2">$<?= number_format($g['monto'], 2) ?></div>
                    <form method="POST" action="index.php" class="mb-0">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id" value="<?= $g['id'] ?>">
                        <input type="hidden" name="mes" value="<?= $mes ?>">
                        <button type="submit" class="btn btn-link text-danger p-0"
                                onclick="return confirm('¿Eliminar este gasto?')">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </form>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

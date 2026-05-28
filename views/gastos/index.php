<?php
$gastos   = array_filter($todos, fn($r) => $r['tipo'] === 'gasto');
$ingresos = array_filter($todos, fn($r) => $r['tipo'] === 'ingreso');
$todasCats = array_merge($categoriasGasto, $categoriasIngreso);
?>

<!-- Balance superior -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card p-4 text-center" style="border-left:4px solid #198754;">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Ingresos</div>
            <div class="fw-bold text-success" style="font-size:1.8rem;">$<?= number_format($totalIngresos, 2) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card p-4 text-center" style="border-left:4px solid #e94560;">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Gastos</div>
            <div class="fw-bold text-danger" style="font-size:1.8rem;">$<?= number_format($totalGastos, 2) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card p-4 text-center" style="border-left:4px solid <?= $balance >= 0 ? '#0d6efd' : '#dc3545' ?>;">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Balance</div>
            <div class="fw-bold <?= $balance >= 0 ? 'text-primary' : 'text-danger' ?>" style="font-size:1.8rem;">
                <?= $balance >= 0 ? '+' : '' ?>$<?= number_format($balance, 2) ?>
            </div>
            <!-- Selector mes -->
            <form method="GET" action="index.php" class="mt-2">
                <select name="mes" class="form-select form-select-sm rounded-pill" onchange="this.form.submit()">
                    <?php foreach ($meses as $m): ?>
                    <option value="<?= $m ?>" <?= $m===$mes?'selected':'' ?>><?= date('F Y', strtotime($m.'-01')) ?></option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>
</div>

<div class="row g-4">

    <!-- Formularios en tabs -->
    <div class="col-lg-4">
        <div class="card app-card">
            <div class="card-header p-0 border-0">
                <ul class="nav nav-tabs nav-fill" id="formTab">
                    <li class="nav-item">
                        <button class="nav-link active rounded-top-start fw-semibold" data-bs-toggle="tab" data-bs-target="#tabGasto">
                            <i class="bi bi-dash-circle me-1 text-danger"></i>Gasto
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link rounded-top-end fw-semibold" data-bs-toggle="tab" data-bs-target="#tabIngreso">
                            <i class="bi bi-plus-circle me-1 text-success"></i>Ingreso
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body tab-content">

                <!-- Tab Gasto -->
                <div class="tab-pane fade show active" id="tabGasto">
                    <form method="POST" action="index.php">
                        <input type="hidden" name="accion" value="crear">
                        <input type="hidden" name="tipo"   value="gasto">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small text-uppercase">Descripción</label>
                            <input type="text" name="descripcion" class="form-control" placeholder="Ej: Almuerzo" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small text-uppercase">Monto</label>
                            <div class="input-group"><span class="input-group-text">$</span>
                                <input type="number" name="monto" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small text-uppercase">Categoría</label>
                            <div class="row g-2">
                                <?php foreach ($categoriasGasto as $key => $cat): ?>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="categoria" id="gcat_<?= $key ?>" value="<?= $key ?>" <?= $key==='alimentacion'?'checked':'' ?>>
                                    <label class="btn btn-outline-secondary btn-sm w-100 text-start" for="gcat_<?= $key ?>" style="font-size:.75rem;">
                                        <i class="bi <?= $cat['icon'] ?> me-1" style="color:<?= $cat['color'] ?>"></i><?= $cat['label'] ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small text-uppercase">Fecha</label>
                            <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <button type="submit" class="btn btn-danger w-100 rounded-pill py-2">
                            <i class="bi bi-dash-circle me-1"></i>Registrar gasto
                        </button>
                    </form>
                </div>

                <!-- Tab Ingreso -->
                <div class="tab-pane fade" id="tabIngreso">
                    <form method="POST" action="index.php">
                        <input type="hidden" name="accion" value="crear">
                        <input type="hidden" name="tipo"   value="ingreso">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small text-uppercase">Descripción</label>
                            <input type="text" name="descripcion" class="form-control" placeholder="Ej: Sueldo del mes" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small text-uppercase">Monto</label>
                            <div class="input-group"><span class="input-group-text">$</span>
                                <input type="number" name="monto" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small text-uppercase">Categoría</label>
                            <div class="row g-2">
                                <?php foreach ($categoriasIngreso as $key => $cat): ?>
                                <div class="col-6">
                                    <input type="radio" class="btn-check" name="categoria" id="icat_<?= $key ?>" value="<?= $key ?>" <?= $key==='salario'?'checked':'' ?>>
                                    <label class="btn btn-outline-secondary btn-sm w-100 text-start" for="icat_<?= $key ?>" style="font-size:.75rem;">
                                        <i class="bi <?= $cat['icon'] ?> me-1" style="color:<?= $cat['color'] ?>"></i><?= $cat['label'] ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary small text-uppercase">Fecha</label>
                            <input type="date" name="fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 rounded-pill py-2">
                            <i class="bi bi-plus-circle me-1"></i>Registrar ingreso
                        </button>
                    </form>
                </div>

            </div>
        </div>

        <!-- Resumen gastos por categoría -->
        <?php if (!empty($resumen)): ?>
        <div class="card app-card mt-4">
            <div class="card-header"><i class="bi bi-pie-chart me-2 text-primary"></i>Gastos por categoría</div>
            <div class="card-body py-3">
                <?php foreach ($resumen as $r):
                    $cat = $categoriasGasto[$r['categoria']] ?? ['icon'=>'bi-three-dots','color'=>'#6c757d','label'=>$r['categoria']];
                    $pct = $totalGastos > 0 ? round(($r['total'] / $totalGastos) * 100) : 0;
                ?>
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px;background:<?= $cat['color'] ?>20;">
                        <i class="bi <?= $cat['icon'] ?>" style="color:<?= $cat['color'] ?>;font-size:.85rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold"><?= $cat['label'] ?></span>
                            <span class="text-muted">$<?= number_format($r['total'],2) ?> (<?= $pct ?>%)</span>
                        </div>
                        <div class="progress" style="height:5px;border-radius:10px;">
                            <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $cat['color'] ?>;border-radius:10px;"></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Lista de movimientos -->
    <div class="col-lg-8">
        <div class="app-card" style="border:none;border-radius:16px;box-shadow:0 4px 24px rgba(0,0,0,.08);overflow:hidden;">
            <div class="card-header d-flex justify-content-between align-items-center" style="background:#fff;border-bottom:1px solid #f0f0f0;padding:1.25rem 1.5rem;font-weight:600;">
                <span><i class="bi bi-list-ul me-2 text-primary"></i>Movimientos del mes</span>
                <span class="badge bg-primary rounded-pill"><?= count($todos) ?></span>
            </div>
            <div style="max-height:600px;overflow-y:auto;">
                <?php if (empty($todos)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox" style="font-size:3rem;opacity:.2;"></i>
                    <p class="mt-3 mb-0">Sin movimientos este mes.</p>
                </div>
                <?php else: foreach ($todos as $i => $g):
                    $esIngreso = $g['tipo'] === 'ingreso';
                    $cat = $esIngreso
                        ? ($categoriasIngreso[$g['categoria']] ?? ['icon'=>'bi-plus-circle','color'=>'#198754','label'=>'Ingreso'])
                        : ($categoriasGasto[$g['categoria']]   ?? ['icon'=>'bi-three-dots', 'color'=>'#6c757d','label'=>'Gasto']);
                ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3 <?= $i>0?'border-top':'' ?>"
                     style="transition:.15s;" onmouseover="this.style.background='#f8f9ff'" onmouseout="this.style.background=''">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:42px;height:42px;background:<?= $cat['color'] ?>20;">
                        <i class="bi <?= $cat['icon'] ?>" style="color:<?= $cat['color'] ?>"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold small"><?= htmlspecialchars($g['descripcion']) ?></div>
                        <div class="text-muted" style="font-size:.72rem;">
                            <span class="badge rounded-pill me-1" style="background:<?= $cat['color'] ?>20;color:<?= $cat['color'] ?>;font-size:.65rem;"><?= $cat['label'] ?></span>
                            <i class="bi bi-calendar3 me-1"></i><?= $g['fecha'] ?>
                        </div>
                    </div>
                    <div class="fw-bold me-2 <?= $esIngreso ? 'text-success' : 'text-danger' ?>">
                        <?= $esIngreso ? '+' : '-' ?>$<?= number_format($g['monto'], 2) ?>
                    </div>
                    <form method="POST" action="index.php" class="mb-0">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="id"    value="<?= $g['id'] ?>">
                        <input type="hidden" name="mes"   value="<?= $mes ?>">
                        <button type="submit" class="btn btn-link text-danger p-0"
                                onclick="return confirm('¿Eliminar este registro?')">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </form>
                </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

</div>

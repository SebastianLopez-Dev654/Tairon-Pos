<?php
session_start();
if (!isset($_SESSION['tairon_user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../app/Repositories/JsonStoreRepository.php';
require_once __DIR__ . '/../app/Services/LocalCrudService.php';

use App\Repositories\JsonStoreRepository;
use App\Services\LocalCrudService;

$repo = new JsonStoreRepository(__DIR__ . '/../storage/app/mock');
$crud = new LocalCrudService($repo);
$user = $_SESSION['tairon_user'];

$module = $_GET['module'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

function redirectTo(string $url): void {
    header('Location: ' . $url);
    exit;
}

function h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function money(float $value): string {
    return number_format($value, 2);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($module === 'products' && $action === 'store') {
        $crud->create('products', [
            'name' => trim($_POST['name'] ?? ''),
            'sku' => trim($_POST['sku'] ?? ''),
            'barcode' => trim($_POST['barcode'] ?? ''),
            'price' => (float)($_POST['price'] ?? 0),
            'cost' => (float)($_POST['cost'] ?? 0),
            'status' => trim($_POST['status'] ?? 'active'),
        ]);
        redirectTo('app.php?module=products');
    }

    if ($module === 'customers' && $action === 'store') {
        $crud->create('customers', [
            'name' => trim($_POST['name'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'status' => trim($_POST['status'] ?? 'active'),
        ]);
        redirectTo('app.php?module=customers');
    }
}

if ($action === 'delete' && isset($_GET['id'])) {
    if ($module === 'products') $crud->delete('products', (int)$_GET['id']);
    if ($module === 'customers') $crud->delete('customers', (int)$_GET['id']);
    redirectTo('app.php?module=' . $module);
}

$products = $repo->all('products');
$customers = $repo->all('customers');
$sales = $repo->all('sales');
$saleDetails = $repo->all('sale_details');
$inventories = $repo->all('inventories');
$inventoryMovements = $repo->all('inventory_movements');
$credits = $repo->all('credits');
$payments = $repo->all('payments');

$customersById = [];
foreach ($customers as $item) $customersById[$item['id']] = $item;
$productsById = [];
foreach ($products as $item) $productsById[$item['id']] = $item;

$totalSales = array_reduce($sales, fn($carry, $sale) => $carry + (float)$sale['total'], 0);
$totalCreditBalance = array_reduce($credits, fn($carry, $credit) => $carry + (float)$credit['balance'], 0);
$totalStock = array_reduce($inventories, fn($carry, $item) => $carry + (float)$item['stock'], 0);
$maxStock = max(1, ...array_map(fn($item) => (float)$item['stock'], $inventories ?: [['stock' => 1]]));

$menu = [
    'dashboard' => 'Dashboard',
    'products' => 'Productos',
    'customers' => 'Clientes',
    'sales' => 'Ventas',
    'inventories' => 'Inventario',
    'credits' => 'Créditos',
];
?><!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tairon POS Local</title>
<style>
:root{
  --bg:#07111f;
  --bg-soft:#0d1b2f;
  --panel:#0f1c31;
  --panel-2:#13243f;
  --line:rgba(148,163,184,.14);
  --text:#e5eefb;
  --muted:#91a4bf;
  --blue:#38bdf8;
  --blue-2:#60a5fa;
  --green:#22c55e;
  --violet:#8b5cf6;
  --rose:#f43f5e;
  --amber:#f59e0b;
}
*{box-sizing:border-box}
body{margin:0;font-family:Inter,Segoe UI,Arial,sans-serif;background:radial-gradient(circle at top right, rgba(56,189,248,.12), transparent 18%),radial-gradient(circle at bottom left, rgba(139,92,246,.10), transparent 20%),linear-gradient(180deg,#030712 0%,#07111f 45%,#0a1628 100%);color:var(--text)}
.layout{display:grid;grid-template-columns:290px 1fr;min-height:100vh}
.sidebar{padding:22px;background:linear-gradient(180deg,rgba(8,17,31,.98),rgba(10,20,38,.95));border-right:1px solid var(--line);position:relative}
.brand{padding:18px;border-radius:24px;background:linear-gradient(135deg,rgba(56,189,248,.14),rgba(139,92,246,.10));border:1px solid rgba(96,165,250,.18);margin-bottom:22px;box-shadow:0 18px 40px rgba(0,0,0,.25)}
.brand h1{margin:0;font-size:28px;letter-spacing:-.03em}.brand p{margin:8px 0 0;color:var(--muted);font-size:13px;line-height:1.5}
.nav{display:flex;flex-direction:column;gap:10px}
.nav a{position:relative;display:flex;align-items:center;gap:12px;padding:14px 16px;border-radius:16px;background:rgba(15,28,49,.75);border:1px solid rgba(148,163,184,.08);color:#dbe8fb;font-weight:600;transition:.18s ease;box-shadow:inset 0 1px 0 rgba(255,255,255,.02)}
.nav a:hover{transform:translateX(3px);background:rgba(19,36,63,.95);border-color:rgba(96,165,250,.24)}
.nav a.active{background:linear-gradient(135deg,rgba(34,197,94,.14),rgba(56,189,248,.18));border-color:rgba(56,189,248,.28);box-shadow:0 12px 30px rgba(2,132,199,.12)}
.nav .icon{width:30px;height:30px;border-radius:10px;display:grid;place-items:center;background:rgba(255,255,255,.04);font-size:14px}
.main{padding:26px}
.topbar{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}
.title h2{margin:0;font-size:30px;letter-spacing:-.03em}.title p{margin:6px 0 0;color:var(--muted)}
.userbox{display:flex;align-items:center;gap:14px;padding:10px 14px;border-radius:18px;background:rgba(15,28,49,.92);border:1px solid var(--line);box-shadow:0 16px 30px rgba(0,0,0,.18)}
.avatar{width:42px;height:42px;border-radius:14px;background:linear-gradient(135deg,var(--blue),var(--violet));display:grid;place-items:center;font-weight:800;color:#031525}
.logout{padding:10px 14px;border-radius:12px;background:#17263f;border:1px solid #324766;color:#fff;text-decoration:none}
.metrics{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:20px}
.metric{position:relative;overflow:hidden;padding:20px;border-radius:24px;background:linear-gradient(180deg,rgba(15,28,49,.95),rgba(15,28,49,.75));border:1px solid var(--line);box-shadow:0 22px 40px rgba(0,0,0,.22)}
.metric:before{content:'';position:absolute;right:-30px;top:-30px;width:110px;height:110px;border-radius:50%;background:rgba(255,255,255,.03)}
.metric .label{color:var(--muted);font-size:13px}.metric .value{font-size:34px;font-weight:800;margin-top:10px}.metric .sub{margin-top:8px;color:#b7cae2;font-size:12px}
.metric.blue{background:linear-gradient(135deg,rgba(56,189,248,.18),rgba(15,28,49,.9))}
.metric.green{background:linear-gradient(135deg,rgba(34,197,94,.16),rgba(15,28,49,.9))}
.metric.violet{background:linear-gradient(135deg,rgba(139,92,246,.18),rgba(15,28,49,.9))}
.metric.rose{background:linear-gradient(135deg,rgba(244,63,94,.16),rgba(15,28,49,.9))}
.cards{display:grid;grid-template-columns:1.2fr .8fr;gap:18px;margin-bottom:20px}
.card{background:linear-gradient(180deg,rgba(15,28,49,.92),rgba(15,28,49,.72));border:1px solid var(--line);border-radius:24px;padding:20px;box-shadow:0 22px 40px rgba(0,0,0,.18);overflow:auto}
.card h3{margin:0 0 16px;font-size:20px}
.chart{display:flex;align-items:flex-end;gap:14px;height:250px;padding:10px 4px 0}
.bar-wrap{flex:1;display:flex;flex-direction:column;align-items:center;gap:10px}
.bar{width:100%;max-width:58px;border-radius:16px 16px 8px 8px;background:linear-gradient(180deg,var(--blue),var(--violet));box-shadow:0 14px 30px rgba(59,130,246,.20)}
.bar-label{font-size:12px;color:var(--muted);text-align:center}.bar-value{font-size:12px;color:#dbeafe}
.mini-list{display:grid;gap:12px}.mini-item{padding:14px;border-radius:16px;background:rgba(255,255,255,.02);border:1px solid rgba(148,163,184,.08)}
.mini-item strong{display:block;margin-bottom:6px}
.table-card{background:linear-gradient(180deg,rgba(15,28,49,.92),rgba(15,28,49,.76));border:1px solid var(--line);border-radius:24px;padding:20px;box-shadow:0 22px 40px rgba(0,0,0,.18);overflow:auto;margin-bottom:20px}
.table-card h3{margin-top:0}
.table{width:100%;border-collapse:collapse;min-width:760px}.table th,.table td{padding:12px 10px;border-bottom:1px solid rgba(148,163,184,.10);text-align:left;vertical-align:top}.table th{background:rgba(255,255,255,.02);color:#cbd5e1;font-size:13px}
.input,.select{width:100%;padding:12px 14px;border-radius:14px;border:1px solid #334155;background:#09111f;color:#fff}.btn{padding:11px 16px;border-radius:12px;border:0;background:linear-gradient(135deg,var(--green),var(--blue));color:#041a26;font-weight:800;cursor:pointer}.btn-danger{background:linear-gradient(135deg,#dc2626,#ef4444);color:#fff}.row{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}.badge{padding:5px 10px;border-radius:999px;background:#13253f;border:1px solid #28425f;color:#cbe7ff;font-size:12px;font-weight:700}.muted{color:var(--muted);font-size:12px}.stack{display:grid;gap:18px}
@media (max-width:1100px){.cards{grid-template-columns:1fr}.layout{grid-template-columns:1fr}.sidebar{border-right:0;border-bottom:1px solid var(--line)}}
</style>
</head>
<body>
<div class="layout">
  <aside class="sidebar">
    <div class="brand">
      <h1>Tairon POS</h1>
      <p>Ambiente local de pruebas con diseño visual mejorado, login y persistencia mock en JSON.</p>
    </div>
    <nav class="nav">
      <?php foreach ($menu as $key => $label): ?>
        <a class="<?= $module===$key?'active':'' ?>" href="app.php?module=<?= h($key) ?>">
          <span class="icon"><?= strtoupper(substr($label,0,1)) ?></span>
          <span><?= h($label) ?></span>
        </a>
      <?php endforeach; ?>
      <a href="index.php?path=health"><span class="icon">A</span><span>API Health</span></a>
    </nav>
  </aside>
  <main class="main">
    <div class="topbar">
      <div class="title">
        <h2><?= h(ucfirst($module)) ?></h2>
        <p>Vista local para validación funcional y visual del proyecto.</p>
      </div>
      <div class="userbox">
        <div class="avatar"><?= strtoupper(substr((string)$user['name'],0,1)) ?></div>
        <div>
          <div><strong><?= h((string)$user['name']) ?></strong></div>
          <div class="muted"><?= h((string)$user['role']) ?></div>
        </div>
        <a class="logout" href="logout.php">Salir</a>
      </div>
    </div>

    <?php if ($module === 'dashboard'): ?>
      <div class="metrics">
        <div class="metric blue"><div class="label">Productos activos</div><div class="value"><?= count($products) ?></div><div class="sub">Catálogo disponible para ventas</div></div>
        <div class="metric green"><div class="label">Clientes registrados</div><div class="value"><?= count($customers) ?></div><div class="sub">Base actual de clientes</div></div>
        <div class="metric violet"><div class="label">Ventas acumuladas</div><div class="value"><?= money($totalSales) ?></div><div class="sub">Modo mock, referencia local</div></div>
        <div class="metric rose"><div class="label">Balance de créditos</div><div class="value"><?= money($totalCreditBalance) ?></div><div class="sub">Saldo pendiente registrado</div></div>
      </div>

      <div class="cards">
        <div class="card">
          <h3>Stock por producto</h3>
          <div class="chart">
            <?php foreach ($inventories as $item): $product = $productsById[$item['product_id']] ?? null; $height = max(18, ((float)$item['stock'] / $maxStock) * 190); ?>
              <div class="bar-wrap">
                <div class="bar" style="height: <?= (int)$height ?>px;"></div>
                <div class="bar-value"><?= h((string)$item['stock']) ?></div>
                <div class="bar-label"><?= h((string)($product['name'] ?? 'N/D')) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="card">
          <h3>Resumen ejecutivo</h3>
          <div class="mini-list">
            <div class="mini-item"><strong>Inventario total</strong><span><?= money($totalStock) ?> unidades acumuladas en productos mock.</span></div>
            <div class="mini-item"><strong>Créditos activos</strong><span><?= count($credits) ?> créditos registrados con <?= count($payments) ?> pagos asociados.</span></div>
            <div class="mini-item"><strong>Objetivo actual</strong><span>Validar estética, navegación y experiencia antes de pasar a lógica real con base de datos.</span></div>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($module === 'products'): ?>
      <div class="table-card"><h3>Nuevo producto</h3><form method="post" action="app.php?module=products&action=store"><div class="row"><input class="input" name="name" placeholder="Nombre" required><input class="input" name="sku" placeholder="SKU" required><input class="input" name="barcode" placeholder="Código de barras"><input class="input" name="price" type="number" step="0.01" placeholder="Precio" required><input class="input" name="cost" type="number" step="0.01" placeholder="Costo" required><select class="select" name="status"><option value="active">active</option><option value="inactive">inactive</option></select></div><p><button class="btn">Guardar producto</button></p></form></div>
      <div class="table-card"><h3>Productos</h3><table class="table"><thead><tr><th>ID</th><th>Nombre</th><th>SKU</th><th>Precio</th><th>Estado</th><th></th></tr></thead><tbody><?php foreach ($products as $item): ?><tr><td><?= (int)$item['id'] ?></td><td><?= h((string)$item['name']) ?></td><td><?= h((string)$item['sku']) ?></td><td><?= money((float)$item['price']) ?></td><td><span class="badge"><?= h((string)$item['status']) ?></span></td><td><a class="btn btn-danger" href="app.php?module=products&action=delete&id=<?= (int)$item['id'] ?>">Eliminar</a></td></tr><?php endforeach; ?></tbody></table></div>
    <?php endif; ?>

    <?php if ($module === 'customers'): ?>
      <div class="table-card"><h3>Nuevo cliente</h3><form method="post" action="app.php?module=customers&action=store"><div class="row"><input class="input" name="name" placeholder="Nombre" required><input class="input" name="phone" placeholder="Teléfono"><input class="input" name="email" type="email" placeholder="Correo"><select class="select" name="status"><option value="active">active</option><option value="inactive">inactive</option></select></div><p><button class="btn">Guardar cliente</button></p></form></div>
      <div class="table-card"><h3>Clientes</h3><table class="table"><thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Estado</th><th></th></tr></thead><tbody><?php foreach ($customers as $item): ?><tr><td><?= (int)$item['id'] ?></td><td><?= h((string)$item['name']) ?></td><td><?= h((string)$item['phone']) ?></td><td><?= h((string)$item['email']) ?></td><td><span class="badge"><?= h((string)$item['status']) ?></span></td><td><a class="btn btn-danger" href="app.php?module=customers&action=delete&id=<?= (int)$item['id'] ?>">Eliminar</a></td></tr><?php endforeach; ?></tbody></table></div>
    <?php endif; ?>

    <?php if ($module === 'sales'): ?>
      <div class="table-card"><h3>Ventas</h3><table class="table"><thead><tr><th>ID</th><th>Cliente</th><th>Subtotal</th><th>Total</th><th>Pago</th><th>Estado</th><th>Fecha</th></tr></thead><tbody><?php foreach ($sales as $sale): $customer = $customersById[$sale['customer_id']] ?? null; ?><tr><td><?= (int)$sale['id'] ?></td><td><?= h((string)($customer['name'] ?? 'N/D')) ?></td><td><?= money((float)$sale['subtotal']) ?></td><td><?= money((float)$sale['total']) ?></td><td><?= h((string)$sale['payment_type']) ?></td><td><span class="badge"><?= h((string)$sale['status']) ?></span></td><td><?= h((string)$sale['created_at']) ?></td></tr><tr><td colspan="7"><div class="muted">Detalle de la venta</div><table class="table"><thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead><tbody><?php foreach ($saleDetails as $detail): if ((int)$detail['sale_id'] !== (int)$sale['id']) continue; $product = $productsById[$detail['product_id']] ?? null; ?><tr><td><?= h((string)($product['name'] ?? 'N/D')) ?></td><td><?= h((string)$detail['quantity']) ?></td><td><?= money((float)$detail['price']) ?></td><td><?= money((float)$detail['subtotal']) ?></td></tr><?php endforeach; ?></tbody></table></td></tr><?php endforeach; ?></tbody></table></div>
    <?php endif; ?>

    <?php if ($module === 'inventories'): ?>
      <div class="stack">
        <div class="table-card"><h3>Inventario actual</h3><table class="table"><thead><tr><th>Producto</th><th>Stock</th><th>Mínimo</th><th>Máximo</th><th>Estado</th></tr></thead><tbody><?php foreach ($inventories as $item): $product = $productsById[$item['product_id']] ?? null; ?><tr><td><?= h((string)($product['name'] ?? 'N/D')) ?></td><td><?= h((string)$item['stock']) ?></td><td><?= h((string)$item['min_stock']) ?></td><td><?= h((string)$item['max_stock']) ?></td><td><span class="badge"><?= h((string)$item['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div>
        <div class="table-card"><h3>Movimientos de inventario</h3><table class="table"><thead><tr><th>ID</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Balance después</th><th>Nota</th><th>Fecha</th></tr></thead><tbody><?php foreach ($inventoryMovements as $move): $product = $productsById[$move['product_id']] ?? null; ?><tr><td><?= (int)$move['id'] ?></td><td><?= h((string)($product['name'] ?? 'N/D')) ?></td><td><?= h((string)$move['type']) ?></td><td><?= h((string)$move['quantity']) ?></td><td><?= h((string)$move['balance_after']) ?></td><td><?= h((string)$move['note']) ?></td><td><?= h((string)$move['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
      </div>
    <?php endif; ?>

    <?php if ($module === 'credits'): ?>
      <div class="stack">
        <div class="table-card"><h3>Créditos</h3><table class="table"><thead><tr><th>ID</th><th>Cliente</th><th>Venta</th><th>Monto original</th><th>Pagado</th><th>Balance</th><th>Estado</th><th>Fecha</th></tr></thead><tbody><?php foreach ($credits as $credit): $customer = $customersById[$credit['customer_id']] ?? null; ?><tr><td><?= (int)$credit['id'] ?></td><td><?= h((string)($customer['name'] ?? 'N/D')) ?></td><td>#<?= (int)$credit['sale_id'] ?></td><td><?= money((float)$credit['original_amount']) ?></td><td><?= money((float)$credit['paid_amount']) ?></td><td><?= money((float)$credit['balance']) ?></td><td><span class="badge"><?= h((string)$credit['status']) ?></span></td><td><?= h((string)$credit['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
        <div class="table-card"><h3>Pagos</h3><table class="table"><thead><tr><th>ID</th><th>Crédito</th><th>Monto</th><th>Método</th><th>Fecha</th></tr></thead><tbody><?php foreach ($payments as $payment): ?><tr><td><?= (int)$payment['id'] ?></td><td>#<?= (int)$payment['credit_id'] ?></td><td><?= money((float)$payment['amount']) ?></td><td><?= h((string)$payment['method']) ?></td><td><?= h((string)$payment['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div>
      </div>
    <?php endif; ?>
  </main>
</div>
</body>
</html>

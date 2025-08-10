<?php
// dashboard.php - Clean, multi-user capable dashboard.
// If a dashboard_original.php (your uploaded file) exists in the same folder,
// it will be included and used. Otherwise, a built-in dashboard layout will be used.

if (file_exists(__DIR__ . '/dashboard_original.php')) {
    // Your uploaded dashboard will be used. Make sure it expects the same config.php
    require_once 'config.php';
    include 'dashboard_original.php';
    return;
}

// Fallback dashboard implementation (Bootstrap 5 + Chart.js)
// This will run only if you didn't upload a dashboard_original.php.

require_once 'config.php';

// Get user_id from GET param. Default to 1 if not provided.
$user_id = isset($_GET['user_id']) && is_numeric($_GET['user_id']) ? (int)$_GET['user_id'] : 1;

// Fetch user info
$stmt = $pdo->prepare("SELECT id, name, address FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    $user = ['id' => $user_id, 'name' => 'Unknown User', 'address' => ''];
}

// Get rate_per_m3 from settings
$stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'rate_per_m3' LIMIT 1");
$stmt->execute();
$rate_row = $stmt->fetch();
$rate_per_m3 = $rate_row ? (float)$rate_row['setting_value'] : 0.0;

// Fetch latest reading for the user
$stmt = $pdo->prepare("SELECT * FROM water_readings WHERE user_id = ? ORDER BY reading_date DESC LIMIT 1");
$stmt->execute([$user_id]);
$latest = $stmt->fetch();

// Last 30 readings for chart (grouped by day)
$stmt = $pdo->prepare("SELECT DATE(reading_date) as dt, SUM(consumption_m3) AS total_m3
                       FROM water_readings
                       WHERE user_id = ?
                       GROUP BY DATE(reading_date)
                       ORDER BY DATE(reading_date) DESC
                       LIMIT 30");
$stmt->execute([$user_id]);
$rows = array_reverse($stmt->fetchAll());

// Recent readings table (last 12)
$stmt = $pdo->prepare("SELECT * FROM water_readings WHERE user_id = ? ORDER BY reading_date DESC LIMIT 12");
$stmt->execute([$user_id]);
$recent = $stmt->fetchAll();

function fmt($n, $dec = 2) {
  return number_format((float)$n, $dec, '.', ',');
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>User Dashboard - Water Consumption</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <style>
    body { padding-top: 70px; background: #f8f9fa; }
    .card-stats { min-height: 140px; }
    .chart-container { position: relative; height: 340px; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Water Portal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link active" href="#">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="#usage-history">Usage History</a></li>
        <li class="nav-item"><a class="nav-link" href="#bill-section">Bill</a></li>
        <li class="nav-item"><a class="nav-link" href="#settings-section">Settings</a></li>
      </ul>
      <span class="navbar-text text-white">
        <?php echo htmlspecialchars($user['name']); ?> • ID: <?php echo $user['id']; ?>
      </span>
    </div>
  </div>
</nav>

<div class="container">
  <div class="row mb-3">
    <div class="col-12">
      <div class="d-flex align-items-center justify-content-between">
        <div>
          <h4 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h4>
          <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>Consumer: <?php echo htmlspecialchars($user['address']); ?></small>
        </div>
        <div>
          <a href="dashboard.php?user_id=<?php echo $user['id']; ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-clockwise"></i> Refresh</a>
          <div class="btn-group ms-2">
            <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-people"></i> Switch user</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="dashboard.php?user_id=1"><i class="bi bi-person"></i> User 1</a></li>
              <li><a class="dropdown-item" href="dashboard.php?user_id=2"><i class="bi bi-person"></i> User 2</a></li>
              <li><a class="dropdown-item" href="dashboard.php?user_id=3"><i class="bi bi-person"></i> User 3</a></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-md-4">
  <div class="card card-stats shadow-sm">
        <div class="card-body">
          <h6 class="card-title text-muted">Current Reading (m³)</h6>
          <h2 class="display-6">
            <?php echo $latest ? fmt($latest['consumption_m3'], 3) : '—'; ?>
          </h2>
          <small class="text-muted">Last updated:
            <?php echo $latest ? date('M d, Y H:i', strtotime($latest['reading_date'])) : '—'; ?>
          </small>
        </div>
      </div>
    </div>

    <div class="col-md-4">
  <div class="card card-stats shadow-sm">
        <div class="card-body">
          <h6 class="card-title text-muted">Estimated Bill</h6>
          <?php
            $est_bill = $latest ? ($latest['consumption_m3'] * $rate_per_m3) : 0;
            $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = 'currency' LIMIT 1");
            $stmt->execute();
            $cur = $stmt->fetchColumn() ?: '₱';
          ?>
          <h2 class="display-6"><?php echo htmlspecialchars($cur) . ' ' . fmt($est_bill, 2); ?></h2>
          <small class="text-muted">Rate per m³: <?php echo htmlspecialchars($cur) . ' ' . fmt($rate_per_m3,2); ?></small>
        </div>
      </div>
    </div>

    <div class="col-md-4">
  <div class="card card-stats shadow-sm">
        <div class="card-body">
          <h6 class="card-title text-muted">Last 30 Days Total</h6>
          <?php
            $total30 = 0;
            foreach ($rows as $r) $total30 += (float)$r['total_m3'];
          ?>
          <h2 class="display-6"><?php echo fmt($total30, 3); ?> m³</h2>
          <small class="text-muted">Estimated: <?php echo htmlspecialchars($cur) . ' ' . fmt($total30 * $rate_per_m3, 2); ?></small>
        </div>
      </div>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-12">
  <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-graph-up-arrow me-2"></i>Consumption Trend (last <?php echo count($rows); ?> days)</h5>
          <div class="chart-container">
            <canvas id="consumptionChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-7">
  <div id="usage-history" class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-droplet-half me-2"></i>Recent Readings</h5>
          <div class="table-responsive">
            <table class="table table-striped table-sm">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Consumption (m³)</th>
                  <th>Bill</th>
                  <th>Remarks</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recent as $r): ?>
                <tr>
                  <td><?php echo date('M d, Y H:i', strtotime($r['reading_date'])); ?></td>
                  <td><?php echo fmt($r['consumption_m3'], 3); ?></td>
                  <td><?php echo htmlspecialchars($cur).' '.fmt($r['bill_amount'] ?? $r['consumption_m3'] * $rate_per_m3, 2); ?></td>
                  <td><?php echo htmlspecialchars($r['remarks']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (count($recent) === 0): ?>
                <tr><td colspan="4" class="text-center text-muted">No readings available</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <div id="bill-section" class="col-lg-5">
  <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-receipt me-2"></i>Latest Bill Breakdown</h5>
          <?php if ($latest): ?>
            <p class="mb-1">Consumption: <strong><?php echo fmt($latest['consumption_m3'], 3); ?> m³</strong></p>
            <p class="mb-1">Rate: <strong><?php echo htmlspecialchars($cur).' '.fmt($rate_per_m3, 2); ?> / m³</strong></p>
            <hr>
            <h3><?php echo htmlspecialchars($cur).' '.fmt($est_bill, 2); ?></h3>
            <p class="text-muted">This is an estimated amount based on current settings. Final bill may vary.</p>
          <?php else: ?>
            <p class="text-muted">No reading available to calculate bill.</p>
          <?php endif; ?>
        </div>

        <div class="card-footer">
          <a class="btn btn-primary btn-sm" href="#">Download Bill (PDF)</a>
          <a class="btn btn-outline-secondary btn-sm" href="#settings-section">Settings</a>
        </div>
      </div>
    </div>
  </div>

  <div id="settings-section" class="row mt-4">
    <div class="col-12">
  <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><i class="bi bi-gear me-2"></i>Settings</h5>
          <form method="post" action="save_settings.php" class="row gy-2 gx-3 align-items-center">
            <div class="col-sm-4">
              <label class="form-label">Rate per m³ (<?php echo htmlspecialchars($cur); ?>)</label>
              <input type="number" step="0.01" name="rate_per_m3" class="form-control"
                     value="<?php echo fmt($rate_per_m3, 2); ?>" required>
            </div>
            <div class="col-auto align-self-end">
              <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
              <button type="submit" class="btn btn-success">Save</button>
            </div>
            <div class="col-12">
              <small class="text-muted">Note: settings apply globally. Changing the rate will affect future bill calculations.</small>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <footer class="mt-4 mb-5 text-center text-muted small">
    &copy; <?php echo date('Y'); ?> Water Portal
  </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  const phpRows = <?php
      $labels = [];
      $data = [];
      foreach ($rows as $r) {
          $labels[] = date('M d', strtotime($r['dt']));
          $data[] = (float)$r['total_m3'];
      }
      echo json_encode(['labels' => $labels, 'data' => $data]);
  ?>;

  const ctx = document.getElementById('consumptionChart').getContext('2d');
  const consumptionChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: phpRows.labels,
      datasets: [{
        label: 'm³ per day',
        data: phpRows.data,
        tension: 0.2,
        fill: true,
        borderWidth: 2,
        pointRadius: 3
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: { mode: 'index', intersect: false }
      },
      scales: {
        x: { display: true },
        y: {
          display: true,
          beginAtZero: true,
          title: { display: true, text: 'Cubic meters (m³)' }
        }
      }
    }
  });
</script>

</body>
</html>

<?php
include 'db.php';

// 1. Income vs Expense Totals
$inc = $conn->query("SELECT SUM(amount) AS t FROM transactions WHERE type='income'")->fetch_assoc()['t'] ?? 0;
$exp = $conn->query("SELECT SUM(amount) AS t FROM transactions WHERE type='expense'")->fetch_assoc()['t'] ?? 0;
$savings_rate = $inc > 0 ? round((($inc - $exp) / $inc) * 100) : 0;

// 2. Category Breakdown
$cat_res = $conn->query("SELECT category, SUM(amount) AS total FROM transactions WHERE type='expense' GROUP BY category");
$cats = []; $cat_vals = [];
while ($r = $cat_res->fetch_assoc()) { $cats[] = $r['category']; $cat_vals[] = $r['total']; }

// 3. Daily Spending Trend (Last 7 days)
$trend_res = $conn->query("SELECT tx_date, SUM(amount) AS total FROM transactions WHERE type='expense' GROUP BY tx_date ORDER BY tx_date ASC LIMIT 7");
$dates = []; $daily_vals = [];
while ($r = $trend_res->fetch_assoc()) { $dates[] = date('M d', strtotime($r['tx_date'])); $daily_vals[] = $r['total']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack - Analytics</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="mobile-container">
    <div class="top-bar">
        <div>
            <h2><i class="fa-solid fa-chart-pie" style="color:#2563eb;"></i> Analytics</h2>
            <p>Visual Financial Insights</p>
        </div>
        <div class="badge" style="font-size:12px; padding:6px 10px;">
            Savings Rate: <?php echo max(0, $savings_rate); ?>%
        </div>
    </div>

    <!-- Graph 1: Income vs Expense Bar Chart -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-chart-column" style="color:#10b981;"></i> Income vs. Expense</h3>
        </div>
        <canvas id="barChart" height="170"></canvas>
    </div>

    <!-- Graph 2: Daily Spending Line Chart -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-arrow-trend-up" style="color:#ef4444;"></i> Spending Trend</h3>
        </div>
        <canvas id="lineChart" height="170"></canvas>
    </div>

    <!-- Graph 3: Category Breakdown Doughnut -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-layer-group" style="color:#f59e0b;"></i> Expenses by Category</h3>
        </div>
        <div style="max-width:240px; margin:0 auto;">
            <canvas id="doughnutChart"></canvas>
        </div>
    </div>
</div>

<?php include 'nav.php'; ?>

<script>
// 1. Bar Chart
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: ['Total Income', 'Total Expense'],
        datasets: [{
            label: 'Amount (Rs.)',
            data: [<?php echo $inc; ?>, <?php echo $exp; ?>],
            backgroundColor: ['#10b981', '#ef4444'],
            borderRadius: 8
        }]
    },
    options: { plugins: { legend: { display: false } } }
});

// 2. Line Chart
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($dates); ?>,
        datasets: [{
            label: 'Daily Expense (Rs.)',
            data: <?php echo json_encode($daily_vals); ?>,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.15)',
            fill: true,
            tension: 0.35
        }]
    },
    options: { plugins: { legend: { display: false } } }
});

// 3. Doughnut Chart
new Chart(document.getElementById('doughnutChart'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($cats); ?>,
        datasets: [{
            data: <?php echo json_encode($cat_vals); ?>,
            backgroundColor: ['#ef4444', '#3b82f6', '#f59e0b', '#10b981', '#8b5cf6', '#ec4899']
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>
</body>
</html>
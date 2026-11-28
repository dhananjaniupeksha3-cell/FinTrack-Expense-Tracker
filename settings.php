<?php
include 'db.php';

$msg = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_budget'])) {
    $limit = floatval($_POST['monthly_limit']);
    if ($limit > 0) {
        $stmt = $conn->prepare("UPDATE budget_settings SET monthly_limit = ? WHERE id = 1");
        $stmt->bind_param("d", $limit);
        $stmt->execute();
        $msg = "Monthly budget limit updated!";
    }
}

$current_limit = $conn->query("SELECT monthly_limit FROM budget_settings WHERE id = 1")->fetch_assoc()['monthly_limit'] ?? 50000;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack - Tools</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="mobile-container">
    <div class="top-bar">
        <div>
            <h2><i class="fa-solid fa-sliders" style="color:#2563eb;"></i> Tools & Settings</h2>
            <p>Manage Budget, Theme & Reports</p>
        </div>
    </div>

    <?php if ($msg): ?>
        <div class="card" style="background:#dcfce7; color:#166534; font-size:13px; font-weight:600;">
            <i class="fa-solid fa-circle-check"></i> <?php echo $msg; ?>
        </div>
    <?php endif; ?>

    <!-- Update Monthly Budget -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-wallet" style="color:#2563eb;"></i> Monthly Budget Limit</h3>
        </div>
        <form method="POST">
            <input type="number" step="500" name="monthly_limit" value="<?php echo $current_limit; ?>" required>
            <button type="submit" name="save_budget" class="primary-btn">Update Budget Limit</button>
        </form>
    </div>

    <!-- Appearance -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-circle-half-stroke" style="color:#8b5cf6;"></i> App Appearance</h3>
        </div>
        <p style="font-size:12px; color:var(--text-muted); margin-bottom:10px;">Switch between Light and Dark theme across all pages.</p>
        <button onclick="toggleDarkMode()" class="primary-btn" style="background:#334155;">Toggle Dark / Light Mode</button>
    </div>

    <!-- Export Data -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-file-excel" style="color:#10b981;"></i> Financial Data Export</h3>
        </div>
        <p style="font-size:12px; color:var(--text-muted); margin-bottom:10px;">Download all your recorded transactions as a CSV spreadsheet.</p>
        <a href="export.php" style="text-decoration:none;">
            <button type="button" class="primary-btn" style="background:#10b981;">Download CSV Report</button>
        </a>
    </div>
</div>

<?php include 'nav.php'; ?>
</body>
</html>
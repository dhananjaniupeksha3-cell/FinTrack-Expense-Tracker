<?php
include 'db.php';

// Create New Goal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_goal'])) {
    $name = $_POST['goal_name'];
    $target = floatval($_POST['target_amount']);
    $stmt = $conn->prepare("INSERT INTO savings_goals (goal_name, target_amount, saved_amount) VALUES (?, ?, 0)");
    $stmt->bind_param("sd", $name, $target);
    $stmt->execute();
    header("Location: goals.php");
    exit();
}

// Add Money to Goal
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['deposit_goal'])) {
    $id = intval($_POST['goal_id']);
    $add = floatval($_POST['add_amount']);
    $stmt = $conn->prepare("UPDATE savings_goals SET saved_amount = saved_amount + ? WHERE id = ?");
    $stmt->bind_param("di", $add, $id);
    $stmt->execute();
    header("Location: goals.php");
    exit();
}

// Delete Goal
if (isset($_GET['del_goal'])) {
    $id = intval($_GET['del_goal']);
    $conn->query("DELETE FROM savings_goals WHERE id = $id");
    header("Location: goals.php");
    exit();
}

$goals = $conn->query("SELECT * FROM savings_goals ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack - Savings Goals</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="mobile-container">
    <div class="top-bar">
        <div>
            <h2><i class="fa-solid fa-piggy-bank" style="color:#2563eb;"></i> Savings Goals</h2>
            <p>Plan & Track Your Financial Targets</p>
        </div>
    </div>

    <!-- Create Goal -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-bullseye" style="color:#10b981;"></i> Create New Target</h3>
        </div>
        <form method="POST">
            <input type="text" name="goal_name" placeholder="Goal Name (e.g., MacBook, Trip)" required>
            <input type="number" step="100" name="target_amount" placeholder="Target Amount (Rs.)" required>
            <button type="submit" name="add_goal" class="primary-btn">+ Add Goal</button>
        </form>
    </div>

    <!-- Goals List -->
    <?php while ($g = $goals->fetch_assoc()): 
        $pct = min(100, round(($g['saved_amount'] / $g['target_amount']) * 100));
    ?>
    <div class="card">
        <div class="card-header">
            <h3><?php echo htmlspecialchars($g['goal_name']); ?></h3>
            <a href="goals.php?del_goal=<?php echo $g['id']; ?>" class="delete-btn" onclick="return confirm('Remove goal?')">
                <i class="fa-solid fa-trash"></i>
            </a>
        </div>
        <div class="progress-info">
            <span>Saved: <strong>Rs. <?php echo number_format($g['saved_amount'], 0); ?></strong></span>
            <span>Target: Rs. <?php echo number_format($g['target_amount'], 0); ?> (<?php echo $pct; ?>%)</span>
        </div>
        <div class="progress-bg">
            <div class="progress-fill" style="width: <?php echo $pct; ?>%; background: #2563eb;"></div>
        </div>
        <form method="POST" class="row-inputs" style="margin-top:10px;">
            <input type="hidden" name="goal_id" value="<?php echo $g['id']; ?>">
            <input type="number" step="100" name="add_amount" placeholder="Add savings (Rs.)" style="margin-bottom:0;" required>
            <button type="submit" name="deposit_goal" class="primary-btn" style="width:auto; padding:0 16px;">Deposit</button>
        </form>
    </div>
    <?php endwhile; ?>
</div>

<?php include 'nav.php'; ?>
</body>
</html>
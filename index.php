<?php
include 'db.php';

// Add Transaction
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_tx'])) {
    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $type = $_POST['type'];
    $category = $_POST['category'];
    $tx_date = $_POST['tx_date'];

    $stmt = $conn->prepare("INSERT INTO transactions (title, amount, type, category, tx_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsss", $title, $amount, $type, $category, $tx_date);
    $stmt->execute();
    header("Location: index.php");
    exit();
}

// Delete Transaction
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM transactions WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Totals & Budget
$inc = $conn->query("SELECT SUM(amount) AS t FROM transactions WHERE type='income'")->fetch_assoc()['t'] ?? 0;
$exp = $conn->query("SELECT SUM(amount) AS t FROM transactions WHERE type='expense'")->fetch_assoc()['t'] ?? 0;
$balance = $inc - $exp;

$month_exp = $conn->query("SELECT SUM(amount) AS t FROM transactions WHERE type='expense' AND MONTH(tx_date) = MONTH(CURRENT_DATE())")->fetch_assoc()['t'] ?? 0;
$limit = $conn->query("SELECT monthly_limit FROM budget_settings WHERE id = 1")->fetch_assoc()['monthly_limit'] ?? 50000;
$pct = min(100, round(($month_exp / $limit) * 100));
$bar_color = $pct >= 85 ? "#ef4444" : ($pct >= 60 ? "#f59e0b" : "#10b981");

$transactions = $conn->query("SELECT * FROM transactions ORDER BY tx_date DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinTrack - Home</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="mobile-container">
    <div class="top-bar">
        <div>
            <h2><i class="fa-solid fa-wallet" style="color:#2563eb;"></i> FinTrack</h2>
            <p>Personal Finance Dashboard</p>
        </div>
        <button class="icon-btn" onclick="toggleDarkMode()" title="Toggle Theme">
            <i class="fa-solid fa-moon"></i>
        </button>
    </div>

    <div class="balance-card">
        <small>Total Net Balance</small>
        <h1>Rs. <?php echo number_format($balance, 2); ?></h1>
        <div class="summary-row">
            <div class="summary-box">
                <span><i class="fa-solid fa-arrow-up"></i> Income</span>
                <strong class="inc-text">+ Rs. <?php echo number_format($inc, 2); ?></strong>
            </div>
            <div class="summary-box">
                <span><i class="fa-solid fa-arrow-down"></i> Expense</span>
                <strong class="exp-text">- Rs. <?php echo number_format($exp, 2); ?></strong>
            </div>
        </div>
    </div>

    <!-- Budget Meter -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-gauge-high" style="color:#2563eb;"></i> Monthly Budget</h3>
            <span style="font-size:12px; font-weight:bold; color:<?php echo $bar_color; ?>;"><?php echo $pct; ?>%</span>
        </div>
        <div class="progress-info">
            <span>Spent: Rs. <?php echo number_format($month_exp, 0); ?></span>
            <span>Limit: Rs. <?php echo number_format($limit, 0); ?></span>
        </div>
        <div class="progress-bg">
            <div class="progress-fill" style="width: <?php echo $pct; ?>%; background: <?php echo $bar_color; ?>;"></div>
        </div>
    </div>

    <!-- Quick Add Form -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-plus-circle" style="color:#2563eb;"></i> New Record</h3>
        </div>
        <form method="POST">
            <input type="text" name="title" placeholder="Title (e.g., Lunch, Salary)" required>
            <div class="row-inputs">
                <input type="number" step="0.01" name="amount" placeholder="Amount (Rs.)" required>
                <input type="date" name="tx_date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div class="row-inputs">
                <select name="type">
                    <option value="expense">Expense (-)</option>
                    <option value="income">Income (+)</option>
                </select>
                <select name="category">
                    <option value="Food">Food</option>
                    <option value="Transport">Transport</option>
                    <option value="Bills">Bills</option>
                    <option value="Education">Education</option>
                    <option value="Shopping">Shopping</option>
                    <option value="Salary">Salary</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <button type="submit" name="add_tx" class="primary-btn">Save Transaction</button>
        </form>
    </div>

    <!-- History + Live Filter -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fa-solid fa-list" style="color:#2563eb;"></i> Transactions</h3>
        </div>
        <input type="text" id="searchBox" onkeyup="filterTx()" placeholder="Search transactions...">
        <ul class="tx-list" id="txList">
            <?php while ($row = $transactions->fetch_assoc()): ?>
                <li class="tx-item <?php echo $row['type']; ?>">
                    <div class="tx-info">
                        <strong class="tx-name"><?php echo htmlspecialchars($row['title']); ?></strong>
                        <small><span class="badge"><?php echo $row['category']; ?></span> • <?php echo $row['tx_date']; ?></small>
                    </div>
                    <div class="tx-right">
                        <span class="<?php echo $row['type'] == 'income' ? 'amount-inc' : 'amount-exp'; ?>">
                            <?php echo $row['type'] == 'income' ? '+' : '-'; ?>Rs. <?php echo number_format($row['amount'], 0); ?>
                        </span>
                        <a href="index.php?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Delete?')">
                            <i class="fa-solid fa-trash"></i>
                        </a>
                    </div>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</div>

<?php include 'nav.php'; ?>

<script>
function filterTx() {
    let q = document.getElementById('searchBox').value.toLowerCase();
    document.querySelectorAll('#txList .tx-item').forEach(item => {
        let name = item.querySelector('.tx-name').textContent.toLowerCase();
        item.style.display = name.includes(q) ? 'flex' : 'none';
    });
}
</script>
</body>
</html>
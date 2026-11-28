<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<nav class="bottom-nav">
    <a href="index.php" class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
    </a>
    <a href="analytics.php" class="nav-item <?php echo $current_page == 'analytics.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-chart-line"></i>
        <span>Analytics</span>
    </a>
    <a href="goals.php" class="nav-item <?php echo $current_page == 'goals.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-piggy-bank"></i>
        <span>Goals</span>
    </a>
    <a href="settings.php" class="nav-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
        <i class="fa-solid fa-sliders"></i>
        <span>Tools</span>
    </a>
</nav>

<script>
    // Apply saved Dark Mode across all pages
    if (localStorage.getItem('fintrack_dark') === 'true') {
        document.body.classList.add('dark-mode');
    }
    function toggleDarkMode() {
        document.body.classList.toggle('dark-mode');
        localStorage.setItem('fintrack_dark', document.body.classList.contains('dark-mode'));
    }
</script>
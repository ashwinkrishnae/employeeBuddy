<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: index.html");
    exit();
}

$user = $_SESSION['user_name'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
@import url("https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&display=swap");

:root {
    --c-text-primary: #0a1f44;
    --c-text-secondary: #4a6fa5;
    --c-text-action: #0d3b8e;
    --c-accent-primary: #1e66ff;
    --c-border-primary: #e6f0ff;
    --c-background-primary: #ffffff;
    --c-background-secondary: #f4f8ff;
    --c-background-tertiary: #e6f0ff;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: "Be Vietnam Pro", sans-serif;
    background-color: var(--c-background-secondary);
    color: var(--c-text-primary);
}

/* HEADER */
.header {
    height: 80px;
    background: var(--c-background-primary);
    border-bottom: 1px solid var(--c-border-primary);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 40px;
}

.logo {
    font-weight: 700;
    font-size: 20px;
    color: var(--c-accent-primary);
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.logout-btn {
    padding: 8px 16px;
    border-radius: 6px;
    border: 1px solid var(--c-accent-primary);
    background: transparent;
    color: var(--c-accent-primary);
    cursor: pointer;
    transition: 0.2s;
}

.logout-btn:hover {
    background: var(--c-accent-primary);
    color: #fff;
}

/* MAIN LAYOUT */
.container {
    display: flex;
    min-height: calc(100vh - 80px);
}

/* SIDEBAR */
.sidebar {
    width: 240px;
    background: var(--c-background-primary);
    border-right: 1px solid var(--c-border-primary);
    padding: 30px 20px;
}

.sidebar a {
    display: block;
    padding: 12px 15px;
    border-radius: 8px;
    text-decoration: none;
    color: var(--c-text-action);
    margin-bottom: 10px;
    transition: 0.2s;
}

.sidebar a:hover {
    background: var(--c-background-tertiary);
    color: var(--c-accent-primary);
}

/* MAIN CONTENT */
.main {
    flex: 1;
    padding: 40px;
}

.main h1 {
    margin-top: 0;
    font-size: 26px;
}

.card-grid {
    margin-top: 30px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}

.card {
    background: var(--c-background-primary);
    padding: 25px;
    border-radius: 10px;
    border: 1px solid var(--c-border-primary);
    box-shadow: 0 4px 12px rgba(0, 70, 255, 0.05);
    transition: 0.2s;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 18px rgba(0, 70, 255, 0.08);
}

.card h3 {
    margin: 0 0 10px;
    font-size: 18px;
}

.card p {
    color: var(--c-text-secondary);
    font-size: 14px;
}

/* RESPONSIVE */
@media(max-width: 900px) {
    .sidebar {
        display: none;
    }
}
</style>

</head>
<body>
<?php include __DIR__ . "/includes/header.php"; ?>

<div class="header">
    <div class="logo">Employee Task Manager</div>
    <div class="nav-right">
        <div><?php echo $user; ?> (<?php echo ucfirst($role); ?>)</div>
        <a href="logout.php">
            <button class="logout-btn">Logout</button>
        </a>
    </div>
</div>

<div class="container">

    <div class="sidebar">
        <a href="#">Dashboard</a>
        <a href="#">Tasks</a>
        <a href="#">Reports</a>
        <a href="#">Employees</a>
        <a href="#">Settings</a>
    </div>

    <div class="main">
        <h1>Welcome, <?php echo $user; ?> 👋</h1>
        <p style="color: var(--c-text-secondary);">
            Here's an overview of your system.
        </p>

        <div class="card-grid">
            <div class="card">
                <h3>Total Employees</h3>
                <p>View and manage all employees.</p>
            </div>

            <div class="card">
                <h3>Active Tasks</h3>
                <p>Monitor ongoing assignments.</p>
            </div>

            <div class="card">
                <h3>Completed Tasks</h3>
                <p>Review completed work reports.</p>
            </div>

            <div class="card">
                <h3>Analytics</h3>
                <p>View department-wise performance.</p>
            </div>
        </div>
    </div>

</div>

</body>
</html>

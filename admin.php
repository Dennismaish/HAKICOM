<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Get counts for dashboard
$subscribersCount = $pdo->query("SELECT COUNT(*) FROM subscribers")->fetchColumn();
$contactsCount = $pdo->query("SELECT COUNT(*) FROM contacts")->fetchColumn();
$packagesCount = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();

// Get recent subscribers
$recentSubscribers = $pdo->query("SELECT s.*, p.speed, p.price FROM subscribers s LEFT JOIN packages p ON s.package_id = p.id ORDER BY s.subscription_date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);

// Get recent contacts
$recentContacts = $pdo->query("SELECT * FROM contacts ORDER BY submission_date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hakicom Networks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: white;
            padding: 20px 0;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header h2 {
            font-size: 20px;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .sidebar-menu ul {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: block;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 3px solid var(--secondary-color);
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ddd;
        }
        
        .header h1 {
            font-size: 24px;
            color: var(--primary-color);
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .stat-card h3 {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 10px;
        }
        
        .stat-card p {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-color);
        }
        
        .stat-card i {
            font-size: 40px;
            float: right;
            opacity: 0.3;
        }
        
        .recent-activity {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .activity-card {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .activity-card h3 {
            font-size: 18px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .activity-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-item p {
            margin-bottom: 5px;
        }
        
        .activity-item .date {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .logout-btn {
            background-color: var(--accent-color);
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            margin-left: 10px;
        }
        
        .logout-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Hakicom Networks</h2>
                <p>Admin Panel</p>
            </div>
            <div class="sidebar-menu">
                <ul>
                    <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="packages.php"><i class="fas fa-box-open"></i> Packages</a></li>
                    <li><a href="#"><i class="fas fa-users"></i> Subscribers</a></li>
                    <li><a href="#"><i class="fas fa-envelope"></i> Messages</a></li>
                </ul>
            </div>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Dashboard</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Total Subscribers</h3>
                    <p><?php echo $subscribersCount; ?></p>
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-card">
                    <h3>Total Messages</h3>
                    <p><?php echo $contactsCount; ?></p>
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-card">
                    <h3>Packages</h3>
                    <p><?php echo $packagesCount; ?></p>
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
            
            <div class="recent-activity">
                <div class="activity-card">
                    <h3>Recent Subscribers</h3>
                    <?php foreach ($recentSubscribers as $subscriber): ?>
                        <div class="activity-item">
                            <p><strong><?php echo $subscriber['name']; ?></strong></p>
                            <p><?php echo $subscriber['speed']; ?> Mbps - Ksh <?php echo number_format($subscriber['price'], 0); ?></p>
                            <p class="date"><?php echo date('M j, Y', strtotime($subscriber['subscription_date'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="activity-card">
                    <h3>Recent Messages</h3>
                    <?php foreach ($recentContacts as $contact): ?>
                        <div class="activity-item">
                            <p><strong><?php echo $contact['name']; ?></strong></p>
                            <p><?php echo substr($contact['message'], 0, 50); ?>...</p>
                            <p class="date"><?php echo date('M j, Y', strtotime($contact['submission_date'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
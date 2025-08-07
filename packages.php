<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

// Handle package deletion
if (isset($_GET['delete'])) {
    $packageId = $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM packages WHERE id = ?");
        $stmt->execute([$packageId]);
        $_SESSION['message'] = "Package deleted successfully";
        header("Location: packages.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error deleting package: " . $e->getMessage();
    }
}

// Handle package form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $speed = $_POST['speed'];
    $price = $_POST['price'];
    $duration = $_POST['duration'];
    $durationUnit = $_POST['duration_unit'];
    
    try {
        if (isset($_POST['package_id'])) {
            // Update existing package
            $packageId = $_POST['package_id'];
            $stmt = $pdo->prepare("UPDATE packages SET speed = ?, price = ?, duration = ?, duration_unit = ? WHERE id = ?");
            $stmt->execute([$speed, $price, $duration, $durationUnit, $packageId]);
            $_SESSION['message'] = "Package updated successfully";
        } else {
            // Add new package
            $stmt = $pdo->prepare("INSERT INTO packages (speed, price, duration, duration_unit) VALUES (?, ?, ?, ?)");
            $stmt->execute([$speed, $price, $duration, $durationUnit]);
            $_SESSION['message'] = "Package added successfully";
        }
        header("Location: packages.php");
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
    }
}

// Get all packages
$packages = $pdo->query("SELECT * FROM packages ORDER BY speed, duration")->fetchAll(PDO::FETCH_ASSOC);

// Get package for editing
$editPackage = null;
if (isset($_GET['edit'])) {
    $packageId = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->execute([$packageId]);
    $editPackage = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Packages - Hakicom Networks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Reuse styles from index.php */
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
        
        /* Packages specific styles */
        .action-buttons {
            margin-bottom: 20px;
        }
        
        .btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: var(--secondary-color);
            color: white;
            text-decoration: none;
            border-radius: 3px;
            margin-right: 10px;
        }
        
        .btn:hover {
            background-color: #2980b9;
        }
        
        .btn-danger {
            background-color: var(--accent-color);
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background-color: var(--light-color);
        }
        
        tr:hover {
            background-color: #f9f9f9;
        }
        
        .form-container {
            background-color: white;
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        
        .form-actions {
            margin-top: 20px;
        }
        
        .alert {
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 3px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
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
                    <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="packages.php" class="active"><i class="fas fa-box-open"></i> Packages</a></li>
                    <li><a href="#"><i class="fas fa-users"></i> Subscribers</a></li>
                    <li><a href="#"><i class="fas fa-envelope"></i> Messages</a></li>
                </ul>
            </div>
        </div>
        <div class="main-content">
            <div class="header">
                <h1>Manage Packages</h1>
                <div class="user-info">
                    <span>Welcome, <?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="logout-btn">Logout</a>
                </div>
            </div>
            
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <h2><?php echo $editPackage ? 'Edit Package' : 'Add New Package'; ?></h2>
                <form action="packages.php" method="POST">
                    <?php if ($editPackage): ?>
                        <input type="hidden" name="package_id" value="<?php echo $editPackage['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="speed">Speed (Mbps)</label>
                        <input type="number" id="speed" name="speed" value="<?php echo $editPackage ? $editPackage['speed'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="price">Price (Ksh)</label>
                        <input type="number" id="price" name="price" step="0.01" value="<?php echo $editPackage ? $editPackage['price'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="duration">Duration</label>
                        <input type="number" id="duration" name="duration" value="<?php echo $editPackage ? $editPackage['duration'] : ''; ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="duration_unit">Duration Unit</label>
                        <select id="duration_unit" name="duration_unit" required>
                            <option value="Month" <?php echo ($editPackage && $editPackage['duration_unit'] == 'Month') ? 'selected' : ''; ?>>Month(s)</option>
                            <option value="Months" <?php echo ($editPackage && $editPackage['duration_unit'] == 'Months') ? 'selected' : ''; ?>>Months</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn"><?php echo $editPackage ? 'Update Package' : 'Add Package'; ?></button>
                        <?php if ($editPackage): ?>
                            <a href="packages.php" class="btn btn-danger">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <h2>Current Packages</h2>
            <table>
                <thead>
                    <tr>
                        <th>Speed</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($packages as $package): ?>
                        <tr>
                            <td><?php echo $package['speed']; ?> Mbps</td>
                            <td>Ksh <?php echo number_format($package['price'], 0); ?></td>
                            <td><?php echo $package['duration'] . ' ' . $package['duration_unit']; ?></td>
                            <td>
                                <a href="packages.php?edit=<?php echo $package['id']; ?>" class="btn">Edit</a>
                                <a href="packages.php?delete=<?php echo $package['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this package?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
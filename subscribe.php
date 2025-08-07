<?php
require_once 'includes/header.php';
require_once 'includes/db.php';

if (!isset($_GET['package_id'])) {
    header("Location: index.php");
    exit();
}

$package_id = $_GET['package_id'];

// Get package details
$stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->execute([$package_id]);
$package = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$package) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO subscribers (name, email, phone, package_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $package_id]);
        
        $success = "Thank you for your subscription! We'll contact you shortly to complete the process.";
    } catch (PDOException $e) {
        $error = "There was an error processing your subscription. Please try again.";
    }
}
?>

<section class="subscribe-hero">
    <div class="container">
        <h1>Subscribe to Our Internet Service</h1>
        <p>Get connected with our high-speed internet</p>
    </div>
</section>

<section class="subscribe-section">
    <div class="container">
        <div class="subscribe-container">
            <div class="package-details">
                <h2>Package Details</h2>
                <div class="package-card">
                    <h3><?php echo $package['speed']; ?> Mbps</h3>
                    <div class="price">Ksh <?php echo number_format($package['price'], 0); ?></div>
                    <div class="duration"><?php echo $package['duration'] . ' ' . $package['duration_unit']; ?></div>
                </div>
            </div>
            
            <div class="subscribe-form">
                <h2>Subscription Form</h2>
                <?php if (isset($success)): ?>
                    <div class="alert success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form action="subscribe.php?package_id=<?php echo $package_id; ?>" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    <button type="submit" class="btn">Complete Subscription</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
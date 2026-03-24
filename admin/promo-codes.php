<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/config.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$db = db();
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_promo'])) {
    $code = trim($_POST['code']);
    $type = $_POST['discount_type'];
    $value = $_POST['discount_value'];
    $min_amount = $_POST['min_order_amount'] ?: 0;
    $expiry = $_POST['expiry_date'] ?: null;
    
    $stmt = $db->prepare("INSERT INTO promo_codes (code, discount_type, discount_value, min_order_amount, expiry_date) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$code, $type, $value, $min_amount, $expiry])) {
        $success = "Promo code added!";
    } else {
        $error = "Failed to add promo code.";
    }
}

$promos = $db->query("SELECT * FROM promo_codes ORDER BY created_at DESC")->fetchAll() ?: [];
$pageTitle = 'Promo Codes';
require_once __DIR__ . '/views/layouts/header.php';
?>
<div style="padding: 20px;">
    <h2>Manage Promo Codes</h2>
    <div style="background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
        <form method="POST" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
            <input type="hidden" name="add_promo" value="1">
            <input type="text" name="code" placeholder="PROMO10" required style="padding: 10px; border: 1px solid #ddd;">
            <select name="discount_type" style="padding: 10px; border: 1px solid #ddd;">
                <option value="percentage">Percentage (%)</option>
                <option value="flat">Flat Amount (₹)</option>
            </select>
            <input type="number" step="0.01" name="discount_value" placeholder="Value" required style="padding: 10px; border: 1px solid #ddd;">
            <input type="number" step="0.01" name="min_order_amount" placeholder="Min Order" style="padding: 10px; border: 1px solid #ddd;">
            <input type="date" name="expiry_date" style="padding: 10px; border: 1px solid #ddd;">
            <button type="submit" style="background: #C9A227; color: #fff; border: none; padding: 10px; cursor: pointer;">Add Promo</button>
        </form>
    </div>
    <table style="width: 100%; border-collapse: collapse; background: #fff;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 10px;">Code</th>
                <th style="padding: 10px;">Discount</th>
                <th style="padding: 10px;">Min Order</th>
                <th style="padding: 10px;">Expiry</th>
                <th style="padding: 10px;">Used</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($promos as $p): ?>
            <tr>
                <td style="padding: 10px;"><?php echo htmlspecialchars($p['code']); ?></td>
                <td style="padding: 10px;"><?php echo $p['discount_value']; ?><?php echo $p['discount_type'] === 'percentage' ? '%' : '₹'; ?></td>
                <td style="padding: 10px;">₹<?php echo $p['min_order_amount']; ?></td>
                <td style="padding: 10px;"><?php echo $p['expiry_date'] ?: 'N/A'; ?></td>
                <td style="padding: 10px;"><?php echo $p['used_count']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>
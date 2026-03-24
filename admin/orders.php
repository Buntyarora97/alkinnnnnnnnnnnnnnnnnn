<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/models/Order.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$currentPage = 'orders';
$orders = Order::getAll();

require_once __DIR__ . '/views/layouts/header.php';
?>

<div class="admin-header">
    <h1>Manage Orders</h1>
</div>

<div class="admin-card" style="padding:0; overflow:hidden;">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Order Status</th>
                <th>Shipment</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($orders as $o): 

                $orderStatus = strtoupper($o['order_status'] ?? '');
                $paymentStatus = strtolower($o['payment_status'] ?? '');
                $shipmentStatus = strtolower($o['shipment_status'] ?? 'pending');
            ?>

            <tr>

                <!-- Order Number -->
                <td>
                    <strong>#<?php echo e($o['order_number']); ?></strong>
                </td>

                <!-- Customer -->
                <td>
                    <?php echo e($o['customer_name']); ?><br>
                    <small><?php echo e($o['customer_phone']); ?></small>
                </td>

                <!-- Amount -->
                <td>
                    <?php echo CURRENCY . number_format($o['total_amount'], 2); ?>
                </td>

                <!-- Payment -->
                <td>
                    <div>
                        <small><?php echo strtoupper($o['payment_method']); ?></small><br>

                        <?php if ($paymentStatus === 'paid'): ?>
                            <span class="badge badge-success">PAID</span>
                        <?php elseif ($paymentStatus === 'failed'): ?>
                            <span class="badge badge-danger">FAILED</span>
                        <?php else: ?>
                            <span class="badge badge-warning">
                                <?php echo strtoupper($paymentStatus); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </td>

                <!-- Order Status -->
                <td>
                    <span class="badge badge-info">
                        <?php echo $orderStatus; ?>
                    </span>
                </td>

                <!-- Shipment -->
                <td>
                    <?php if ($shipmentStatus === 'shipped'): ?>
                        <span class="badge badge-success">
                            SHIPPED
                            <?php if (!empty($o['awb_code'])): ?>
                                <br><small>AWB: <?php echo e($o['awb_code']); ?></small>
                            <?php endif; ?>
                        </span>
                    <?php else: ?>
                        <span class="badge badge-secondary">PENDING</span>
                    <?php endif; ?>
                </td>

                <!-- Date -->
                <td>
                    <?php echo date('d M Y, h:i A', strtotime($o['created_at'])); ?>
                </td>

                <!-- Action -->
                <td>
                    <?php if ($orderStatus === 'PAID' && $shipmentStatus !== 'shipped'): ?>

                        <a href="ship-order.php?id=<?php echo $o['id']; ?>"
   class="btn btn-sm btn-primary"
   onclick="return confirm('Send order to Shiprocket?')">
   Send to Shiprocket
</a>

                    <?php elseif ($shipmentStatus === 'shipped'): ?>

                        <span class="badge badge-success">Completed</span>

                    <?php else: ?>

                        -

                    <?php endif; ?>
                </td>

            </tr>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/views/layouts/footer.php'; ?>
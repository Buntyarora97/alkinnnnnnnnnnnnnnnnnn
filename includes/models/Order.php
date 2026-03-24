<?php
require_once __DIR__ . '/../database.php';

class Order {
    public static function create($data) {
        $db = db();
        // Check if an order already exists for this pending ID to avoid duplicates
        if (isset($_SESSION['pending_order_id'])) {
            $existing = self::getById($_SESSION['pending_order_id']);
            if ($existing && $existing['payment_status'] === 'pending') {
                // Update existing order instead of creating new one if it's the same session
                $sql = "UPDATE orders SET customer_name=?, customer_email=?, customer_phone=?, shipping_address=?, city=?, state=?, pincode=?, subtotal=?, shipping_fee=?, discount_amount=?, total_amount=?, payment_method=? WHERE id=?";
                $stmt = $db->prepare($sql);
                $stmt->execute([
                    $data['customer_name'] ?? '', $data['customer_email'] ?? '', $data['customer_phone'] ?? '', 
                    $data['shipping_address'] ?? '', $data['city'] ?? '', $data['state'] ?? '', $data['pincode'] ?? '', 
                    $data['subtotal'] ?? 0, $data['shipping_fee'] ?? 0, (float)($data['discount_amount'] ?? 0), 
                    $data['total_amount'] ?? 0, $data['payment_method'] ?? 'cashfree', $_SESSION['pending_order_id']
                ]);
                return $_SESSION['pending_order_id'];
            }
        }

        $sql = "INSERT INTO orders (order_number, user_id, customer_name, customer_email, customer_phone, shipping_address, city, state, pincode, subtotal, shipping_fee, discount_amount, total_amount, payment_method, payment_status, order_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'processing')";
        $stmt = $db->prepare($sql);
        $orderNumber = 'LIV' . date('Ymd') . strtoupper(substr(uniqid(), -6));
        $stmt->execute([
            $orderNumber, $data['user_id'] ?? null, $data['customer_name'] ?? '', $data['customer_email'] ?? '', $data['customer_phone'] ?? '', 
            $data['shipping_address'] ?? '', $data['city'] ?? '', $data['state'] ?? '', $data['pincode'] ?? '', 
            $data['subtotal'] ?? 0, $data['shipping_fee'] ?? 0, (float)($data['discount_amount'] ?? 0), 
            $data['total_amount'] ?? 0, $data['payment_method'] ?? 'cashfree'
        ]);
        $orderId = $db->lastInsertId();
        if ($orderId && isset($data['items'])) {
            // Clear old items if we were re-using an ID (though here we created new)
            $db->prepare("DELETE FROM order_items WHERE order_id = ?")->execute([$orderId]);
            foreach ($data['items'] as $item) { self::addItem($orderId, $item); }
        }
        return $orderId;
    }

    public static function addItem($orderId, $item) {
        $stmt = db()->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, price, total) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$orderId, $item['id'], $item['name'], $item['quantity'], $item['price'], $item['price'] * $item['quantity']]);
    }

    public static function getAll() {
        $stmt = db()->prepare("SELECT * FROM orders ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getById($id) {
        $stmt = db()->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function getItems($orderId) {
        $stmt = db()->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    public static function updateStatus($id, $status) {
        $stmt = db()->prepare("UPDATE orders SET order_status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public static function updateShiprocketId($id, $shiprocketId) {
        $stmt = db()->prepare("UPDATE orders SET notes = CONCAT(COALESCE(notes, ''), '\nShiprocket ID: ', ?) WHERE id = ?");
        return $stmt->execute([$shiprocketId, $id]);
    }

    public static function updatePaymentStatus($id, $status, $data = []) {
        $sql = "UPDATE orders SET payment_status = ?, updated_at = CURRENT_TIMESTAMP";
        $params = [$status];
        
        if (isset($data['payment_id'])) {
            $sql .= ", payment_id = ?";
            $params[] = $data['payment_id'];
        }
        if (isset($data['bank_ref'])) {
            $sql .= ", bank_ref = ?";
            $params[] = $data['bank_ref'];
        }
        if (isset($data['payment_response'])) {
            $sql .= ", payment_response = ?";
            $params[] = $data['payment_response'];
        }
        if (isset($data['transaction_id'])) {
            $sql .= ", transaction_id = ?";
            $params[] = $data['transaction_id'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = db()->prepare($sql);
        return $stmt->execute($params);
    }

    public static function getRecent($limit = 10) {
        $stmt = db()->prepare("SELECT * FROM orders ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getTotalCount($status = null) {
        try {
            $sql = "SELECT COUNT(*) FROM orders";
            $params = [];
            if ($status) { $sql .= " WHERE order_status = ?"; $params[] = $status; }
            $stmt = db()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchColumn();
        } catch (Exception $e) {
            return 0;
        }
    }
}

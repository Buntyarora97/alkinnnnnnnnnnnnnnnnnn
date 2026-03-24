<?php
require_once __DIR__ . '/config.php';

class Shiprocket {

    private static $apiBaseUrl = SHIPROCKET_BASE_URL;

    /* ===============================
       AUTH TOKEN
    =============================== */
    private static function getAuthToken() {

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, self::$apiBaseUrl . '/auth/login');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
            'email' => SHIPROCKET_API_EMAIL,
            'password' => SHIPROCKET_API_PASSWORD
        ]));

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        return $result['token'] ?? null;
    }

    /* ===============================
       CREATE SHIPMENT
    =============================== */
   public static function createOrder($orderData)
{
    $token = self::getAuthToken();

    if (!$token) {
        return [
            'success' => false,
            'message' => 'Authentication Failed'
        ];
    }

    // Clean phone
    $phone = preg_replace('/[^0-9]/', '', $orderData['customer_phone']);
    $phone = substr($phone, -10);

    // Safety fallback to avoid NULL
    $email  = !empty($orderData['customer_email']) ? $orderData['customer_email'] : 'support@livvra.in';
    $state  = !empty($orderData['state']) ? $orderData['state'] : 'Punjab';
    $city   = !empty($orderData['city']) ? $orderData['city'] : 'Bathinda';
    $pincode = !empty($orderData['pincode']) ? $orderData['pincode'] : '151001';
    $address = !empty($orderData['shipping_address']) ? $orderData['shipping_address'] : 'Bathinda';

    $payload = [
        "order_id" => $orderData['order_number'],
        "order_date" => date('Y-m-d H:i:s'),
        "pickup_location" => SHIPROCKET_PICKUP_LOCATION,

        "billing_customer_name" => $orderData['customer_name'],
        "billing_last_name" => "",
        "billing_address" => $address,
        "billing_city" => $city,
        "billing_pincode" => (string)$pincode,
        "billing_state" => $state,
        "billing_country" => "India",
        "billing_email" => $email,
        "billing_phone" => $phone,

        "shipping_is_billing" => true,

        "order_items" => [
            [
                "name" => "Product",
                "sku" => "SKU001",
                "units" => 1,
                "selling_price" => (float)$orderData['total_amount'],
                "hsn" => 1234
            ]
        ],

        "payment_method" => strtolower($orderData['payment_method']) === 'cod' ? "COD" : "Prepaid",
        "sub_total" => (float)$orderData['total_amount'],

        "length" => 10,
        "breadth" => 10,
        "height" => 10,
        "weight" => 0.5
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, SHIPROCKET_BASE_URL . '/orders/create/adhoc');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $token
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        return [
            'success' => false,
            'message' => curl_error($ch)
        ];
    }

    curl_close($ch);

    $result = json_decode($response, true);

    if (!empty($result['order_id'])) {
        return [
            'success' => true,
            'shiprocket_order_id' => $result['order_id']
        ];
    }

    return [
        'success' => false,
        'message' => json_encode($result)
    ];
}
}
?>
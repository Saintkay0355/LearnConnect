<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/paystack_integration.php';

// Set response header
header('Content-Type: application/json');

try {
    // Get POST data
    $input = json_decode(file_get_contents('php://input'), true);
    $selectedFees = $input['selected_fees'] ?? [];
    $selectedOtherDues = $input['selected_other_dues'] ?? [];
    $paymentMethod = $input['payment_method'] ?? 'paystack';

    if (empty($selectedFees) && empty($selectedOtherDues)) {
        echo json_encode(['success' => false, 'message' => 'No items selected for payment']);
        exit;
    }

    // Calculate total amount
    $totalAmount = 0;
    $paymentItems = [];

    // Process selected fees
    foreach ($selectedFees as $feeId) {
        $stmt = $pdo->prepare("SELECT * FROM fee_assignments WHERE id = ? AND student_id = ?");
        $stmt->execute([$feeId, $_SESSION['user_id']]);
        $fee = $stmt->fetch();
        if ($fee && $fee['balance'] > 0) {
            $totalAmount += $fee['balance'];
            $paymentItems[] = [
                'type' => 'school_fee',
                'id' => $fee['id'],
                'name' => $fee['category_name'],
                'amount' => $fee['balance']
            ];
        }
    }

    // Process other dues
    $otherDues = [
        ['name' => 'Library Fine', 'amount' => 500],
        ['name' => 'Sports Equipment', 'amount' => 2000],
        ['name' => 'Excursion Fee', 'amount' => 5000],
        ['name' => 'ID Card Replacement', 'amount' => 1000]
    ];
    foreach ($selectedOtherDues as $dueIndex) {
        if (isset($otherDues[$dueIndex])) {
            $due = $otherDues[$dueIndex];
            $totalAmount += $due['amount'];
            $paymentItems[] = [
                'type' => 'other_due',
                'id' => $dueIndex,
                'name' => $due['name'],
                'amount' => $due['amount']
            ];
        }
    }

    if ($totalAmount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid payment amount']);
        exit;
    }

    // Initialize Paystack transaction
    $paymentData = [
        'amount' => $totalAmount * 100, // Paystack expects amount in kobo
        'email' => $_SESSION['email'], // Ensure email is stored in session
        'reference' => 'MMS_' . $_SESSION['user_id'] . '_' . time(),
        'callback_url' => 'https://yourdomain.com/portal/student/verify_payment.php',
        'metadata' => [
            'student_id' => $_SESSION['user_id'],
            'payment_items' => $paymentItems
        ]
    ];

    $paystackResponse = initializePaystackTransaction($paymentData);

    if ($paystackResponse['status'] && isset($paystackResponse['data']['authorization_url'])) {
        echo json_encode([
            'success' => true,
            'data' => [
                'authorization_url' => $paystackResponse['data']['authorization_url']
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => $paystackResponse['message'] ?? 'Failed to initialize payment'
        ]);
    }

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>

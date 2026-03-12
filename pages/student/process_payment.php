<?php
session_start();
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/paystack_config.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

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

    // Sample fee data (same as in fees.php)
    $schoolFees = [
        ['id' => 1, 'name' => 'Tuition Fee', 'amount' => 45000, 'paid' => 20000, 'status' => 'partial'],
        ['id' => 2, 'name' => 'Development Levy', 'amount' => 15000, 'paid' => 0, 'status' => 'unpaid'],
        ['id' => 3, 'name' => 'Examination Fee', 'amount' => 8000, 'paid' => 8000, 'status' => 'paid'],
        ['id' => 4, 'name' => 'Library Fee', 'amount' => 3000, 'paid' => 0, 'status' => 'unpaid'],
        ['id' => 5, 'name' => 'Sports Fee', 'amount' => 5000, 'paid' => 0, 'status' => 'unpaid']
    ];

    // Process selected fees
    foreach ($selectedFees as $feeId) {
        foreach ($schoolFees as $fee) {
            if ($fee['id'] == $feeId) {
                $balance = $fee['amount'] - $fee['paid'];
                if ($balance > 0) {
                    $totalAmount += $balance;
                    $paymentItems[] = [
                        'type' => 'school_fee',
                        'id' => $fee['id'],
                        'name' => $fee['name'],
                        'amount' => $balance
                    ];
                }
                break;
            }
        }
    }

    // Process other dues (same as in fees.php)
    $otherDues = [
        ['id' => 6, 'name' => 'Library Fine', 'amount' => 500, 'description' => 'Overdue books'],
        ['id' => 7, 'name' => 'ID Card Replacement', 'amount' => 1000, 'description' => 'Lost student ID'],
        ['id' => 8, 'name' => 'Excursion Fee', 'amount' => 3000, 'description' => 'Educational trip']
    ];

    foreach ($selectedOtherDues as $dueId) {
        foreach ($otherDues as $due) {
            if ($due['id'] == $dueId) {
                $totalAmount += $due['amount'];
                $paymentItems[] = [
                    'type' => 'other_due',
                    'id' => $due['id'],
                    'name' => $due['name'],
                    'amount' => $due['amount']
                ];
                break;
            }
        }
    }

    if ($totalAmount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid payment amount']);
        exit;
    }

    // Get student details
    $stmt = $pdo->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $student = $stmt->fetch();

    if (!$student) {
        echo json_encode(['success' => false, 'message' => 'Student not found']);
        exit;
    }

    // Generate payment reference
    $paymentReference = 'MMS_' . $_SESSION['user_id'] . '_' . time() . '_' . rand(1000, 9999);

    // Initialize Paystack transaction
    $paymentData = [
        'amount' => $totalAmount * 100, // Paystack expects amount in kobo
        'email' => $student['email'],
        'reference' => $paymentReference,
        'currency' => 'NGN',
        'callback_url' => 'http://localhost/final/pages/student/payment_success.php',
        'metadata' => [
            'student_id' => $_SESSION['user_id'],
            'student_name' => $student['first_name'] . ' ' . $student['last_name'],
            'payment_items' => $paymentItems,
            'school_name' => 'Millennium Model School'
        ]
    ];

    // Initialize Paystack transaction using cURL
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.paystack.co/transaction/initialize",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($paymentData),
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
            "Content-Type: application/json",
        ],
    ]);

    $response = curl_exec($curl);
    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $curlError = curl_error($curl);
    curl_close($curl);

    if ($curlError) {
        throw new Exception('CURL Error: ' . $curlError);
    }

    if ($httpCode !== 200) {
        throw new Exception('HTTP Error: ' . $httpCode . ' - Response: ' . $response);
    }

    $paystackResponse = json_decode($response, true);

    if (!$paystackResponse) {
        throw new Exception('Invalid JSON response from Paystack');
    }

    if (!$paystackResponse['status']) {
        throw new Exception('Paystack Error: ' . ($paystackResponse['message'] ?? 'Unknown error'));
    }

    // Log payment attempt
    error_log("Payment initiated: Reference=$paymentReference, Amount=$totalAmount, Student={$student['email']}");

    // Return success response with Paystack authorization URL
    echo json_encode([
        'success' => true,
        'message' => 'Payment initialized successfully',
        'data' => [
            'authorization_url' => $paystackResponse['data']['authorization_url'],
            'access_code' => $paystackResponse['data']['access_code'],
            'reference' => $paymentReference,
            'amount' => $totalAmount,
            'currency' => 'NGN'
        ]
    ]);

} catch (Exception $e) {
    error_log("Payment processing error: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Payment processing failed: ' . $e->getMessage()
    ]);
}
?>
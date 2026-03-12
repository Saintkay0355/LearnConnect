<?php
/**
 * Modern Payment Processing Handler
 * Handles Paystack payment initialization
 */

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/paystack_config.php';

// Require student login
requireRole('student');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON data');
    }
    
    $selectedFees = $input['selected_fees'] ?? [];
    $selectedOtherDues = $input['selected_other_dues'] ?? [];
    $paymentMethod = $input['payment_method'] ?? 'paystack';
    $studentId = $_SESSION['user_id'];
    
    // Get student details
    $stmt = $pdo->prepare("SELECT first_name, last_name, email FROM users WHERE id = ?");
    $stmt->execute([$studentId]);
    $student = $stmt->fetch();
    
    if (!$student) {
        throw new Exception('Student not found');
    }
    
    // Sample fee data (same as in fees_new.php)
    $schoolFees = [
        ['id' => 1, 'name' => 'Tuition Fee', 'amount' => 45000, 'paid' => 20000],
        ['id' => 2, 'name' => 'Development Levy', 'amount' => 15000, 'paid' => 0],
        ['id' => 3, 'name' => 'Examination Fee', 'amount' => 8000, 'paid' => 8000],
        ['id' => 4, 'name' => 'Library Fee', 'amount' => 3000, 'paid' => 0],
        ['id' => 5, 'name' => 'Sports Fee', 'amount' => 5000, 'paid' => 0]
    ];

    $otherDues = [
        ['id' => 6, 'name' => 'Library Fine', 'amount' => 500],
        ['id' => 7, 'name' => 'ID Card Replacement', 'amount' => 1000],
        ['id' => 8, 'name' => 'Excursion Fee', 'amount' => 3000]
    ];
    
    // Calculate total amount and prepare payment items
    $totalAmount = 0;
    $paymentItems = [];
    
    // Process selected school fees
    foreach ($selectedFees as $feeId) {
        foreach ($schoolFees as $fee) {
            if ($fee['id'] == $feeId) {
                $balance = $fee['amount'] - $fee['paid'];
                if ($balance > 0) {
                    $totalAmount += $balance;
                    $paymentItems[] = [
                        'type' => 'school_fee',
                        'name' => $fee['name'],
                        'amount' => $balance
                    ];
                }
                break;
            }
        }
    }
    
    // Process selected other dues
    foreach ($selectedOtherDues as $dueId) {
        foreach ($otherDues as $due) {
            if ($due['id'] == $dueId) {
                $totalAmount += $due['amount'];
                $paymentItems[] = [
                    'type' => 'other_due',
                    'name' => $due['name'],
                    'amount' => $due['amount']
                ];
                break;
            }
        }
    }
    
    if ($totalAmount <= 0) {
        throw new Exception('No valid payment items selected');
    }
    
    // Generate payment reference
    $paymentReference = 'MMS_' . $studentId . '_' . time() . '_' . rand(1000, 9999);
    
    // Prepare Paystack payment data
    $paystackData = [
        'email' => $student['email'],
        'amount' => $totalAmount * 100, // Convert to kobo
        'reference' => $paymentReference,
        'currency' => 'NGN',
        'callback_url' => 'http://localhost/final/pages/student/payment_success.php',
        'metadata' => [
            'student_id' => $studentId,
            'student_name' => $student['first_name'] . ' ' . $student['last_name'],
            'payment_items' => $paymentItems,
            'school_name' => 'Millennium Model School'
        ]
    ];
    
    // Initialize Paystack transaction
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.paystack.co/transaction/initialize",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode($paystackData),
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
    
    // Log payment attempt (in real app, save to database)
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
    error_log("Payment error: " . $e->getMessage());
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>

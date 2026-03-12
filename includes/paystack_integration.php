<?php
/**
 * Paystack Payment Integration
 * Millennium Model School
 */

class PaystackIntegration {
    private $secretKey;
    private $publicKey;
    private $baseUrl = 'https://api.paystack.co';
    
    public function __construct($secretKey, $publicKey) {
        $this->secretKey = $secretKey;
        $this->publicKey = $publicKey;
    }
    
    /**
     * Initialize a payment transaction
     */
    public function initializePayment($email, $amount, $reference, $metadata = []) {
        $url = $this->baseUrl . '/transaction/initialize';
        
        $data = [
            'email' => $email,
            'amount' => $amount * 100, // Convert to kobo
            'reference' => $reference,
            'currency' => 'NGN',
            'metadata' => $metadata
        ];
        
        $response = $this->makeRequest('POST', $url, $data);
        
        if ($response && $response['status']) {
            return [
                'success' => true,
                'data' => $response['data']
            ];
        }
        
        return [
            'success' => false,
            'message' => $response['message'] ?? 'Payment initialization failed'
        ];
    }
    
    /**
     * Verify a payment transaction
     */
    public function verifyPayment($reference) {
        $url = $this->baseUrl . '/transaction/verify/' . $reference;
        
        $response = $this->makeRequest('GET', $url);
        
        if ($response && $response['status']) {
            return [
                'success' => true,
                'data' => $response['data']
            ];
        }
        
        return [
            'success' => false,
            'message' => $response['message'] ?? 'Payment verification failed'
        ];
    }
    
    /**
     * Get transaction details
     */
    public function getTransaction($transactionId) {
        $url = $this->baseUrl . '/transaction/' . $transactionId;
        
        $response = $this->makeRequest('GET', $url);
        
        if ($response && $response['status']) {
            return [
                'success' => true,
                'data' => $response['data']
            ];
        }
        
        return [
            'success' => false,
            'message' => $response['message'] ?? 'Failed to get transaction details'
        ];
    }
    
    /**
     * List transactions
     */
    public function listTransactions($perPage = 50, $page = 1, $customer = null, $status = null) {
        $url = $this->baseUrl . '/transaction';
        
        $params = [
            'perPage' => $perPage,
            'page' => $page
        ];
        
        if ($customer) {
            $params['customer'] = $customer;
        }
        
        if ($status) {
            $params['status'] = $status;
        }
        
        $url .= '?' . http_build_query($params);
        
        $response = $this->makeRequest('GET', $url);
        
        if ($response && $response['status']) {
            return [
                'success' => true,
                'data' => $response['data']
            ];
        }
        
        return [
            'success' => false,
            'message' => $response['message'] ?? 'Failed to list transactions'
        ];
    }
    
    /**
     * Create a customer
     */
    public function createCustomer($email, $firstName, $lastName, $phone = null) {
        $url = $this->baseUrl . '/customer';
        
        $data = [
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName
        ];
        
        if ($phone) {
            $data['phone'] = $phone;
        }
        
        $response = $this->makeRequest('POST', $url, $data);
        
        if ($response && $response['status']) {
            return [
                'success' => true,
                'data' => $response['data']
            ];
        }
        
        return [
            'success' => false,
            'message' => $response['message'] ?? 'Customer creation failed'
        ];
    }
    
    /**
     * Get customer details
     */
    public function getCustomer($emailOrCode) {
        $url = $this->baseUrl . '/customer/' . $emailOrCode;
        
        $response = $this->makeRequest('GET', $url);
        
        if ($response && $response['status']) {
            return [
                'success' => true,
                'data' => $response['data']
            ];
        }
        
        return [
            'success' => false,
            'message' => $response['message'] ?? 'Failed to get customer details'
        ];
    }
    
    /**
     * Generate payment link
     */
    public function generatePaymentLink($amount, $email, $reference, $description = null) {
        $initResult = $this->initializePayment($email, $amount, $reference);
        
        if ($initResult['success']) {
            return [
                'success' => true,
                'payment_url' => $initResult['data']['authorization_url'],
                'access_code' => $initResult['data']['access_code'],
                'reference' => $initResult['data']['reference']
            ];
        }
        
        return $initResult;
    }
    
    /**
     * Validate webhook signature
     */
    public function validateWebhook($payload, $signature) {
        $computedSignature = hash_hmac('sha512', $payload, $this->secretKey);
        return hash_equals($signature, $computedSignature);
    }
    
    /**
     * Make HTTP request to Paystack API
     */
    private function makeRequest($method, $url, $data = null) {
        $curl = curl_init();
        
        $headers = [
            'Authorization: Bearer ' . $this->secretKey,
            'Content-Type: application/json',
            'Cache-Control: no-cache'
        ];
        
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => true
        ]);
        
        if ($data && in_array($method, ['POST', 'PUT', 'PATCH'])) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        
        curl_close($curl);
        
        if ($error) {
            error_log("Paystack API Error: " . $error);
            return null;
        }
        
        $decodedResponse = json_decode($response, true);
        
        if ($httpCode >= 400) {
            error_log("Paystack API HTTP Error {$httpCode}: " . $response);
        }
        
        return $decodedResponse;
    }
    
    /**
     * Get public key for frontend
     */
    public function getPublicKey() {
        return $this->publicKey;
    }
    
    /**
     * Format amount for display
     */
    public static function formatAmount($amount) {
        return '₦' . number_format($amount, 2);
    }
    
    /**
     * Convert kobo to naira
     */
    public static function koboToNaira($kobo) {
        return $kobo / 100;
    }
    
    /**
     * Convert naira to kobo
     */
    public static function nairaToKobo($naira) {
        return $naira * 100;
    }
}

/**
 * Paystack configuration and helper functions
 */

require_once 'paystack_config.php';

/**
 * Initialize Paystack instance
 */
function getPaystackInstance() {
    $config = getPaystackConfig();
    return new PaystackIntegration($config['secret_key'], $config['public_key']);
}

/**
 * Process school fee payment
 */
function processSchoolFeePayment($studentId, $feeItems, $totalAmount) {
    global $pdo;
    
    try {
        // Get student details
        $stmt = $pdo->prepare("
            SELECT u.*, cl.class_name 
            FROM users u 
            LEFT JOIN class_levels cl ON u.class_level_id = cl.id 
            WHERE u.id = ? AND u.role = 'student'
        ");
        $stmt->execute([$studentId]);
        $student = $stmt->fetch();
        
        if (!$student) {
            return ['success' => false, 'message' => 'Student not found'];
        }
        
        // Get current session and term
        $currentSessionTerm = getCurrentSessionAndTerm();
        if (!$currentSessionTerm) {
            return ['success' => false, 'message' => 'No active academic session found'];
        }
        
        // Create payment record
        $paymentResult = createPaymentRecord(
            $studentId,
            $currentSessionTerm['session_id'],
            $currentSessionTerm['term_id'],
            1, // Paystack payment method ID
            $totalAmount,
            $feeItems
        );
        
        if (!$paymentResult['success']) {
            return $paymentResult;
        }
        
        // Initialize Paystack payment
        $paystack = getPaystackInstance();
        
        $metadata = [
            'student_id' => $studentId,
            'student_name' => $student['first_name'] . ' ' . $student['last_name'],
            'class' => $student['class_name'],
            'session' => $currentSessionTerm['session_name'],
            'term' => $currentSessionTerm['term_name'],
            'payment_id' => $paymentResult['payment_id'],
            'fee_items' => $feeItems
        ];
        
        $paystackResult = $paystack->initializePayment(
            $student['email'],
            $totalAmount,
            $paymentResult['payment_reference'],
            $metadata
        );
        
        if ($paystackResult['success']) {
            // Update payment record with Paystack details
            $stmt = $pdo->prepare("
                UPDATE fee_payments 
                SET paystack_access_code = ?, payment_status = 'processing' 
                WHERE id = ?
            ");
            $stmt->execute([
                $paystackResult['data']['access_code'],
                $paymentResult['payment_id']
            ]);
            
            return [
                'success' => true,
                'payment_url' => $paystackResult['data']['authorization_url'],
                'access_code' => $paystackResult['data']['access_code'],
                'reference' => $paymentResult['payment_reference'],
                'payment_id' => $paymentResult['payment_id']
            ];
        }
        
        return $paystackResult;
        
    } catch (Exception $e) {
        error_log("Process school fee payment error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Payment processing failed'];
    }
}

/**
 * Verify and complete payment
 */
function verifyAndCompletePayment($reference) {
    global $pdo;
    
    try {
        // Get payment record
        $stmt = $pdo->prepare("SELECT * FROM fee_payments WHERE payment_reference = ?");
        $stmt->execute([$reference]);
        $payment = $stmt->fetch();
        
        if (!$payment) {
            return ['success' => false, 'message' => 'Payment record not found'];
        }
        
        // Verify with Paystack
        $paystack = getPaystackInstance();
        $verificationResult = $paystack->verifyPayment($reference);
        
        if ($verificationResult['success']) {
            $transactionData = $verificationResult['data'];
            
            if ($transactionData['status'] === 'success') {
                // Update payment status
                $amountPaid = PaystackIntegration::koboToNaira($transactionData['amount']);
                
                $updateResult = updatePaymentStatus(
                    $payment['id'],
                    'completed',
                    $transactionData,
                    $amountPaid
                );
                
                if ($updateResult['success']) {
                    return [
                        'success' => true,
                        'message' => 'Payment verified and completed successfully',
                        'payment_data' => $payment,
                        'transaction_data' => $transactionData
                    ];
                }
            } else {
                // Payment failed
                updatePaymentStatus($payment['id'], 'failed', $transactionData);
                return [
                    'success' => false,
                    'message' => 'Payment verification failed: ' . $transactionData['gateway_response']
                ];
            }
        }
        
        return $verificationResult;
        
    } catch (Exception $e) {
        error_log("Verify and complete payment error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Payment verification failed'];
    }
}
?>

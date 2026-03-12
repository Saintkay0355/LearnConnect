<?php
/**
 * Test Paystack Connection
 * Quick test to verify if Paystack keys are working
 */

require_once 'includes/config.php';
require_once 'includes/paystack_config.php';

echo "<h2>Paystack Connection Test</h2>";

// Test 1: Check if keys are defined
echo "<h3>1. Key Configuration Test</h3>";
if (defined('PAYSTACK_SECRET_KEY')) {
    echo "✅ Secret Key: " . substr(PAYSTACK_SECRET_KEY, 0, 20) . "...<br>";
} else {
    echo "❌ Secret Key: Not defined<br>";
}

if (defined('PAYSTACK_PUBLIC_KEY')) {
    echo "✅ Public Key: " . substr(PAYSTACK_PUBLIC_KEY, 0, 20) . "...<br>";
} else {
    echo "❌ Public Key: Not defined<br>";
}

// Test 2: Check environment
echo "<h3>2. Environment Test</h3>";
$environment = getPaystackEnvironment();
echo "Environment: <strong>" . strtoupper($environment) . "</strong><br>";

if ($environment === 'live') {
    echo "⚠️ <strong>WARNING: LIVE ENVIRONMENT - REAL PAYMENTS WILL BE PROCESSED</strong><br>";
} else {
    echo "✅ Test environment - Safe for testing<br>";
}

// Test 3: Test API connection
echo "<h3>3. API Connection Test</h3>";

try {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.paystack.co/transaction/initialize",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => json_encode([
            'email' => 'test@example.com',
            'amount' => 100, // 1 naira in kobo
            'reference' => 'TEST_' . time(),
            'currency' => 'NGN'
        ]),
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
        echo "❌ CURL Error: " . $curlError . "<br>";
    } else {
        echo "✅ HTTP Response Code: " . $httpCode . "<br>";
        
        $responseData = json_decode($response, true);
        
        if ($responseData) {
            if ($responseData['status']) {
                echo "✅ API Connection: SUCCESS<br>";
                echo "✅ Authorization URL generated successfully<br>";
                if ($environment === 'live') {
                    echo "⚠️ <strong>This was a LIVE API call - a real transaction was initiated</strong><br>";
                }
            } else {
                echo "❌ API Error: " . ($responseData['message'] ?? 'Unknown error') . "<br>";
            }
        } else {
            echo "❌ Invalid JSON response<br>";
            echo "Raw response: " . htmlspecialchars($response) . "<br>";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "<br>";
}

// Test 4: Configuration validation
echo "<h3>4. Configuration Validation</h3>";
$validation = validatePaystackConfig();
if ($validation['valid']) {
    echo "✅ Configuration is valid<br>";
} else {
    echo "❌ Configuration errors:<br>";
    foreach ($validation['errors'] as $error) {
        echo "- " . $error . "<br>";
    }
}

echo "<hr>";
echo "<p><strong>Next Steps:</strong></p>";
echo "<ul>";
echo "<li>If all tests pass, try the payment on: <a href='pages/student/fees.php'>fees.php</a></li>";
echo "<li>Check browser console for JavaScript errors</li>";
echo "<li>Check server error logs for PHP errors</li>";
echo "</ul>";
?>

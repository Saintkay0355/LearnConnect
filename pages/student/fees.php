<?php
/**
 * Modern Student Fees Management Page
 * Millennium Model School - Redesigned
 */

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/paystack_config.php';

// Require student login
requireRole('student');

$studentId = $_SESSION['user_id'];

// Get student info
$stmt = $pdo->prepare("SELECT first_name, last_name, email, class_level_id FROM users WHERE id = ?");
$stmt->execute([$studentId]);
$student = $stmt->fetch();

// Sample fee data (in real app, this would come from database)
$schoolFees = [
    ['id' => 1, 'name' => 'Tuition Fee', 'amount' => 45000, 'paid' => 20000, 'status' => 'partial'],
    ['id' => 2, 'name' => 'Development Levy', 'amount' => 15000, 'paid' => 0, 'status' => 'unpaid'],
    ['id' => 3, 'name' => 'Examination Fee', 'amount' => 8000, 'paid' => 8000, 'status' => 'paid'],
    ['id' => 4, 'name' => 'Library Fee', 'amount' => 3000, 'paid' => 0, 'status' => 'unpaid'],
    ['id' => 5, 'name' => 'Sports Fee', 'amount' => 5000, 'paid' => 0, 'status' => 'unpaid']
];

$otherDues = [
    ['id' => 6, 'name' => 'Library Fine', 'amount' => 500, 'description' => 'Overdue books'],
    ['id' => 7, 'name' => 'ID Card Replacement', 'amount' => 1000, 'description' => 'Lost student ID'],
    ['id' => 8, 'name' => 'Excursion Fee', 'amount' => 3000, 'description' => 'Educational trip']
];

// Calculate totals
$totalFees = array_sum(array_column($schoolFees, 'amount'));
$totalPaid = array_sum(array_column($schoolFees, 'paid'));
$totalBalance = $totalFees - $totalPaid;
$totalOtherDues = array_sum(array_column($otherDues, 'amount'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Fees | LearnConnect Portal</title>
    
    <?php include '../../includes/portal_styles.php'; ?>
    
    <style>
        /* Enhanced payment page styling with bright colors */
        .payment-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            margin-bottom: 2rem;
            transition: all 0.4s ease;
            position: relative;
        }

        .payment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-gradient);
        }

        .payment-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .card-header-custom {
            background: var(--primary-gradient);
            color: white;
            padding: 1.5rem 2rem;
            font-size: 1.2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .card-header-custom::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }

        .card-header-custom i {
            margin-right: 0.75rem;
            font-size: 1.4rem;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .fee-item {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 2px solid #e2e8f0;
            border-radius: 18px;
            padding: 1.8rem;
            margin-bottom: 1.2rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .fee-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--primary-gradient);
            transform: scaleY(0);
            transition: transform 0.4s ease;
            border-radius: 0 3px 3px 0;
        }

        .fee-item::after {
            content: '';
            position: absolute;
            top: 50%;
            right: 20px;
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 50%;
            opacity: 0;
            transform: translate(20px, -50%) scale(0);
            transition: all 0.4s ease;
        }

        .fee-item:hover {
            border-color: var(--primary);
            background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.2);
        }

        .fee-item:hover::before {
            transform: scaleY(1);
        }

        .fee-item.selected {
            border-color: var(--primary);
            background: linear-gradient(145deg, rgba(59, 130, 246, 0.05) 0%, rgba(59, 130, 246, 0.1) 100%);
            box-shadow: 0 12px 30px rgba(59, 130, 246, 0.25);
            transform: translateY(-2px);
        }

        .fee-item.selected::before {
            transform: scaleY(1);
        }

        .fee-item.selected::after {
            opacity: 1;
            transform: translate(0, -50%) scale(1);
        }

        /* Stats Cards - Restored */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-gradient);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--dark);
            margin-bottom: 0.5rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .stat-label {
            color: #64748b;
            font-weight: 600;
            font-size: 1rem;
        }

        /* Stats Cards - Restored */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--primary-gradient);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            margin-bottom: 1.5rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 900;
            color: var(--dark);
            margin-bottom: 0.5rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .stat-label {
            color: #64748b;
            font-weight: 600;
            font-size: 1rem;
        }

        .fee-checkbox {
            width: 22px;
            height: 22px;
            margin-right: 1.2rem;
            accent-color: var(--primary);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .fee-checkbox:checked {
            transform: scale(1.1);
        }

        .fee-name {
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 0.6rem;
            color: var(--dark);
            transition: color 0.3s ease;
        }

        .fee-item:hover .fee-name {
            color: var(--primary);
        }

        .fee-amount {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--primary);
            text-shadow: 0 1px 2px rgba(59, 130, 246, 0.2);
        }

        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .status-paid {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            color: #166534;
            border: 1px solid #86efac;
        }

        .status-partial {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #92400e;
            border: 1px solid #fbbf24;
        }

        .status-unpaid {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border: 1px solid #f87171;
        }

        .payment-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 2rem;
            font-size: 1.2rem;
            font-weight: 600;
        }

        .card-body {
            padding: 2rem;
        }

        .fee-item {
            background: #f8fafc;
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .fee-item:hover {
            border-color: var(--primary);
            background: #f1f5f9;
        }

        .fee-item.selected {
            border-color: var(--primary);
            background: rgba(59, 130, 246, 0.05);
        }

        .fee-checkbox {
            width: 20px;
            height: 20px;
            margin-right: 1rem;
        }

        .fee-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .fee-amount {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-paid {
            background: #dcfce7;
            color: #166534;
        }

        .status-partial {
            background: #fef3c7;
            color: #92400e;
        }

        .status-unpaid {
            background: #fee2e2;
            color: #991b1b;
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin: 2.5rem 0;
        }

        .payment-method {
            background: linear-gradient(145deg, #f0f9ff 0%, #e0f2fe 100%);
            border: 3px solid #0ea5e9;
            border-radius: 18px;
            padding: 2rem 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            color: #0c4a6e;
        }

        .payment-method::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-gradient);
            opacity: 0;
            transition: opacity 0.4s ease;
            z-index: 1;
        }

        .payment-method > * {
            position: relative;
            z-index: 2;
        }

        .payment-method:hover {
            border-color: var(--primary);
            transform: translateY(-6px) scale(1.05);
            box-shadow: 0 15px 35px rgba(59, 130, 246, 0.25);
            background: linear-gradient(145deg, #dbeafe 0%, #bfdbfe 100%);
        }

        .payment-method.selected {
            border-color: #1d4ed8;
            background: var(--primary-gradient);
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(59, 130, 246, 0.35);
        }

        .payment-method.selected::before {
            opacity: 1;
        }

        .method-icon {
            font-size: 2.8rem;
            margin-bottom: 0.8rem;
            color: #1e40af;
            transition: all 0.4s ease;
            filter: drop-shadow(0 2px 8px rgba(59, 130, 246, 0.3));
        }

        .payment-method:hover .method-icon {
            color: #1d4ed8;
            transform: scale(1.05);
        }

        .payment-method.selected .method-icon {
            color: white;
            transform: scale(1.1);
        }

        .method-name {
            font-weight: 800;
            margin-bottom: 0.4rem;
            font-size: 1.2rem;
            transition: color 0.3s ease;
            color: #1e40af;
        }

        .payment-method:hover .method-name {
            color: #1d4ed8;
        }

        .payment-method.selected .method-name {
            color: white;
        }

        .method-desc {
            font-size: 0.95rem;
            font-weight: 600;
            opacity: 0.9;
            transition: all 0.3s ease;
            color: #0c4a6e;
        }

        .payment-method:hover .method-desc {
            opacity: 1;
            color: #1e40af;
        }

        .payment-method.selected .method-desc {
            opacity: 1;
            color: white;
        }

        .btn-pay {
            background: var(--success-gradient);
            border: none;
            color: white;
            padding: 1.2rem 3.5rem;
            font-size: 1.2rem;
            font-weight: 800;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-pay::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-pay:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 15px 40px rgba(16, 185, 129, 0.5);
            color: white;
        }

        .btn-pay:hover::before {
            left: 100%;
        }

        .btn-pay:active {
            transform: translateY(-2px) scale(1.02);
        }

        .total-display {
            background: var(--primary-gradient);
            color: white;
            padding: 2.5rem;
            border-radius: 20px;
            text-align: center;
            margin: 2.5rem 0;
            box-shadow: 0 12px 35px rgba(59, 130, 246, 0.3);
            position: relative;
            overflow: hidden;
        }

        .total-display::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .total-amount {
            font-size: 3rem;
            font-weight: 900;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            position: relative;
            z-index: 2;
        }

        .total-label {
            font-size: 1.1rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .payment-methods {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../../includes/student_navbar.php'; ?>

    <div class="main-container">
        <div class="container">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #3b82f6, #1e40af);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-value">₦<?php echo number_format($totalFees); ?></div>
                    <div class="stat-label">Total School Fees</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value">₦<?php echo number_format($totalPaid); ?></div>
                    <div class="stat-label">Amount Paid</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-value">₦<?php echo number_format($totalBalance); ?></div>
                    <div class="stat-label">Outstanding Balance</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value">₦<?php echo number_format($totalOtherDues); ?></div>
                    <div class="stat-label">Other Dues</div>
                </div>
            </div>

            <!-- Payment Methods -->
            <div class="payment-card">
                <div class="card-header-custom">
                    <i class="fas fa-credit-card"></i>Choose Payment Method
                </div>
                <div class="card-body">
                    <div class="payment-methods">
                        <div class="payment-method selected" data-method="paystack">
                            <div class="method-icon">
                                <i class="fab fa-cc-visa"></i>
                            </div>
                            <div class="method-name">Paystack</div>
                            <div class="method-desc">Card, Bank Transfer, USSD</div>
                        </div>
                        <div class="payment-method" data-method="bank">
                            <div class="method-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="method-name">Bank Transfer</div>
                            <div class="method-desc">Direct bank payment</div>
                        </div>
                        <div class="payment-method" data-method="mobile">
                            <div class="method-icon">
                                <i class="fas fa-mobile-alt"></i>
                            </div>
                            <div class="method-name">Mobile Money</div>
                            <div class="method-desc">MTN, Airtel, 9mobile</div>
                        </div>
                        <div class="payment-method" data-method="pos">
                            <div class="method-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div class="method-name">POS Terminal</div>
                            <div class="method-desc">Pay at school office</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- School Fees -->
            <div class="payment-card">
                <div class="card-header-custom">
                    <i class="fas fa-graduation-cap"></i>School Fees (2024/2025 - First Term)
                </div>
                <div class="card-body">
                    <?php foreach ($schoolFees as $fee): ?>
                        <div class="fee-item" onclick="toggleFee(<?php echo $fee['id']; ?>)">
                            <div class="d-flex align-items-center">
                                <input type="checkbox" class="fee-checkbox" id="fee_<?php echo $fee['id']; ?>"
                                       value="<?php echo $fee['id']; ?>" data-amount="<?php echo $fee['amount'] - $fee['paid']; ?>"
                                       <?php echo $fee['status'] === 'paid' ? 'disabled' : ''; ?>>

                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fee-name"><?php echo htmlspecialchars($fee['name']); ?></div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="status-badge status-<?php echo $fee['status']; ?>">
                                                    <?php echo ucfirst($fee['status']); ?>
                                                </span>
                                                <?php if ($fee['status'] === 'partial'): ?>
                                                    <small class="text-muted">
                                                        Paid: ₦<?php echo number_format($fee['paid']); ?> of ₦<?php echo number_format($fee['amount']); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <?php if ($fee['status'] !== 'paid'): ?>
                                                <div class="fee-amount">₦<?php echo number_format($fee['amount'] - $fee['paid']); ?></div>
                                                <small class="text-muted">Balance</small>
                                            <?php else: ?>
                                                <div class="text-success fw-bold">
                                                    <i class="fas fa-check-circle me-1"></i>Paid
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Other Dues -->
            <div class="payment-card">
                <div class="card-header-custom">
                    <i class="fas fa-exclamation-triangle"></i>Other Dues & Charges
                </div>
                <div class="card-body">
                    <?php foreach ($otherDues as $due): ?>
                        <div class="fee-item" onclick="toggleOtherDue(<?php echo $due['id']; ?>)">
                            <div class="d-flex align-items-center">
                                <input type="checkbox" class="other-due-checkbox" id="due_<?php echo $due['id']; ?>"
                                       value="<?php echo $due['id']; ?>" data-amount="<?php echo $due['amount']; ?>">

                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fee-name"><?php echo htmlspecialchars($due['name']); ?></div>
                                            <small class="text-muted"><?php echo htmlspecialchars($due['description']); ?></small>
                                        </div>
                                        <div class="text-end">
                                            <div class="fee-amount">₦<?php echo number_format($due['amount']); ?></div>
                                            <small class="text-muted">Due</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Payment Summary & Action -->
            <div class="payment-card">
                <div class="card-header-custom">
                    <i class="fas fa-calculator"></i>Payment Summary
                </div>
                <div class="card-body">
                    <div class="total-display">
                        <div class="total-amount">₦<span id="totalAmount">0</span></div>
                        <div class="total-label">Total Selected Amount</div>
                    </div>

                    <div class="text-center">
                        <button class="btn btn-pay" id="payNowBtn" onclick="processPayment()" disabled>
                            <i class="fas fa-credit-card me-2"></i>Pay Now Securely
                        </button>
                    </div>

                    <div class="mt-4 text-center">
                        <div class="d-flex justify-content-center align-items-center gap-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-shield-alt text-success me-2"></i>
                                <small class="text-muted">SSL Secured</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-lock text-primary me-2"></i>
                                <small class="text-muted">256-bit Encryption</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fab fa-cc-visa text-info me-2"></i>
                                <small class="text-muted">Paystack Powered</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Paystack JS -->
    <script src="https://js.paystack.co/v1/inline.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Global variables
        let selectedTotal = 0;
        let selectedItems = [];

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            initializePaymentMethods();
            updateTotal();
        });

        // Payment method selection
        function initializePaymentMethods() {
            const methods = document.querySelectorAll('.payment-method');
            methods.forEach(method => {
                method.addEventListener('click', function() {
                    methods.forEach(m => m.classList.remove('selected'));
                    this.classList.add('selected');
                });
            });
        }

        // Toggle fee selection
        function toggleFee(feeId) {
            const checkbox = document.getElementById('fee_' + feeId);
            if (!checkbox.disabled) {
                checkbox.checked = !checkbox.checked;
                updateTotal();
            }
        }

        // Toggle other due selection
        function toggleOtherDue(dueId) {
            const checkbox = document.getElementById('due_' + dueId);
            checkbox.checked = !checkbox.checked;
            updateTotal();
        }

        // Update total amount
        function updateTotal() {
            selectedTotal = 0;
            selectedItems = [];

            // Calculate school fees
            const feeCheckboxes = document.querySelectorAll('.fee-checkbox:checked');
            feeCheckboxes.forEach(checkbox => {
                const amount = parseFloat(checkbox.dataset.amount);
                selectedTotal += amount;
                selectedItems.push({
                    type: 'school_fee',
                    id: checkbox.value,
                    amount: amount
                });
            });

            // Calculate other dues
            const dueCheckboxes = document.querySelectorAll('.other-due-checkbox:checked');
            dueCheckboxes.forEach(checkbox => {
                const amount = parseFloat(checkbox.dataset.amount);
                selectedTotal += amount;
                selectedItems.push({
                    type: 'other_due',
                    id: checkbox.value,
                    amount: amount
                });
            });

            // Update display
            document.getElementById('totalAmount').textContent = selectedTotal.toLocaleString();
            document.getElementById('payNowBtn').disabled = selectedTotal === 0;

            // Update fee item styling
            document.querySelectorAll('.fee-item').forEach(item => {
                const checkbox = item.querySelector('input[type="checkbox"]');
                if (checkbox && checkbox.checked) {
                    item.classList.add('selected');
                } else {
                    item.classList.remove('selected');
                }
            });
        }

        // Process payment
        function processPayment() {
            if (selectedTotal === 0) {
                alert('Please select at least one item to pay.');
                return;
            }

            const selectedMethod = document.querySelector('.payment-method.selected');
            if (!selectedMethod) {
                alert('Please select a payment method.');
                return;
            }

            const methodType = selectedMethod.dataset.method;

            if (methodType === 'paystack') {
                initiatePaystackPayment();
            } else {
                alert('This payment method is coming soon!');
            }
        }

        // Initiate Paystack payment
        function initiatePaystackPayment() {
            // Show loading
            const payBtn = document.getElementById('payNowBtn');
            const originalText = payBtn.innerHTML;
            payBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
            payBtn.disabled = true;

            // Prepare payment data
            const paymentData = {
                selected_fees: selectedItems.filter(item => item.type === 'school_fee').map(item => item.id),
                selected_other_dues: selectedItems.filter(item => item.type === 'other_due').map(item => item.id),
                payment_method: 'paystack',
                total_amount: selectedTotal
            };

            console.log('Payment data:', paymentData);

            // Send to payment processor
            fetch('process_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(paymentData)
            })
            .then(response => response.json())
            .then(data => {
                console.log('Payment response:', data);

                if (data.success) {
                    // Redirect to Paystack
                    window.location.href = data.data.authorization_url;
                } else {
                    alert('Payment failed: ' + (data.message || 'Unknown error'));
                    payBtn.innerHTML = originalText;
                    payBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Payment error:', error);
                alert('Payment processing failed. Please try again.');
                payBtn.innerHTML = originalText;
                payBtn.disabled = false;
            });
        }

        // Add event listeners to checkboxes
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('fee-checkbox') || e.target.classList.contains('other-due-checkbox')) {
                updateTotal();
            }
        });
    </script>
</body>
</html>

<?php
require_once '../config/bootstrap.php';
requireAuth();

use App\Models\FlashLoan;
use App\Models\User;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['amount']) || !isset($data['token'])) {
    jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
}

$amount = floatval($data['amount']);
$token = $data['token'];

// Validate amount
if ($amount <= 0 || $amount > 100) {
    jsonResponse(['success' => false, 'message' => 'Amount must be between 0.0001 and 100'], 400);
}

// Token address mapping
$tokenAddresses = [
    'ETH' => '0x0000000000000000000000000000000000000000',
    'USDC' => '0xA0b86991c6218b36c1d19D4a2e9Eb0cE3606eB48',
    'DAI' => '0x6B175474E89094C44Da98b954EedeAC495271d0F'
];

if (!isset($tokenAddresses[$token])) {
    jsonResponse(['success' => false, 'message' => 'Unsupported token'], 400);
}

try {
    $userId = $_SESSION['user_id'];
    $userModel = new User();
    $flashLoanModel = new FlashLoan();
    
    $user = $userModel->findById($userId);
    
    // Calculate fee (0.09%)
    $feeAmount = $amount * 0.0009;
    $repaymentAmount = $amount + $feeAmount;
    
    // Create flash loan request
    $loanId = $flashLoanModel->createRequest([
        'user_id' => $userId,
        'amount' => $amount,
        'token_address' => $tokenAddresses[$token],
        'token_symbol' => $token,
        'repayment_amount' => $repaymentAmount,
        'fee_amount' => $feeAmount
    ]);
    
    // Log transaction
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO transactions (user_id, type, amount, token_address, status) VALUES (?, 'flash_loan', ?, ?, 'pending')");
    $stmt->execute([$userId, $amount, $tokenAddresses[$token]]);
    
    jsonResponse([
        'success' => true,
        'message' => 'Flash loan request submitted successfully',
        'loan_id' => $loanId,
        'amount' => $amount,
        'token' => $token,
        'fee' => $feeAmount,
        'repayment_amount' => $repaymentAmount
    ]);
    
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Failed to submit loan request: ' . $e->getMessage()], 500);
}
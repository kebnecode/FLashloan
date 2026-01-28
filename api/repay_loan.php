<?php
require_once '../../config/bootstrap.php';
requireAuth();

use App\Models\FlashLoan;
use App\Models\User;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$loanId = $_GET['id'] ?? null;

if (!$loanId) {
    jsonResponse(['success' => false, 'message' => 'Loan ID is required'], 400);
}

try {
    $userId = $_SESSION['user_id'];
    $flashLoanModel = new FlashLoan();
    $userModel = new User();
    
    $loan = $flashLoanModel->findById($loanId);
    
    if (!$loan) {
        jsonResponse(['success' => false, 'message' => 'Loan not found'], 404);
    }
    
    if ($loan['user_id'] != $userId) {
        jsonResponse(['success' => false, 'message' => 'Unauthorized'], 403);
    }
    
    if ($loan['status'] !== 'executed') {
        jsonResponse(['success' => false, 'message' => 'Loan is not ready for repayment'], 400);
    }
    
    // Check user balance
    $user = $userModel->findById($userId);
    if ($user['balance'] < $loan['repayment_amount']) {
        jsonResponse(['success' => false, 'message' => 'Insufficient balance for repayment'], 400);
    }
    
    // Process repayment
    $db = getDB();
    $db->beginTransaction();
    
    try {
        // Deduct repayment amount from user balance
        $userModel->updateBalance($userId, $loan['repayment_amount'], 'subtract');
        
        // Update loan status
        $flashLoanModel->markAsRepaid($loanId);
        
        // Log repayment transaction
        $stmt = $db->prepare("INSERT INTO transactions (user_id, type, amount, token_address, status) VALUES (?, 'repayment', ?, ?, 'completed')");
        $stmt->execute([$userId, $loan['repayment_amount'], $loan['token_address']]);
        
        // Log fee transaction
        $stmt = $db->prepare("INSERT INTO transactions (user_id, type, amount, token_address, status) VALUES (?, 'fee', ?, ?, 'completed')");
        $stmt->execute([$userId, $loan['fee_amount'], $loan['token_address']]);
        
        $db->commit();
        
        jsonResponse(['success' => true, 'message' => 'Loan repaid successfully']);
        
    } catch (Exception $e) {
        $db->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Failed to repay loan: ' . $e->getMessage()], 500);
}
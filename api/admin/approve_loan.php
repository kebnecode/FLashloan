<?php
require_once '../../config/bootstrap.php';
requireAuth();
requireAdmin();

use App\Models\FlashLoan;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$loanId = $_GET['id'] ?? null;

if (!$loanId) {
    jsonResponse(['success' => false, 'message' => 'Loan ID is required'], 400);
}

try {
    $flashLoanModel = new FlashLoan();
    $loan = $flashLoanModel->findById($loanId);
    
    if (!$loan) {
        jsonResponse(['success' => false, 'message' => 'Loan not found'], 404);
    }
    
    if ($loan['status'] !== 'pending') {
        jsonResponse(['success' => false, 'message' => 'Loan is not pending'], 400);
    }
    
    // Approve the loan
    $flashLoanModel->approveRequest($loanId);
    
    // Log admin action
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO admin_logs (admin_id, action, description) VALUES (?, 'approve_loan', ?)");
    $stmt->execute([$_SESSION['user_id'], "Approved loan request #{$loanId} for {$loan['amount']} {$loan['token_symbol']}"]);
    
    jsonResponse(['success' => true, 'message' => 'Loan approved successfully']);
    
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Failed to approve loan: ' . $e->getMessage()], 500);
}
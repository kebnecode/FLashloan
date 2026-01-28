<?php
require_once '../config/bootstrap.php';

use App\Models\User;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['wallet_address']) || !isset($data['wallet_type'])) {
    jsonResponse(['success' => false, 'message' => 'Invalid data'], 400);
}

$walletAddress = $data['wallet_address'];
$walletType = $data['wallet_type'];

try {
    $userModel = new User();
    $user = $userModel->findByWalletAddress($walletAddress);
    
    if (!$user) {
        // Create new user with wallet address
        $userId = $userModel->create([
            'wallet_address' => $walletAddress,
            'email' => $walletAddress . '@wallet.user',
            'password' => bin2hex(random_bytes(16)), // Random password for wallet users
            'full_name' => 'Wallet User',
            'role' => 'user'
        ]);
        
        $user = $userModel->findById($userId);
    }
    
    // Update session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['full_name'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['wallet_address'] = $user['wallet_address'];
    
    // Save wallet connection
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO wallet_connections (user_id, wallet_type, wallet_address, is_active) VALUES (?, ?, ?, TRUE) ON DUPLICATE KEY UPDATE is_active = TRUE");
    $stmt->execute([$user['id'], $walletType, $walletAddress]);
    
    jsonResponse([
        'success' => true,
        'message' => 'Wallet connected successfully',
        'redirect' => $user['role'] === 'admin' ? '/admin/dashboard.php' : '/dashboard.php'
    ]);
    
} catch (Exception $e) {
    jsonResponse(['success' => false, 'message' => 'Authentication failed: ' . $e->getMessage()], 500);
}
<?php
require_once 'config/bootstrap.php';
requireAuth();

use App\Models\FlashLoan;
use App\Models\User;

$userModel = new User();
$flashLoanModel = new FlashLoan();

$userId = $_SESSION['user_id'];
$user = $userModel->findById($userId);
$flashLoans = $flashLoanModel->findByUserId($userId, 10);
$totalLoans = $flashLoanModel->countByStatus();
$pendingLoans = $flashLoanModel->countByStatus('pending');
$completedLoans = $flashLoanModel->countByStatus('repaid');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - FlashLoan Blockchain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-bolt"></i> FlashLoan
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 
                    (<span class="badge bg-light text-dark"><?= $_SESSION['user_role'] ?></span>)
                </span>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-3">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Balance</h5>
                        <h2><?= number_format($user['balance'], 4) ?> ETH</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Loans</h5>
                        <h2><?= $totalLoans ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Pending</h5>
                        <h2><?= $pendingLoans ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Repaid</h5>
                        <h2><?= $completedLoans ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-wallet"></i> Wallet Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if ($_SESSION['wallet_address']): ?>
                            <div class="alert alert-success">
                                <strong>Connected Wallet:</strong> <?= htmlspecialchars($_SESSION['wallet_address']) ?>
                                <button class="btn btn-sm btn-outline-success float-end" id="connectWallet">
                                    <i class="fas fa-sync-alt"></i> Refresh
                                </button>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                <strong>No wallet connected</strong>
                                <button class="btn btn-sm btn-outline-primary float-end" id="connectWallet">
                                    <i class="fab fa-ethereum"></i> Connect Wallet
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history"></i> Recent Flash Loans
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($flashLoans)): ?>
                            <p class="text-muted">No flash loan requests yet.</p>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#requestLoanModal">
                                <i class="fas fa-plus"></i> Request Flash Loan
                            </button>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Amount</th>
                                            <th>Token</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($flashLoans as $loan): ?>
                                            <tr>
                                                <td><?= number_format($loan['amount'], 4) ?></td>
                                                <td><?= htmlspecialchars($loan['token_symbol']) ?></td>
                                                <td>
                                                    <span class="badge bg-<?= 
                                                        $loan['status'] === 'pending' ? 'warning' :
                                                        ($loan['status'] === 'approved' ? 'info' :
                                                        ($loan['status'] === 'executed' ? 'primary' :
                                                        ($loan['status'] === 'repaid' ? 'success' : 'danger'))) ?>">
                                                        <?= ucfirst($loan['status']) ?>
                                                    </span>
                                                </td>
                                                <td><?= date('M j, Y', strtotime($loan['created_at'])) ?></td>
                                                <td>
                                                    <?php if ($loan['status'] === 'pending'): ?>
                                                        <button class="btn btn-sm btn-danger" onclick="cancelLoan(<?= $loan['id'] ?>)">
                                                            <i class="fas fa-times"></i> Cancel
                                                        </button>
                                                    <?php elseif ($loan['status'] === 'executed'): ?>
                                                        <button class="btn btn-sm btn-success" onclick="repayLoan(<?= $loan['id'] ?>)">
                                                            <i class="fas fa-money-bill-wave"></i> Repay
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-bolt"></i> Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#requestLoanModal">
                            <i class="fas fa-plus"></i> Request Flash Loan
                        </button>
                        <button class="btn btn-outline-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#depositModal">
                            <i class="fas fa-arrow-down"></i> Deposit Funds
                        </button>
                        <button class="btn btn-outline-success w-100 mb-2" data-bs-toggle="modal" data-bs-target="#withdrawModal">
                            <i class="fas fa-arrow-up"></i> Withdraw Funds
                        </button>
                        <button class="btn btn-outline-info w-100" onclick="viewTransactions()">
                            <i class="fas fa-list"></i> View Transactions
                        </button>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle"></i> Flash Loan Info
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled">
                            <li class="mb-2"><strong>Fee:</strong> 0.09%</li>
                            <li class="mb-2"><strong>Max Amount:</strong> 100 ETH</li>
                            <li class="mb-2"><strong>Repayment:</strong> Instant</li>
                            <li><strong>Supported Tokens:</strong> ETH, USDC, DAI</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Request Loan Modal -->
    <div class="modal fade" id="requestLoanModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Flash Loan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="loanRequestForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount</label>
                            <input type="number" class="form-control" id="amount" name="amount" step="0.0001" required>
                        </div>
                        <div class="mb-3">
                            <label for="token" class="form-label">Token</label>
                            <select class="form-select" id="token" name="token" required>
                                <option value="">Select Token</option>
                                <option value="ETH">Ethereum (ETH)</option>
                                <option value="USDC">USD Coin (USDC)</option>
                                <option value="DAI">Dai Stablecoin (DAI)</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Request Loan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Loan request form submission
        document.getElementById('loanRequestForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = {
                amount: formData.get('amount'),
                token: formData.get('token')
            };
            
            try {
                const response = await fetch('api/loan_request.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Loan Requested!',
                        text: 'Your flash loan request has been submitted',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Request Failed',
                        text: result.message
                    });
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to submit loan request'
                });
            }
        });

        // Connect wallet
        document.getElementById('connectWallet').addEventListener('click', async function() {
            if (typeof window.ethereum !== 'undefined') {
                try {
                    const accounts = await window.ethereum.request({ method: 'eth_requestAccounts' });
                    const walletAddress = accounts[0];
                    
                    const response = await fetch('auth/wallet_auth.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            wallet_address: walletAddress,
                            wallet_type: 'metamask'
                        })
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Connected!',
                            text: 'Wallet connected successfully',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            location.reload();
                        });
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Connection Error',
                        text: 'Failed to connect wallet'
                    });
                }
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'MetaMask Not Found',
                    text: 'Please install MetaMask extension'
                });
            }
        });

        // Cancel loan
        function cancelLoan(loanId) {
            Swal.fire({
                title: 'Cancel Loan Request?',
                text: 'Are you sure you want to cancel this loan request?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, cancel it!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch(`api/cancel_loan.php?id=${loanId}`);
                        const result = await response.json();
                        
                        if (result.success) {
                            Swal.fire('Cancelled!', 'Loan request has been cancelled.', 'success');
                            location.reload();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    } catch (error) {
                        Swal.fire('Error!', 'Failed to cancel loan request', 'error');
                    }
                }
            });
        }

        // Repay loan
        function repayLoan(loanId) {
            Swal.fire({
                title: 'Repay Loan?',
                text: 'Are you sure you want to repay this loan?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, repay it!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch(`api/repay_loan.php?id=${loanId}`);
                        const result = await response.json();
                        
                        if (result.success) {
                            Swal.fire('Repaid!', 'Loan has been repaid successfully.', 'success');
                            location.reload();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    } catch (error) {
                        Swal.fire('Error!', 'Failed to repay loan', 'error');
                    }
                }
            });
        }
    </script>
</body>
</html>
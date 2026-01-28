<?php
require_once '../config/bootstrap.php';
requireAuth();
requireAdmin();

use App\Models\User;
use App\Models\FlashLoan;

$userModel = new User();
$flashLoanModel = new FlashLoan();

$stats = [
    'total_users' => $userModel->count(),
    'total_loans' => $flashLoanModel->countByStatus(),
    'pending_loans' => $flashLoanModel->countByStatus('pending'),
    'completed_loans' => $flashLoanModel->countByStatus('repaid'),
    'total_volume' => $flashLoanModel->getTotalVolume()
];

$pendingRequests = $flashLoanModel->getPendingRequests();
$recentLoans = $flashLoanModel->getAllRequests(null, 10);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FlashLoan Blockchain</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-bolt"></i> FlashLoan Admin
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> 
                    (<span class="badge bg-danger">Admin</span>)
                </span>
                <a class="nav-link" href="../logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-md-2">
                <div class="list-group">
                    <a href="dashboard.php" class="list-group-item list-group-item-action active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="users.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-users"></i> Users
                    </a>
                    <a href="loans.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-money-bill-wave"></i> Loans
                    </a>
                    <a href="transactions.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-exchange-alt"></i> Transactions
                    </a>
                    <a href="settings.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                </div>
            </div>

            <div class="col-md-10">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Total Users</h5>
                                <h2><?= $stats['total_users'] ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Total Loans</h5>
                                <h2><?= $stats['total_loans'] ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Pending Loans</h5>
                                <h2><?= $stats['pending_loans'] ?></h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info mb-3">
                            <div class="card-body">
                                <h5 class="card-title">Total Volume</h5>
                                <h2><?= number_format($stats['total_volume']['total_volume'] ?? 0, 2) ?> ETH</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-clock"></i> Pending Loan Requests
                                </h5>
                            </div>
                            <div class="card-body">
                                <?php if (empty($pendingRequests)): ?>
                                    <p class="text-muted">No pending loan requests.</p>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>User</th>
                                                    <th>Amount</th>
                                                    <th>Token</th>
                                                    <th>Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($pendingRequests as $request): ?>
                                                    <tr>
                                                        <td><?= htmlspecialchars($request['full_name']) ?> (<?= htmlspecialchars($request['email']) ?>)</td>
                                                        <td><?= number_format($request['amount'], 4) ?></td>
                                                        <td><?= htmlspecialchars($request['token_symbol']) ?></td>
                                                        <td><?= date('M j, Y H:i', strtotime($request['created_at'])) ?></td>
                                                        <td>
                                                            <button class="btn btn-sm btn-success" onclick="approveLoan(<?= $request['id'] ?>)">
                                                                <i class="fas fa-check"></i> Approve
                                                            </button>
                                                            <button class="btn btn-sm btn-danger" onclick="rejectLoan(<?= $request['id'] ?>)">
                                                                <i class="fas fa-times"></i> Reject
                                                            </button>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-history"></i> Recent Loans
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>Amount</th>
                                                <th>Token</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentLoans as $loan): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($loan['full_name']) ?></td>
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
                                                    <td><?= date('M j, Y H:i', strtotime($loan['created_at'])) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-chart-bar"></i> System Status
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Database</span>
                                        <span class="badge bg-success">Connected</span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Blockchain</span>
                                        <span class="badge bg-success">Connected</span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Smart Contract</span>
                                        <span class="badge bg-success">Deployed</span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span>Wallet Integrations</span>
                                        <span class="badge bg-warning">2/3</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-tools"></i> Quick Actions
                                </h5>
                            </div>
                            <div class="card-body">
                                <button class="btn btn-primary w-100 mb-2" onclick="window.location.href='users.php'">
                                    <i class="fas fa-users"></i> Manage Users
                                </button>
                                <button class="btn btn-success w-100 mb-2" onclick="window.location.href='loans.php'">
                                    <i class="fas fa-money-bill-wave"></i> Manage Loans
                                </button>
                                <button class="btn btn-info w-100 mb-2" onclick="window.location.href='transactions.php'">
                                    <i class="fas fa-exchange-alt"></i> View Transactions
                                </button>
                                <button class="btn btn-warning w-100" onclick="window.location.href='settings.php'">
                                    <i class="fas fa-cog"></i> System Settings
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function approveLoan(loanId) {
            Swal.fire({
                title: 'Approve Loan Request?',
                text: 'Are you sure you want to approve this loan request?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, approve it!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch(`../api/admin/approve_loan.php?id=${loanId}`);
                        const result = await response.json();
                        
                        if (result.success) {
                            Swal.fire('Approved!', 'Loan request has been approved.', 'success');
                            location.reload();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    } catch (error) {
                        Swal.fire('Error!', 'Failed to approve loan request', 'error');
                    }
                }
            });
        }

        function rejectLoan(loanId) {
            Swal.fire({
                title: 'Reject Loan Request?',
                text: 'Are you sure you want to reject this loan request?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, reject it!'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        const response = await fetch(`../api/admin/reject_loan.php?id=${loanId}`);
                        const result = await response.json();
                        
                        if (result.success) {
                            Swal.fire('Rejected!', 'Loan request has been rejected.', 'success');
                            location.reload();
                        } else {
                            Swal.fire('Error!', result.message, 'error');
                        }
                    } catch (error) {
                        Swal.fire('Error!', 'Failed to reject loan request', 'error');
                    }
                }
            });
        }
    </script>
</body>
</html>
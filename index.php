<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlashLoan Blockchain - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-bolt"></i> FlashLoan
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light ms-2" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-light ms-2" href="register.php">Get Started</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient py-5 text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold">Instant Flash Loans</h1>
                    <p class="lead">Borrow cryptocurrency without collateral. Get funds instantly for arbitrage, trading, and more.</p>
                    <div class="mt-4">
                        <button class="btn btn-light btn-lg me-2" onclick="window.location.href='register.php'">
                            <i class="fas fa-rocket"></i> Get Started
                        </button>
                        <button class="btn btn-outline-light btn-lg" onclick="showDemo()">
                            <i class="fas fa-play"></i> Watch Demo
                        </button>
                    </div>
                </div>
                <div class="col-md-6 text-center">
                    <div class="card bg-dark text-white">
                        <div class="card-body p-4">
                            <h3 class="card-title">Live Stats</h3>
                            <div class="row text-center">
                                <div class="col-4">
                                    <h4 class="text-primary">10K+</h4>
                                    <small>Users</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-success">50K+</h4>
                                    <small>Loans</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-info">$1M+</h4>
                                    <small>Volume</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Powerful Features</h2>
                <p class="lead text-muted">Everything you need for seamless flash lending</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 text-center border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-wrapper bg-primary text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-bolt fa-2x"></i>
                            </div>
                            <h5 class="card-title">Instant Loans</h5>
                            <p class="card-text">Get funds immediately without any collateral requirements. Perfect for arbitrage opportunities.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 text-center border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-wrapper bg-success text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-shield-alt fa-2x"></i>
                            </div>
                            <h5 class="card-title">Secure & Trustless</h5>
                            <p class="card-text">Built on blockchain technology with smart contracts ensuring complete security and transparency.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 text-center border-0 shadow-sm">
                        <div class="card-body">
                            <div class="icon-wrapper bg-info text-white rounded-circle mx-auto mb-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-wallet fa-2x"></i>
                            </div>
                            <h5 class="card-title">Multi-Wallet Support</h5>
                            <p class="card-text">Connect with MetaMask, WalletConnect, and other popular crypto wallets seamlessly.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">How It Works</h2>
                <p class="lead text-muted">Simple 3-step process to get your flash loan</p>
            </div>
            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        1
                    </div>
                    <h5>Connect Wallet</h5>
                    <p>Connect your preferred cryptocurrency wallet to the platform</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        2
                    </div>
                    <h5>Request Loan</h5>
                    <p>Specify amount and token type, submit your flash loan request</p>
                </div>
                <div class="col-md-4 text-center mb-4">
                    <div class="step-number bg-primary text-white rounded-circle mx-auto mb-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-weight: bold;">
                        3
                    </div>
                    <h5>Get Funds</h5>
                    <p>Receive funds instantly and repay within the same transaction</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Token Support Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Supported Tokens</h2>
                <p class="lead text-muted">We support the most popular cryptocurrencies</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-auto mx-3 mb-3">
                    <div class="card border-0 shadow-sm" style="width: 120px;">
                        <div class="card-body text-center">
                            <i class="fab fa-ethereum fa-3x text-primary mb-2"></i>
                            <h6>Ethereum</h6>
                            <small class="text-muted">ETH</small>
                        </div>
                    </div>
                </div>
                <div class="col-auto mx-3 mb-3">
                    <div class="card border-0 shadow-sm" style="width: 120px;">
                        <div class="card-body text-center">
                            <i class="fas fa-dollar-sign fa-3x text-success mb-2"></i>
                            <h6>USD Coin</h6>
                            <small class="text-muted">USDC</small>
                        </div>
                    </div>
                </div>
                <div class="col-auto mx-3 mb-3">
                    <div class="card border-0 shadow-sm" style="width: 120px;">
                        <div class="card-body text-center">
                            <i class="fas fa-coins fa-3x text-warning mb-2"></i>
                            <h6>Dai Stablecoin</h6>
                            <small class="text-muted">DAI</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Frequently Asked Questions</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    What is a flash loan?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    A flash loan is an uncollateralized loan that must be repaid within the same blockchain transaction. It's commonly used for arbitrage, collateral swapping, and other DeFi strategies.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    What are the fees?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We charge a small fee of 0.09% on all flash loans. This fee covers the gas costs and platform maintenance.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    Is my money safe?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, your funds are completely safe. Our platform uses audited smart contracts and follows industry best practices for security. All transactions are recorded on the blockchain for transparency.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-bolt"></i> FlashLoan</h5>
                    <p>Instant flash loans for DeFi opportunities. Secure, fast, and trustless lending.</p>
                </div>
                <div class="col-md-2 mb-4">
                    <h6>Product</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">Features</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Pricing</a></li>
                        <li><a href="#" class="text-white text-decoration-none">API</a></li>
                    </ul>
                </div>
                <div class="col-md-2 mb-4">
                    <h6>Company</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white text-decoration-none">About</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Blog</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Careers</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h6>Connect</h6>
                    <div class="d-flex">
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter fa-2x"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-discord fa-2x"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-telegram fa-2x"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-github fa-2x"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2024 FlashLoan Blockchain. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showDemo() {
            Swal.fire({
                title: 'Flash Loan Demo',
                html: `
                    <div class="text-start">
                        <p>1. Connect your wallet</p>
                        <p>2. Request a flash loan of 1 ETH</p>
                        <p>3. Use funds for arbitrage</p>
                        <p>4. Repay loan + fee (0.0009 ETH)</p>
                        <p>5. Keep the profit!</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Got it!'
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Show welcome notification
        window.addEventListener('load', function() {
            if (!localStorage.getItem('visited')) {
                Swal.fire({
                    title: 'Welcome to FlashLoan!',
                    text: 'Get instant flash loans for your DeFi strategies',
                    icon: 'success',
                    timer: 3000,
                    timerProgressBar: true
                });
                localStorage.setItem('visited', 'true');
            }
        });
    </script>
</body>
</html>
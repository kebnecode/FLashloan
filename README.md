# FlashLoan Blockchain Web Application

A complete flash loan blockchain web application built with PHP, MySQL, Solidity, and integrated with MetaMask and Paystack wallets.

## Features

### Core Features
- **Flash Loan Functionality**: Instant uncollateralized loans with smart contract execution
- **Multi-Wallet Integration**: Support for MetaMask and Paystack wallets
- **User Authentication**: Email/password and wallet-based authentication
- **Admin Panel**: Comprehensive dashboard for managing users and loans
- **Transaction Management**: Complete tracking of all loan requests and repayments
- **Real-time Notifications**: SweetAlert integration for user feedback

### Technical Features
- **Smart Contracts**: Solidity-based flash loan contracts with security features
- **Blockchain Integration**: Web3.php integration for Ethereum interactions
- **Responsive Design**: Bootstrap 5 responsive frontend
- **Security**: Password hashing, session management, and input validation
- **Database**: MySQL with proper indexing and relationships

## Technology Stack

- **Backend**: PHP 8.0+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Blockchain**: Solidity, Web3.php
- **Wallet Integration**: MetaMask, Paystack
- **Notifications**: SweetAlert2
- **Dependency Management**: Composer

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Composer
- Node.js (for development)
- MetaMask browser extension

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd FLashloan
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Database Setup**
   ```bash
   # Create database
   mysql -u root -p -e "CREATE DATABASE flashloan_db;"
   
   # Import schema
   mysql -u root -p flashloan_db < database/schema.sql
   ```

4. **Environment Configuration**
   ```bash
   cp .env.example .env
   # Edit .env file with your configuration
   ```

5. **Configure Environment Variables**
   Update the `.env` file with your settings:
   ```env
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=flashloan_db
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   
   RPC_URL=https://mainnet.infura.io/v3/YOUR_INFURA_PROJECT_ID
   CONTRACT_ADDRESS=your_contract_address
   ```

6. **Smart Contract Deployment**
   - Compile the Solidity contract in `contracts/FlashLoan.sol`
   - Deploy to your preferred Ethereum network
   - Update the contract address in your `.env` file

7. **Web Server Setup**
   ```bash
   # Using PHP built-in server for development
   php -S localhost:8000
   
   # Or configure Apache/Nginx virtual host
   ```

## Project Structure

```
FLashloan/
├── admin/                 # Admin panel files
├── api/                   # API endpoints
├── auth/                  # Authentication files
├── config/                # Configuration files
├── contracts/             # Solidity smart contracts
├── database/              # Database schema and migrations
├── src/                   # PHP source code
│   ├── Database/          # Database classes
│   ├── Models/            # Data models
│   └── Services/          # Service classes
├── .env                   # Environment configuration
├── composer.json          # PHP dependencies
├── index.php              # Homepage
├── login.php              # Login page
├── register.php           # Registration page
├── dashboard.php          # User dashboard
└── logout.php             # Logout functionality
```

## Usage

### For Users
1. Visit the homepage and register for an account
2. Connect your MetaMask wallet or use email/password authentication
3. Request a flash loan by specifying amount and token type
4. Wait for admin approval (in demo mode)
5. Execute your DeFi strategy
6. Repay the loan with the small fee

### For Admins
1. Login with admin credentials
2. Monitor pending loan requests in the dashboard
3. Approve or reject loan requests
4. View system statistics and user management
5. Configure platform settings

## API Endpoints

### User Authentication
- `POST /auth/wallet_auth.php` - Wallet-based authentication
- `POST /login.php` - Email/password login
- `POST /register.php` - User registration

### Flash Loan Operations
- `POST /api/loan_request.php` - Request a flash loan
- `GET /api/repay_loan.php` - Repay a flash loan
- `GET /api/cancel_loan.php` - Cancel a loan request

### Admin Operations
- `GET /api/admin/approve_loan.php` - Approve loan request
- `GET /api/admin/reject_loan.php` - Reject loan request

## Security Features

- Password hashing with bcrypt
- Session management and CSRF protection
- Input validation and sanitization
- SQL injection prevention with prepared statements
- Smart contract security with reentrancy guards
- Rate limiting for API endpoints

## Smart Contract Features

### FlashLoan.sol
- **Flash Loan Functionality**: Core lending mechanism
- **Fee Collection**: 0.09% fee on all loans
- **Security Measures**: Reentrancy protection, access control
- **Event Logging**: Comprehensive event emission for tracking
- **Emergency Functions**: Owner-only withdrawal functions

## Wallet Integration

### MetaMask
- Web3.js integration for Ethereum interactions
- Account connection and signature verification
- Transaction signing and broadcasting

### Paystack (Planned)
- Payment processing for fiat on-ramps
- KYC integration for regulatory compliance
- Multi-currency support

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is licensed under the MIT License.

## Support

For support, please open an issue on the GitHub repository or contact the development team.

## Roadmap

- [ ] Advanced DeFi integration strategies
- [ ] Mobile application development
- [ ] Additional wallet integrations
- [ ] Multi-chain support
- [ ] Advanced analytics dashboard
- [ ] Automated loan approval system
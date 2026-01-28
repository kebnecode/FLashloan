// SPDX-License-Identifier: MIT
pragma solidity ^0.8.0;

import "@openzeppelin/contracts/token/ERC20/IERC20.sol";
import "@openzeppelin/contracts/security/ReentrancyGuard.sol";

interface IFlashLoanReceiver {
    function executeOperation(
        address[] calldata assets,
        uint256[] calldata amounts,
        uint256[] calldata premiums,
        address initiator,
        bytes calldata params
    ) external returns (bool);
}

contract FlashLoan is ReentrancyGuard {
    address public owner;
    uint256 public constant FEE_PERCENTAGE = 9; // 0.09% fee
    uint256 public constant FEE_BASE = 10000;
    
    mapping(address => bool) public authorizedReceivers;
    mapping(address => uint256) public userBalances;
    
    event FlashLoanExecuted(
        address indexed user,
        address[] assets,
        uint256[] amounts,
        uint256[] fees,
        uint256 timestamp
    );
    
    event Deposit(address indexed user, address token, uint256 amount, uint256 timestamp);
    event Withdraw(address indexed user, address token, uint256 amount, uint256 timestamp);
    event FeeCollected(address indexed user, address token, uint256 amount, uint256 timestamp);
    
    modifier onlyOwner() {
        require(msg.sender == owner, "Not owner");
        _;
    }
    
    modifier onlyAuthorized() {
        require(authorizedReceivers[msg.sender], "Not authorized");
        _;
    }
    
    constructor() {
        owner = msg.sender;
        authorizedReceivers[msg.sender] = true;
    }
    
    function flashLoan(
        address[] calldata assets,
        uint256[] calldata amounts,
        bytes calldata params
    ) external nonReentrant {
        require(assets.length == amounts.length, "Arrays length mismatch");
        
        uint256[] memory balancesBefore = new uint256[](assets.length);
        uint256[] memory premiums = new uint256[](assets.length);
        
        // Calculate premiums and check balances
        for (uint256 i = 0; i < assets.length; i++) {
            premiums[i] = (amounts[i] * FEE_PERCENTAGE) / FEE_BASE;
            balancesBefore[i] = IERC20(assets[i]).balanceOf(address(this));
            
            require(
                balancesBefore[i] >= amounts[i],
                "Insufficient liquidity"
            );
            
            // Transfer tokens to borrower
            IERC20(assets[i]).transfer(msg.sender, amounts[i]);
        }
        
        // Execute borrower's operation
        bool success = IFlashLoanReceiver(msg.sender).executeOperation(
            assets,
            amounts,
            premiums,
            msg.sender,
            params
        );
        
        require(success, "Operation failed");
        
        // Check that borrower returned the funds plus premium
        for (uint256 i = 0; i < assets.length; i++) {
            uint256 balanceAfter = IERC20(assets[i]).balanceOf(address(this));
            uint256 expectedBalance = balancesBefore[i] + premiums[i];
            
            require(
                balanceAfter >= expectedBalance,
                "Insufficient repayment"
            );
            
            // Collect fee
            uint256 feeCollected = balanceAfter - balancesBefore[i];
            emit FeeCollected(msg.sender, assets[i], feeCollected, block.timestamp);
        }
        
        emit FlashLoanExecuted(
            msg.sender,
            assets,
            amounts,
            premiums,
            block.timestamp
        );
    }
    
    function deposit(address token, uint256 amount) external nonReentrant {
        require(amount > 0, "Amount must be greater than 0");
        require(IERC20(token).transferFrom(msg.sender, address(this), amount), "Transfer failed");
        
        userBalances[msg.sender] += amount;
        emit Deposit(msg.sender, token, amount, block.timestamp);
    }
    
    function withdraw(address token, uint256 amount) external nonReentrant {
        require(amount > 0, "Amount must be greater than 0");
        require(userBalances[msg.sender] >= amount, "Insufficient balance");
        
        userBalances[msg.sender] -= amount;
        require(IERC20(token).transfer(msg.sender, amount), "Transfer failed");
        
        emit Withdraw(msg.sender, token, amount, block.timestamp);
    }
    
    function getAvailableLiquidity(address token) external view returns (uint256) {
        return IERC20(token).balanceOf(address(this));
    }
    
    function getUserBalance(address user) external view returns (uint256) {
        return userBalances[user];
    }
    
    function authorizeReceiver(address receiver) external onlyOwner {
        authorizedReceivers[receiver] = true;
    }
    
    function deauthorizeReceiver(address receiver) external onlyOwner {
        authorizedReceivers[receiver] = false;
    }
    
    function withdrawProtocolFees(address token, uint256 amount) external onlyOwner {
        require(IERC20(token).transfer(owner, amount), "Transfer failed");
    }
    
    function emergencyWithdraw(address token, uint256 amount) external onlyOwner {
        require(IERC20(token).transfer(owner, amount), "Transfer failed");
    }
    
    // Fallback function to receive ETH
    receive() external payable {}
}
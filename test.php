<?php
// Simple test file to verify PHP setup
echo "FlashLoan Blockchain Application Test\n";
echo "=====================================\n\n";

// Check PHP version
echo "PHP Version: " . phpversion() . "\n";

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'curl', 'openssl'];
foreach ($required_extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✓ Extension '$ext' is loaded\n";
    } else {
        echo "✗ Extension '$ext' is NOT loaded\n";
    }
}

// Check if Composer dependencies are available
if (file_exists('vendor/autoload.php')) {
    echo "✓ Composer autoload file found\n";
    require_once 'vendor/autoload.php';
    echo "✓ Composer dependencies loaded successfully\n";
} else {
    echo "✗ Composer autoload file not found\n";
    echo "Please run 'composer install' to install dependencies\n";
}

// Check if config files exist
if (file_exists('config/bootstrap.php')) {
    echo "✓ Bootstrap configuration file found\n";
} else {
    echo "✗ Bootstrap configuration file not found\n";
}

if (file_exists('.env')) {
    echo "✓ Environment configuration file found\n";
} else {
    echo "✗ Environment configuration file not found\n";
}

// Check database connection (if configured)
try {
    if (file_exists('.env')) {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
        $dotenv->load();
        
        if (!empty($_ENV['DB_HOST']) && !empty($_ENV['DB_DATABASE'])) {
            $dsn = "mysql:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']};dbname={$_ENV['DB_DATABASE']};charset=utf8mb4";
            $pdo = new PDO($dsn, $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
            ]);
            echo "✓ Database connection successful\n";
        } else {
            echo "⚠ Database configuration not complete\n";
        }
    } else {
        echo "⚠ Environment file not found, skipping database test\n";
    }
} catch (Exception $e) {
    echo "✗ Database connection failed: " . $e->getMessage() . "\n";
}

echo "\nApplication Status: ";
if (file_exists('vendor/autoload.php') && file_exists('config/bootstrap.php')) {
    echo "READY\n";
    echo "You can now start the development server with: php -S localhost:8000\n";
} else {
    echo "NOT READY\n";
    echo "Please install dependencies and configure the application\n";
}
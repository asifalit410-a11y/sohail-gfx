CREATE TABLE IF NOT EXISTS contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            phone VARCHAR(40) DEFAULT '',
            service VARCHAR(100) DEFAULT '',
            budget VARCHAR(50) DEFAULT '',
            additional_requirements TEXT DEFAULT NULL,
            message TEXT NOT NULL,
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(150) NOT NULL UNIQUE,
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_number VARCHAR(32) NOT NULL UNIQUE,
            customer_name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            whatsapp VARCHAR(30) NOT NULL,
            service VARCHAR(100) NOT NULL,
            description TEXT NOT NULL,
            requirements TEXT DEFAULT NULL,
            payment_method VARCHAR(50) NOT NULL,
            amount VARCHAR(50) NOT NULL,
            transaction_id VARCHAR(100) NOT NULL,
            screenshot_path VARCHAR(255) DEFAULT '',
            status ENUM('Payment Pending', 'Payment Under Review', 'Payment Verified', 'Order In Progress', 'Order Completed', 'Payment Rejected') DEFAULT 'Payment Under Review',
            admin_notes TEXT DEFAULT NULL,
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_order_num (order_number),
            INDEX idx_status (status),
            INDEX idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS payment_accounts (
            id VARCHAR(50) PRIMARY KEY,
            type VARCHAR(50) NOT NULL,
            name VARCHAR(100) NOT NULL,
            badge VARCHAR(100) DEFAULT '',
            account_title VARCHAR(100) NOT NULL,
            account_number VARCHAR(100) NOT NULL,
            bank_name VARCHAR(100) DEFAULT '',
            iban VARCHAR(100) DEFAULT '',
            instructions TEXT DEFAULT NULL,
            qr_image VARCHAR(255) DEFAULT '',
            is_active TINYINT(1) DEFAULT 1,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            location VARCHAR(120) DEFAULT '',
            rating TINYINT NOT NULL DEFAULT 5,
            comment TEXT NOT NULL,
            badge_color VARCHAR(20) DEFAULT '#111111',
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
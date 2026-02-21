-- =====================================================
-- DATABASE: employee_task_manager
-- =====================================================

CREATE DATABASE IF NOT EXISTS employee_task_manager
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE employee_task_manager;

-- =====================================================
-- USERS TABLE
-- =====================================================

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,

    role ENUM('admin','manager','employee') NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',

    last_login DATETIME NULL,
    last_logout DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT chk_email CHECK (email <> '')
) ENGINE=InnoDB;

-- Index for performance
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_users_status ON users(status);

-- =====================================================
-- EMPLOYEES TABLE
-- =====================================================

CREATE TABLE employees (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL,
    department VARCHAR(100) NOT NULL,

    manager_id INT UNSIGNED NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',

    hired_at DATE NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_employee_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_employee_manager
        FOREIGN KEY (manager_id)
        REFERENCES users(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_employee_department ON employees(department);
CREATE INDEX idx_employee_manager ON employees(manager_id);

-- =====================================================
-- TASKS TABLE
-- =====================================================

CREATE TABLE tasks (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    employee_id INT UNSIGNED NOT NULL,

    title VARCHAR(200) NOT NULL,
    description TEXT NULL,

    status ENUM('Pending','In Progress','Completed') 
        NOT NULL DEFAULT 'Pending',

    hours_spent DECIMAL(5,2) DEFAULT 0.00 CHECK (hours_spent >= 0),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    assigned_date DATE NOT NULL,
    completed_date DATE NULL,

    CONSTRAINT fk_task_employee
        FOREIGN KEY (employee_id)
        REFERENCES employees(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_tasks_status ON tasks(status);
CREATE INDEX idx_tasks_assigned_date ON tasks(assigned_date);
CREATE INDEX idx_tasks_completed_date ON tasks(completed_date);

-- =====================================================
-- LOGIN HISTORY TABLE (SECURITY AUDIT)
-- =====================================================

CREATE TABLE login_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    user_id INT UNSIGNED NOT NULL,
    login_time DATETIME DEFAULT CURRENT_TIMESTAMP,
    logout_time DATETIME NULL,

    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,

    CONSTRAINT fk_login_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_login_user ON login_history(user_id);

-- =====================================================
-- SAMPLE ADMIN USER (Password: admin123)
-- Hash generated using password_hash()
-- =====================================================

INSERT INTO users (name, email, password, role, status)
VALUES (
    'System Admin',
    'admin@example.com',
    '$2y$10$X8cWm1YvE4B8C9G8Vf2yUuO1YqM4l1Q2r5vZQ6gHj3kLmN9oPqR2S',
    'admin',
    'active'
);
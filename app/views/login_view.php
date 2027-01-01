
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Smart Bazaaar</title>

    <link rel="stylesheet" href="public/css/style.css">
    <link rel="stylesheet" href="public/css/login.css">
</head>

<body>

    <main class="login-page">

        <div class="login-container">

            <div class="login-header">
                <h1>Smart Bazaaar</h1>
                <p>Shopping Management System</p>
                <span>Welcome! Please select your account type.</span>
            </div>

            <!-- Account Selection -->
            <div class="login-options" id="accountSelection">

                <div class="login-card">
                    <div class="login-icon">👨‍💼</div>
                    <h2>Admin</h2>
                    <p>Access the complete management system.</p>

                    <button type="button"
                        onclick="showSection('adminLogin')">
                        Login as Admin
                    </button>
                </div>

                <div class="login-card">
                    <div class="login-icon">🛍️</div>
                    <h2>Customer</h2>
                    <p>Login or create an account to start shopping.</p>

                    <button type="button" class="secondary-button"
                        onclick="showSection('customerLogin')">
                        Login as Customer
                    </button>

                    <button type="button" class="secondary-button"
                        onclick="showSection('customerRegister')">
                        Create Account
                    </button>
                </div>

                <div class="login-card">
                    <div class="login-icon">👨‍💻</div>
                    <h2>Manager</h2>
                    <p>View products, customers and categories.</p>

                    <button type="button" class="secondary-button"
                        onclick="showSection('managerLogin')">
                        Login as Manager
                    </button>
                </div>

            </div>

            <!-- Admin Login -->
            <div class="auth-form" id="adminLogin"
                style="display:<?php echo !empty($adminError) ? 'block' : 'none'; ?>;">

                <h2>Admin Login</h2>

                <form id="adminLoginForm"
                    action="login_mvc.php" method="POST">

                    <input type="text" id="adminId"
                        name="adminId"
                        placeholder="Admin User ID" required>

                    <input type="password" id="adminPassword"
                        name="adminPassword"
                        placeholder="Admin Password" required>

                    <button type="submit">Login</button>

                    <?php if (!empty($adminError)) { ?>
                        <p class="message" style="color:red;">
                            <?php echo htmlspecialchars($adminError); ?>
                        </p>
                    <?php } ?>

                </form>

                <button type="button" class="back-button"
                    onclick="showSection('accountSelection')">
                    Back
                </button>

            </div>

            <!-- Manager Login -->
            <div class="auth-form" id="managerLogin"
                style="display:<?php echo !empty($managerError) ? 'block' : 'none'; ?>;">

                <h2>Manager Login</h2>

                <form action="login_mvc.php" method="POST">

                    <input type="text" name="managerId"
                        placeholder="Manager User ID" required>

                    <input type="password" name="managerPassword"
                        placeholder="Manager Password" required>

                    <button type="submit">Login</button>

                    <?php if (!empty($managerError)) { ?>
                        <p class="message" style="color:red;">
                            <?php echo htmlspecialchars($managerError); ?>
                        </p>
                    <?php } ?>

                </form>

                <button type="button" class="back-button"
                    onclick="showSection('accountSelection')">
                    Back
                </button>

            </div>

            <!-- Customer Login -->
            <div class="auth-form" id="customerLogin" style="display:none;">

                <h2>Customer Login</h2>

                <form id="customerLoginForm"
                    action="login_mvc.php" method="POST">

                    <input type="text" id="customerLoginId"
                        name="customerLoginId"
                        placeholder="User ID" required>

                    <input type="password" id="customerLoginPassword"
                        name="customerLoginPassword"
                        placeholder="Password" required>

                    <button type="submit">Login</button>

                    <p class="message" id="customerLoginMessage"></p>

                </form>

                <p class="switch-text">
                    Don't have an account?

                    <a href="#"
                        onclick="showSection('customerRegister'); return false;">
                        Register Now
                    </a>
                </p>

                <button type="button" class="back-button"
                    onclick="showSection('accountSelection')">
                    Back
                </button>

            </div>

            <!-- Customer Registration -->
            <div class="auth-form" id="customerRegister" style="display:none;">

                <h2>Create Customer Account</h2>

                <form id="customerRegisterForm"
                    action="login_mvc.php" method="POST">

                    <input type="text" id="registerName"
                        name="registerName"
                        placeholder="Full Name" required>

                    <input type="text" id="registerUserId"
                        name="registerUserId"
                        placeholder="Create User ID" required>

                    <input type="email" id="registerEmail"
                        name="registerEmail"
                        placeholder="Email Address" required>

                    <input type="password" id="registerPassword"
                        name="registerPassword"
                        placeholder="Create Password" required>

                    <input type="password" id="confirmPassword"
                        name="confirmPassword"
                        placeholder="Confirm Password" required>

                    <button type="submit">Register</button>

                    <p class="message" id="registerMessage"></p>

                </form>

                <p class="switch-text">
                    Already have an account?

                    <a href="#"
                        onclick="showSection('customerLogin'); return false;">
                        Login
                    </a>
                </p>

                <button type="button" class="back-button"
                    onclick="showSection('accountSelection')">
                    Back
                </button>

            </div>

            <!-- Footer -->
            <div class="login-footer">
                <p>© 2026 Smart Bazaaar · Shopping Management System</p>
            </div>

        </div>

    </main>

    <script src="public/js/login.js"></script>

</body>
</html>

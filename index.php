<!DOCTYPE html>
<html>
<head>

<title>CRM System - Login</title>

<link rel="stylesheet" href="assets/css/style.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body class="creative-login-body">

<div class="login-wrapper">
    
    <div class="login-left">
        <div class="login-brand">
            <div class="brand-icon">
                <i class="fas fa-cube"></i>
            </div>
            <h1>CRM System</h1>
            <p>Manage your leads and customers efficiently</p>
        </div>
        <div class="login-features">
            <div class="feature-item">
                <i class="fas fa-chart-line"></i>
                <span>Track Performance</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-users"></i>
                <span>Manage Leads</span>
            </div>
            <div class="feature-item">
                <i class="fas fa-file-export"></i>
                <span>Export Reports</span>
            </div>
        </div>
    </div>

    <div class="login-right">
        <div class="login-box">
            <div class="login-header">
                <h2>Welcome Back</h2>
                <p>Please login to your account</p>
            </div>

            <form method="POST" action="auth/login.php" class="login-form">
                
                <?php if(isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>Invalid username or password</span>
                </div>
                <?php endif; ?>
                
                <div class="input-group">
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <input type="text" name="username" placeholder="Username" required>
                </div>

                <div class="input-group">
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <input type="password" name="password" placeholder="Password" required>
                    <span class="password-toggle">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox">
                        <span>Remember me</span>
                    </label>
                    <a href="#" class="forgot-password">Forgot Password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <span>Login</span>
                    <i class="fas fa-arrow-right"></i>
                </button>

            </form>

<div class="login-footer">
                <p>Secure login to your account</p>
            </div>
        </div>
    </div>

</div>

<script>
    // Password toggle functionality
    document.querySelector('.password-toggle').addEventListener('click', function() {
        const passwordInput = document.querySelector('input[name="password"]');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    // Add animation on load
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('.login-wrapper').classList.add('animate-in');
    });
</script>

</body>
</html>


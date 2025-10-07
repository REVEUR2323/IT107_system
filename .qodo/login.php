<?php
session_start();
// 1. Database Configuration and Connection (Centralized)
// Replace the old connection block with this.
require_once 'config.php'; 
$pdo = get_pdo_connection(); 

// Initialize session variables for login attempt tracking
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}
if (!isset($_SESSION['denied_until'])) {
    $_SESSION['denied_until'] = 0;
}

$error_message = '';
$current_time = time();
$access_denied = false;
$remaining_time = 0;

// Check if access is currently denied
if ($current_time < $_SESSION['denied_until']) {
    $access_denied = true;
    $remaining_time = $_SESSION['denied_until'] - $current_time;
    $error_message = "Access denied. Please wait " . $remaining_time . " seconds.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$access_denied) {
    // IMPORTANT: Trim input for security and consistency
    $id_number = trim($_POST['id-number'] ?? ''); 
    $password = $_POST['password'] ?? '';
    $login_success = false;
    
    // Server-side input validation for required fields
    if (empty($id_number) || empty($password)) {
        $error_message = "Both ID Number and Password are required.";
    } else {
        // Fetch user by ID number (or username, based on your form design - using ID Number as per the provided HTML/PHP)
        $sql = "SELECT id_number, password, username FROM users WHERE id_number = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_number]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            $_SESSION['user_id'] = $user['id_number'];
            $_SESSION['username'] = $user['username'];
            
            // Reset error attempts on successful login
            $_SESSION['login_attempts'] = 0;
            $_SESSION['denied_until'] = 0;
            
            $login_success = true;
            header('Location: index.php'); // Redirect to main page
            exit();
        } else {
            // Invalid credentials
            $error_message = 'Invalid ID number or password.';
            
            // Increment error attempts
            $_SESSION['login_attempts']++;
            
            // Apply time-based access denial logic
            $attempts = $_SESSION['login_attempts'];
            $deny_duration = 0;
            
            // Note: This logic correctly applies the *total* number of attempts
            if ($attempts >= 9) { 
                $deny_duration = 60; // 1 minute
            } elseif ($attempts >= 6) { 
                $deny_duration = 30; // 30 seconds
            } elseif ($attempts >= 3) { 
                $deny_duration = 15; // 15 seconds
            }
            
            if ($deny_duration > 0) {
                 $_SESSION['denied_until'] = $current_time + $deny_duration;
                 $access_denied = true;
                 $remaining_time = $deny_duration;
                 $error_message = "Access denied. Please wait " . $remaining_time . " seconds.";
            }

            // You generally don't reset attempts after a denial, 
            // as the user is locked out until the denial time passes.
        }
    }
}

// Check if Forgot Password should be displayed (after 2 consecutive errors)
$show_forgot_password = $_SESSION['login_attempts'] >= 2;

// Check if log-in button and register link should be disabled (timer running)
$disable_form = $access_denied;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agri Marketplace & eCommerce Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body onpageshow="if (event.persisted) disableBackButton();">
    <div class="login-html">
        <header class="navbar">
        <div class="logo">Agri Marketplace & eCommerce</div>
        <ul class="navbar-links">
            <li><a href="index.html" class="nav-link">Home</a></li>
            <li><a href="register.php" class="nav-link nav-register">Register</a></li>
        </ul>
    </header>
    <div class="background-section">
            
            <img src="../LoginMan.png" alt="login-man" class="login-man">
        </div>
    <div class="login-container">
        
        <div class="-login-form-section">
            <main class="login-main">
                <form class="login-form" action="login.php" method="POST" aria-labelledby="loginFormTitle" autocomplete="on">
                    <h2 id="loginFormTitle">Login</h2>
                    
                    <?php if ($error_message): ?>
                        <p style="color: red; font-weight: bold;"><?php echo htmlspecialchars($error_message); ?></p>
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="id-number"><span style="color: red;">ID Number*</span></label>
                        <input type="text" id="id-number" name="id-number" required aria-required="true" autocomplete="username" placeholder="ID Number" value="<?php echo htmlspecialchars($id_number ?? ''); ?>" <?php if ($disable_form) echo 'disabled'; ?>>
                    </div>
                    <div class="form-group password-group">
                        <label for="password"><span style="color: red;">Password*</span></label>
                        <input type="password" id="password" name="password" required aria-required="true" autocomplete="current-password" placeholder="Password" <?php if ($disable_form) echo 'disabled'; ?>>
                        <span class="show-password-toggle" id="show-password-toggle">Show</span>
                    </div>
                    
                    <?php if ($show_forgot_password): ?>
                        <a href="forgot_password.php" class="forgot-password">Forgot Password? Reset Here</a>
                    <?php else: ?>
                        <a href="#" class="forgot-password" style="visibility: hidden;">Placeholder</a>
                    <?php endif; ?>

                    <button type="submit" aria-label="Login" id="login-button" <?php if ($disable_form) echo 'disabled'; ?>>Login</button>
                    <div class="create-account-text">
                        Don't have an account? <a href="register.php" class="create-account-link" id="register-link" <?php if ($disable_form) echo 'onclick="event.preventDefault();" style="pointer-events: none; color: gray;"'; ?>>Please register here</a>
                    </div>
                </form>
            </main>
        </div>
    </div>
        <div class="login-wave-container"> 
            <div class="login-wave-container">
    <svg class="login-wave" viewBox="0 20 100 100" preserveAspectRatio="none">
    <path d="M0,20 Q1,80 90,40 T900,900 V100 H0 Z" fill="#2e432c" />
    </svg>
</div>
            </div>
    <footer class="login-footer">
        <p>© <span id="year"></span> Agri Marketplace & eCommerce.</p>
    </footer>
    <script>
        document.getElementById("year").textContent = new Date().getFullYear();

        // --- JavaScript Logic for Login ---
        
        // Disable Browser Back Button
        function disableBackButton() {
            window.history.pushState(null, "", window.location.href);
            window.onpopstate = function() {
                window.history.pushState(null, "", window.location.href);
            };
        }
        window.addEventListener('load', disableBackButton);

        // Show/Hide Password Toggle
        const passwordInput = document.getElementById('password');
        const toggleSpan = document.getElementById('show-password-toggle');
        if (passwordInput && toggleSpan) {
            toggleSpan.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleSpan.textContent = 'Hide';
                } else {
                    passwordInput.type = 'password';
                    toggleSpan.textContent = 'Show';
                    toggleSpan.focus(); // Return focus to the toggle
                }
            });
        }
        
        // Timer countdown for Access Denied
        let remainingTime = <?php echo $remaining_time; ?>;
        const loginButton = document.getElementById('login-button');
        const registerLink = document.getElementById('register-link');
        const idNumberInput = document.getElementById('id-number');
        const passwordField = document.getElementById('password');

        function countdown() {
            if (remainingTime > 0) {
                // Find the red error message paragraph
                const errorMessageElement = document.querySelector('p[style*="color: red"]');
                if (errorMessageElement) {
                    errorMessageElement.textContent = "Access denied. Please wait " + remainingTime + " seconds.";
                }
                
                // Disable login elements
                loginButton.disabled = true;
                idNumberInput.disabled = true;
                passwordField.disabled = true;
                registerLink.style.pointerEvents = 'none';
                registerLink.style.color = 'gray';

                remainingTime--;
                setTimeout(countdown, 1000);
            } else {
                // Re-enable login elements
                const errorMessageElement = document.querySelector('p[style*="color: red"]');
                if (errorMessageElement) {
                    errorMessageElement.textContent = "Access granted. Please try again.";
                }
                loginButton.disabled = false;
                idNumberInput.disabled = false;
                passwordField.disabled = false;
                registerLink.style.pointerEvents = 'auto';
                registerLink.style.color = '';
                
                // Reload the page to reset server-side access denied flag and attempts
                window.location.reload(); 
            }
        }

        if (remainingTime > 0) {
            countdown();
        }
        
        // Placeholder for "Page not Found" link functionality - Consider removing this in production
        // It prevents all links from working, including 'register.php' if it's not disabled.
        /*
        document.querySelectorAll('a[href$=".php"], a[href$=".js"]').forEach(link => {
            if (link.href.includes('view-source:')) {
                // Ignore view source links if they exist
            } else {
                link.addEventListener('click', function(event) {
                    // Prevent default navigation
                    event.preventDefault();
                    // Display the "Page not Found" behavior
                    document.body.innerHTML = '<h1>Page not Found</h1><p>The requested resource could not be found.</p>';
                    document.title = 'Page not Found';
                });
            }
        });
        */
        
    </script>
    </div>
</body>
</html>
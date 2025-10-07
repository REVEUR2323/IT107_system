<?php
// 1. Database Connection (Centralized)
require_once 'config.php';
$pdo = get_pdo_connection();

$errors = [];
$success_message = '';
$auth_questions = [];

// Fetch authentication questions for the form
try {
    $stmt = $pdo->query("SELECT id, question_text FROM auth_questions");
    $auth_questions = $stmt->fetchAll();
} catch (PDOException $e) {
    // Non-critical, but user should know questions couldn't load
    $errors[] = "Error fetching security questions: " . $e->getMessage();
}

// Initialize variables for re-populating the form on error
$id_number = $first_name = $middle_initial = $last_name = $ext_name = $sex = $birth_date = $age = $email = $username = $purok = $barangay = $city = $province = $country = $zip_code = '';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Get and TRIM data from registration form for security and consistency
    $id_number = trim($_POST['id_number'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $middle_initial = trim($_POST['middle_initial'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $ext_name = trim($_POST['ext_name'] ?? '');
    $sex = $_POST['sex'] ?? ''; // Select is safe to leave untrimmed
    $birth_date = $_POST['birth_date'] ?? ''; // Date is safe to leave untrimmed
    $age = $_POST['age'] ?? ''; 
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $re_enter_password = $_POST['re_enter_password'] ?? '';
    
    // Address
    $purok = trim($_POST['purok'] ?? '');
    $barangay = trim($_POST['barangay'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $zip_code = trim($_POST['zip_code'] ?? '');
    
    // Authentication - CRITICAL FIX: TRIM ANSWERS
    $auth_q1_id = $_POST['auth_q1'] ?? '';
    $auth_a1 = trim($_POST['auth_a1'] ?? ''); // TRIMMED
    $auth_a1_re = trim($_POST['auth_a1_re'] ?? ''); // TRIMMED
    $auth_q2_id = $_POST['auth_q2'] ?? '';
    $auth_a2 = trim($_POST['auth_a2'] ?? ''); // TRIMMED
    $auth_a2_re = trim($_POST['auth_a2_re'] ?? ''); // TRIMMED
    $auth_q3_id = $_POST['auth_q3'] ?? '';
    $auth_a3 = trim($_POST['auth_a3'] ?? ''); // TRIMMED
    $auth_a3_re = trim($_POST['auth_a3_re'] ?? ''); // TRIMMED


    // --- Server-Side Validation Functions ---

    // Function to check name formatting (First Letter Capital, rest lowercase)
    function is_valid_name_format($name) {
        if (empty($name)) return true;
        // Check if the input name is identical to its ucwords(strtolower()) version
        return $name === ucwords(strtolower($name));
    }

    // Function to check general text validation (CRITICAL FIX: Returns on first error)
    function basic_text_validation($text, $field_name, $allow_address_chars = false) {
        // Double spaces
        if (preg_match('/ {2,}/', $text)) {
            return "Double spaces are not allowed in $field_name.";
        }
        // All capital letters check
        if (ctype_upper(str_replace(' ', '', $text))) {
            return "$field_name will not accept all capital letters.";
        }
        // Three consecutive identical letters
        if (preg_match('/(\w)\1{2}/i', $text)) {
             return "Three (3) consecutive letters (e.g., 'aaa') are not allowed in $field_name.";
        }

        // Numbers followed by letters (e.g., '123a')
        if (preg_match('/[0-9]+[a-zA-Z]/', $text)) {
            return "Numbers followed by letters are not allowed in $field_name.";
        }

        // Special characters check
        // Allow letters, numbers, spaces, and optionally '.', '-', ',' for addresses
        $pattern = $allow_address_chars ? '/[^\p{L}\p{N}\s\.\-\,]/u' : '/[^\p{L}\s]/u';

        if (preg_match($pattern, $text)) {
             return "Special characters are not allowed in $field_name.";
        }

        return ''; // No error
    }

    // --- Start Validation Execution ---

    // ID Number
    if (empty($id_number)) $errors[] = "ID Number is required.";
    // Add validation for ID number format (e.g., only numbers and hyphens if applicable)
    // if (!preg_match('/^[0-9\-]+$/', $id_number)) $errors[] = "Invalid ID number format.";
    
    // Names (First Name, Last Name are required)
    $name_fields = [
        'First Name' => $first_name, 
        'Middle Initial' => $middle_initial, 
        'Last Name' => $last_name, 
        'Extension Name' => $ext_name
    ];

    foreach ($name_fields as $label => $value) {
        // Check for required fields (First Name and Last Name)
        if ($label != 'Extension Name' && $label != 'Middle Initial' && empty($value)) {
            $errors[] = "$label is required.";
            continue; // Skip other checks if required field is empty
        }

        if (!empty($value)) {
            $validation_error = basic_text_validation($value, $label);
            if ($validation_error) {
                $errors[] = $validation_error;
            }
            // Check name format only if the value isn't empty and passed basic validation
            if (empty($validation_error) && !is_valid_name_format($value)) {
                $errors[] = "First Letter of your $label must start with capital, otherwise all letters must be small (Example: Juan Carlo). Current input: $value";
            }
        }
    }
    
    // Sex
    if (empty($sex) || ($sex !== 'male' && $sex !== 'female')) $errors[] = "Sex is required and must be either 'male' or 'female'.";

    // Age/Birthdate
    if (empty($birth_date)) {
        $errors[] = "Birth date is required.";
    } else {
        try {
            $current_date = new DateTime();
            $birth_datetime = new DateTime($birth_date);
            // Check for future date
            if ($birth_datetime > $current_date) {
                $errors[] = "Birth date cannot be in the future.";
            } else {
                $computed_age = $birth_datetime->diff($current_date)->y;

                if ($computed_age < 18) { // Assuming legal age is 18
                    $errors[] = "Only legal age (18+) is allowed for registration. Your computed age is $computed_age.";
                } elseif ((string)$computed_age !== $age) {
                    // This is a sanity check against a tampered client-side computed age
                    $errors[] = "Age mismatch. Age must be computed based on the Birthdate.";
                }
            }
        } catch (\Exception $e) {
             $errors[] = "Invalid birth date format.";
        }
    }


    // Credentials
    if (empty($email)) $errors[] = "Email Address is required.";
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";

    if (empty($username)) $errors[] = "Username is required.";
    if (!empty($username) && !ctype_alnum($username)) $errors[] = "Username can only contain letters and numbers."; // Alphanumeric check is correct for common username rules
    
    // Password Checks
    if (empty($password)) $errors[] = "Password is required.";
    if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters long.";
    if ($password !== $re_enter_password) $errors[] = "Re-enter Password mismatch.";
    
    // Address Validation
    $address_fields = [
        'Purok/Street' => $purok, 
        'Barangay' => $barangay, 
        'Municipal/City' => $city, 
        'Province' => $province, 
        'Country' => $country
    ];
    foreach ($address_fields as $label => $value) {
        if (empty($value)) {
            $errors[] = "$label is required.";
            continue;
        }
        // Allow address characters like '.', '-', ','
        $validation_error = basic_text_validation($value, $label, true); 
        if ($validation_error) $errors[] = $validation_error;
    }
    
    if (empty($zip_code)) $errors[] = "Zip Code is required.";
    if (!empty($zip_code) && !ctype_digit($zip_code)) $errors[] = "Zip Code must contain only numbers."; // Assuming all-numeric zip code

    // Authentication Answers Check - CRITICAL FIX: The answers are now TRIMMED
    if (empty($auth_q1_id) || empty($auth_q2_id) || empty($auth_q3_id)) $errors[] = "All authentication questions must be selected.";
    if (empty($auth_a1) || empty($auth_a2) || empty($auth_a3)) $errors[] = "All authentication answers are required.";
    
    if ($auth_a1 !== $auth_a1_re || $auth_a2 !== $auth_a2_re || $auth_a3 !== $auth_a3_re) {
        $errors[] = "Authentication answers mismatch in re-enter fields.";
    }

    // Check for duplicate ID number, Username, or Email
    if (empty($errors)) {
        // Use a single query to check for all three duplicates
        $sql = "SELECT id_number, username, email FROM users WHERE id_number = ? OR username = ? OR email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_number, $username, $email]);
        $result = $stmt->fetch();

        if ($result) {
            if ($result['id_number'] === $id_number) {
                 $errors[] = "Error: The ID number already exists.";
            }
            if ($result['username'] === $username) {
                $errors[] = "Error: The Username already exists.";
            }
            if ($result['email'] === $email) {
                $errors[] = "Error: The Email already exists.";
            }
        }
    }


    // --- Registration Logic ---
    if (empty($errors)) {
        // Hash the password and authentication answers
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Hash answers (already trimmed)
        $auth_a1_hash = password_hash($auth_a1, PASSWORD_DEFAULT);
        $auth_a2_hash = password_hash($auth_a2, PASSWORD_DEFAULT);
        $auth_a3_hash = password_hash($auth_a3, PASSWORD_DEFAULT);

        // Insert new user
        $insert_sql = "INSERT INTO users (id_number, first_name, middle_initial, last_name, ext_name, sex, birth_date, age, email, username, password, purok, barangay, city, province, country, zip_code, auth_q1_id, auth_a1_hash, auth_q2_id, auth_a2_hash, auth_q3_id, auth_a3_hash) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $insert_stmt = $pdo->prepare($insert_sql);
        
        try {
            $insert_stmt->execute([
                $id_number, $first_name, $middle_initial, $last_name, $ext_name, $sex, $birth_date, $age, $email, $username, $hashed_password, 
                $purok, $barangay, $city, $province, $country, $zip_code, 
                $auth_q1_id, $auth_a1_hash, $auth_q2_id, $auth_a2_hash, $auth_q3_id, $auth_a3_hash
            ]);
            
            // Success: Redirect to login page
            header('Location: login.php');
            exit();
            
        } catch (PDOException $e) {
            // Log this error to a file instead of displaying it to the user in a real application
            $errors[] = "Registration failed due to a database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agri Marketplace & eCommerce Register</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script> 
</head>
<body>
    <header class="navbar">
        <div class="logo">Agri Marketplace & eCommerce</div>
        <ul class="navbar-links">
            <li><a href="index.html" class="nav-link">Home</a></li>
            <li><a href="login.php" class="nav-link nav-login">Login</a></li>
        </ul>
    </header>
    <div class="register-main-content">
    <div class="background-section">
        <img src="../registerWomanBg.png" alt="Farmer Woman" class="farmer-woman">
    </div>
    <div class="form-section">
        <form class="register-form" id="registration-form" action="register.php" method="POST" aria-labelledby="registerFormTitle" autocomplete="off">
            <h2 id="registerFormTitle">Register</h2>
            
            <?php if (!empty($errors)): ?>
                <div class="error-messages">
                    <p style="color: red; font-weight: bold;">Registration Errors:</p>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li style="color: red;"><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <h3 class="section-title">Personal Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="id-number">ID Number <span style="color: red;">*</span></label>
                    <input type="text" id="id-number" name="id_number" required aria-required="true" autocomplete="off" placeholder="xxxx-xxxx" value="<?php echo htmlspecialchars($id_number); ?>">
                    <p class="error-message" id="id-number-error"></p>
                </div>
                <div class="form-group">
                    <label for="first-name">First Name <span style="color: red;">*</span></label>
                    <input type="text" id="first-name" name="first_name" required aria-required="true" autocomplete="given-name" value="<?php echo htmlspecialchars($first_name); ?>">
                    <p class="error-message" id="first-name-error"></p>
                </div>
                <div class="form-group">
                    <label for="middle-initial">Middle Initial <span style="color: red;" >(Optional)</span> </label>
                    <input type="text" id="middle-initial" name="middle_initial" autocomplete="additional-name" value="<?php echo htmlspecialchars($middle_initial); ?>">
                    <p class="error-message" id="middle-initial-error"></p>
                </div>
                <div class="form-group">
                    <label for="last-name">Last Name <span style="color: red;">*</span></label>
                    <input type="text" id="last-name" name="last_name" required aria-required="true" autocomplete="family-name" value="<?php echo htmlspecialchars($last_name); ?>">
                    <p class="error-message" id="last-name-error"></p>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="ext-name">Extension Name <span style="color: red;">(Optional)</span></label>
                    <input type="text" id="ext-name" name="ext_name" value="<?php echo htmlspecialchars($ext_name); ?>">
                    <p class="error-message" id="ext-name-error"></p>
                </div>
                <div class="form-group">
                    <label for="sex">Sex <span style="color: red;">*</span></label>
                    <select id="sex" name="sex" required aria-required="true">
                        <option value="">Select Sex</option>
                        <option value="male" <?php if ($sex === 'male') echo 'selected'; ?>>Male</option>
                        <option value="female" <?php if ($sex === 'female') echo 'selected'; ?>>Female</option>
                    </select>
                    <p class="error-message" id="sex-error"></p>
                </div>
                <div class="form-group">
                    <label for="birth-date">Birth date <span style="color: red;">*</span></label>
                    <input type="date" id="birth-date" name="birth_date" required aria-required="true" value="<?php echo htmlspecialchars($birth_date); ?>">
                    <p class="error-message" id="birth-date-error"></p>
                </div>
                <div class="form-group">
                    <label for="age">Age <span style="color: red;">*</span></label>
                    <input type="text" id="age" name="age" required aria-required="true" readonly value="<?php echo htmlspecialchars($age); ?>">
                    <p class="error-message" id="age-error"></p>
                </div>
            </div>

            <h3 class="section-title">Credentials</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address <span style="color: red;">*</span></label>
                    <input type="email" id="email" name="email" required aria-required="true" autocomplete="email" value="<?php echo htmlspecialchars($email); ?>">
                    <p class="error-message" id="email-error"></p>
                </div>
                <div class="form-group">
                    <label for="username">Username <span style="color: red;">*</span></label>
                    <input type="text" id="username" name="username" required aria-required="true" autocomplete="username" value="<?php echo htmlspecialchars($username); ?>">
                    <p class="error-message" id="username-error"></p>
                </div>
                <div class="form-group password-group">
                    <label for="password">Password <span style="color: red;">*</span></span></label>
                    <input type="password" id="password" name="password" required aria-required="true" autocomplete="new-password">
                    <span class="password-strength-indicator" id="password-strength"></span>
                    <span class="show-password-toggle" id="show-password-toggle">Show</span> 
                    <p class="error-message" id="password-error"></p>
                </div>
                <div class="form-group">
                    <label for="re-enter-password">Re-enter Password <span style="color: red;">*</span></label>
                    <input type="password" id="re-enter-password" name="re_enter_password" required aria-required="true" autocomplete="new-password">
                    <span class="show-password-toggle" id="show-password-toggle-re">Show</span> 
                    <p class="error-message" id="re-enter-password-error"></p>
                </div>
            </div>
            
            <h3 class="section-title">Authentication Questions</h3>
            <div class="form-row">
                <?php for ($i = 1; $i <= 3; $i++): 
                      $current_q_id = ${"auth_q" . $i . "_id"} ?? '';   
                      $current_a = ${"auth_a" . $i} ?? '';
                      $current_a_re = ${"auth_a" . $i . "_re"} ?? '';
                ?>
                <div class="form-group auth-group">
                    <label for="auth-q<?php echo $i; ?>"><span style="color: black;">Question <?php echo $i; ?><span style="color: red;">*</span></span></label>
                    <select id="auth-q<?php echo $i; ?>" name="auth_q<?php echo $i; ?>" required aria-required="true">
                        <option value="">Select a Question</option>
                        <?php foreach ($auth_questions as $q): ?>
                            <option value="<?php echo $q['id']; ?>" <?php if ($q['id'] == $current_q_id) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($q['question_text']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="error-message" id="auth-q<?php echo $i; ?>-error"></p>

                    <label for="auth-a<?php echo $i; ?>"><span style="color: black;">Your Answer<span style="color: red;">*</span></span></label>
                    <input type="text" id="auth-a<?php echo $i; ?>" name="auth_a<?php echo $i; ?>" required aria-required="true" autocomplete="off" value="<?php echo htmlspecialchars($current_a); ?>">
                    <p class="error-message" id="auth-a<?php echo $i; ?>-error"></p>
                    
                    <label for="auth-a<?php echo $i; ?>-re"><span style="color: black;">Re-enter Answer<span style="color: red;">*</span></span></label>
                    <input type="text" id="auth-a<?php echo $i; ?>-re" name="auth_a<?php echo $i; ?>_re" required aria-required="true" autocomplete="off" value="<?php echo htmlspecialchars($current_a_re); ?>">
                    <p class="error-message" id="auth-a<?php echo $i; ?>-re-error"></p>
                </div>
                <?php endfor; ?>
            </div>

            <h3 class="section-title">Address</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="purok">Purok/Street<span style="color: red;">*</span></label>
                    <input type="text" id="purok" name="purok" required aria-required="true" value="<?php echo htmlspecialchars($purok); ?>">
                    <p class="error-message" id="purok-error"></p>
                </div>
                <div class="form-group">
                    <label for="barangay">Barangay<span style="color: red;">*</span></label>
                    <input type="text" id="barangay" name="barangay" required aria-required="true" value="<?php echo htmlspecialchars($barangay); ?>">
                    <p class="error-message" id="barangay-error"></p>
                </div>
                <div class="form-group">
                    <label for="city">Municipal/City<span style="color: red;">*</span></label>
                    <input type="text" id="city" name="city" required aria-required="true" value="<?php echo htmlspecialchars($city); ?>">
                    <p class="error-message" id="city-error"></p>
                </div>
                <div class="form-group">
                    <label for="province">>Province<span style="color: red;">*</span></label>
                    <input type="text" id="province" name="province" required aria-required="true" value="<?php echo htmlspecialchars($province); ?>">
                    <p class="error-message" id="province-error"></p>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="country">Country<span style="color: red;">*</span></label>
                    <input type="text" id="country" name="country" required aria-required="true" value="<?php echo htmlspecialchars($country); ?>">
                    <p class="error-message" id="country-error"></p>
                </div>
                <div class="form-group">
                    <label for="zip-code">Zip Code<span style="color: red;">*</span></label>
                    <input type="text" id="zip-code" name="zip_code" required aria-required="true" value="<?php echo htmlspecialchars($zip_code); ?>">
                    <p class="error-message" id="zip-code-error"></p>
                </div>
            </div>

            <button type="submit" aria-label="Register">Register</button>
            <p class="terms-text">By clicking continue, you agree to our <a href="#" class="terms-link">Terms of Service</a> and <a href="#" class="privacy-link">Privacy Policy</a></p>
        </form>
    </div>
</div>
    </div>
    <div class="register-wave-container">
        <svg class="wave" viewBox="0 0 100 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,30 C25,40 50,10 40,70 C80,25 80,5 100,0 L100,40 L0,40 Z" fill="#2e432c"/>
        </svg>
    </div>
    <footer class="footer">
        <p>© <span id="year"></span> Agri Marketplace & eCommerce.</p>
    </footer>
    
        <script>
        document.getElementById("year").textContent = new Date().getFullYear();
    </script>
    <script>
document.getElementById('birth-date').addEventListener('change', function() {
    var birthDate = new Date(this.value);
    var today = new Date();
    var age = today.getFullYear() - birthDate.getFullYear();
    var m = today.getMonth() - birthDate.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    document.getElementById('age').value = age > 0 ? age : '';
});
</script>
    
    </body>
</html>
```
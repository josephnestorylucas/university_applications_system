<?php
/**
 * University Application Form Processing Script
 * 
 * SECURITY FEATURES:
 * - POST method only
 * - Server-side validation
 * - Input sanitization
 * - SQL injection prevention (PDO prepared statements)
 * - Error handling
 * 
 * @author Senior Backend Engineer
 * @version 1.0.0
 */

// Start output buffering
ob_start();

// Include database connection
require_once 'db_connect.php';

// Initialize variables
$errors = [];
$success = false;

/**
 * STEP 1: VERIFY REQUEST METHOD
 * Only accept POST requests
 */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Method Not Allowed
    die("Error: Only POST method is allowed for form submission.");
}

/**
 * STEP 2: RETRIEVE AND SANITIZE INPUT DATA
 * Use filter_input() for secure data retrieval
 */
$full_name = filter_input(INPUT_POST, 'full_name', FILTER_SANITIZE_SPECIAL_CHARS);
$email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
$phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
$gender = filter_input(INPUT_POST, 'gender', FILTER_SANITIZE_SPECIAL_CHARS);
$program = filter_input(INPUT_POST, 'program', FILTER_SANITIZE_SPECIAL_CHARS);
$qualification = filter_input(INPUT_POST, 'qualification', FILTER_SANITIZE_SPECIAL_CHARS);

/**
 * STEP 3: SERVER-SIDE VALIDATION
 */

// Validate Full Name
if (empty($full_name)) {
    $errors[] = "Full Name is required.";
} elseif (strlen($full_name) < 3) {
    $errors[] = "Full Name must be at least 3 characters long.";
} elseif (strlen($full_name) > 100) {
    $errors[] = "Full Name must not exceed 100 characters.";
}

// Validate Email
if (empty($email)) {
    $errors[] = "Email Address is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid Email Address format.";
} elseif (strlen($email) > 100) {
    $errors[] = "Email Address must not exceed 100 characters.";
}

// Validate Phone Number
if (empty($phone)) {
    $errors[] = "Phone Number is required.";
} elseif (strlen($phone) < 10) {
    $errors[] = "Phone Number must be at least 10 characters long.";
} elseif (strlen($phone) > 20) {
    $errors[] = "Phone Number must not exceed 20 characters.";
}

// Validate Gender
$valid_genders = ['Male', 'Female', 'Other', 'Prefer not to say'];
if (empty($gender)) {
    $errors[] = "Gender is required.";
} elseif (!in_array($gender, $valid_genders)) {
    $errors[] = "Invalid Gender selection.";
}

// Validate Program
$valid_programs = [
    'Computer Science', 
    'Information Technology', 
    'Software Engineering', 
    'Business Administration',
    'Civil Engineering',
    'Electrical Engineering',
    'Mechanical Engineering',
    'Medicine',
    'Nursing',
    'Law'
];
if (empty($program)) {
    $errors[] = "Program is required.";
} elseif (!in_array($program, $valid_programs)) {
    $errors[] = "Invalid Program selection.";
}

// Validate Academic Qualification
$valid_qualifications = [
    'High School Certificate',
    'Diploma',
    'Associate Degree',
    "Bachelor's Degree",
    "Master's Degree",
    'Other'
];
if (empty($qualification)) {
    $errors[] = "Academic Qualification is required.";
} elseif (!in_array($qualification, $valid_qualifications)) {
    $errors[] = "Invalid Academic Qualification selection.";
}

/**
 * STEP 4: CHECK FOR DUPLICATE EMAIL
 * Prevent duplicate applications
 */
if (empty($errors)) {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM applicants WHERE email = :email");
        $stmt->execute(['email' => $email]);
        $count = $stmt->fetchColumn();
        
        if ($count > 0) {
            $errors[] = "An application with this email address already exists.";
        }
    } catch (PDOException $e) {
        error_log("Email Check Error: " . $e->getMessage());
        $errors[] = "Database error occurred. Please try again later.";
    }
}

/**
 * STEP 5: INSERT DATA INTO DATABASE
 * Only if no validation errors exist
 */
if (empty($errors)) {
    try {
        // Prepare SQL statement with placeholders
        $sql = "INSERT INTO applicants (full_name, email, phone, gender, program, qualification) 
                VALUES (:full_name, :email, :phone, :gender, :program, :qualification)";
        
        $stmt = $pdo->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':full_name', $full_name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':gender', $gender, PDO::PARAM_STR);
        $stmt->bindParam(':program', $program, PDO::PARAM_STR);
        $stmt->bindParam(':qualification', $qualification, PDO::PARAM_STR);
        
        // Execute statement
        if ($stmt->execute()) {
            $success = true;
            $applicant_id = $pdo->lastInsertId();
        } else {
            $errors[] = "Failed to submit application. Please try again.";
        }
        
    } catch (PDOException $e) {
        // Log the error (in production, log to file)
        error_log("Database Insert Error: " . $e->getMessage());
        
        // User-friendly error message
        $errors[] = "A database error occurred. Please contact support.";
    }
}

/**
 * STEP 6: DISPLAY RESULTS
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status - University Application System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header class="form-header">
            <h1>🎓 Application Status</h1>
        </header>

        <?php if ($success): ?>
            <!-- SUCCESS MESSAGE -->
            <div class="message success">
                <h2>✅ Application Submitted Successfully!</h2>
                <p>Thank you, <strong><?php echo htmlspecialchars($full_name); ?></strong>!</p>
                <p>Your application has been received and is being processed.</p>
                <p><strong>Application ID:</strong> <?php echo htmlspecialchars($applicant_id); ?></p>
                <p><strong>Program:</strong> <?php echo htmlspecialchars($program); ?></p>
                <p>A confirmation email will be sent to <strong><?php echo htmlspecialchars($email); ?></strong></p>
            </div>
        <?php else: ?>
            <!-- ERROR MESSAGE -->
            <div class="message error">
                <h2>❌ Application Submission Failed</h2>
                <p>Please correct the following errors:</p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Navigation -->
        <div style="padding: 20px 40px;">
            <a href="index.html" style="
                display: inline-block;
                padding: 12px 30px;
                background: #3498db;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                font-weight: 600;
                transition: all 0.3s ease;
            ">← Back to Application Form</a>
        </div>

        <footer class="form-footer">
            <p>&copy; 2025 University Application System | Secure Server-Side Processing</p>
        </footer>
    </div>
</body>
</html>
<?php
// Close database connection
$pdo = null;

// Flush output buffer
ob_end_flush();
?>
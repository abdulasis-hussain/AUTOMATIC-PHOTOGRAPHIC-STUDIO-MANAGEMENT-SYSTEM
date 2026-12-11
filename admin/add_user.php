<?php
require '../includes/db.php';
require '../includes/check_admin_auth.php'; // Ensure only logged-in admins can access

$errors = [];
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);

    // Validation
    if (empty($username) || empty($phone) || empty($password)) {
        $errors[] = "All fields are required.";
    } else {
        // Check for duplicate phone
        $stmt = $conn->prepare("SELECT id FROM admins WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Phone number is already registered.";
        } else {
            // Proceed to insert
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmtInsert = $conn->prepare("INSERT INTO admins (username, phone, password) VALUES (?, ?, ?)");
            $stmtInsert->bind_param("sss", $username, $phone, $hashedPassword);

            if ($stmtInsert->execute()) {
                $success = "Admin registered successfully.";
            } else {
                $errors[] = "Error: " . $stmtInsert->error;
            }

            $stmtInsert->close();
        }
        $stmt->close();
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Admin | Galol Photography</title>
    <style>
       :root { 
    --main-bg: #F2E9E4;           /* kept original soft background */
    --primary: #FF8000;           /* primary orange */
    --dark-text: #22223B;         /* keep dark text as is */
    --accent: #0055FF;            /* complementary blue */
    --input-bg: #fff;
    --input-border: #ccc;
    --input-focus-border: var(--accent);
    --error-bg: #ffe6e6;
    --error-border: #e0b4b4;
    --error-color: #a94442;
    --success-bg: #e6ffed;
    --success-border: #a4d6a4;
    --success-color: #2d772d;
    --shadow-light: rgba(0, 0, 0, 0.08);
    --shadow-strong: rgba(0, 0, 0, 0.15);
}

/* Reset & basics */
* {
    box-sizing: border-box;
    transition: all 0.3s ease;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: var(--main-bg);
    color: var(--dark-text);
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 20px;
}

.container {
    background: #fff;
    max-width: 500px;
    width: 100%;
    padding: 40px 35px;
    border-radius: 20px;
    box-shadow: 0 12px 30px var(--shadow-strong);
    animation: fadeIn 0.5s ease forwards;
}

h2 {
    margin: 0 0 30px 0;
    font-weight: 700;
    font-size: 2rem;
    color: var(--primary);
    text-align: center;
    user-select: none;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--primary);
    user-select: none;
}

input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 14px 18px;
    border: 2px solid var(--input-border);
    border-radius: 12px;
    font-size: 1rem;
    font-weight: 500;
    background-color: var(--input-bg);
    color: var(--dark-text);
    box-shadow: inset 0 2px 5px var(--shadow-light);
    outline-offset: 2px;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus {
    border-color: var(--input-focus-border);
    background-color: #fcfcfc;
    box-shadow: 0 0 8px var(--accent);
}

.btn-modern {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    background: linear-gradient(to right, var(--primary), var(--accent));
    color: #fff;
    font-weight: 700;
    font-size: 1.1rem;
    padding: 14px 0;
    border: none;
    border-radius: 14px;
    cursor: pointer;
    box-shadow: 0 8px 18px rgba(255, 128, 0, 0.4); /* primary orange shadow */
    letter-spacing: 1px;
    user-select: none;
    transition: background 0.3s ease, transform 0.2s ease;
}

.btn-modern:hover {
    background: linear-gradient(to right, #003ecf, #3a6cff); /* darker complementary blue gradient */
    transform: translateY(-3px);
    box-shadow: 0 12px 24px rgba(0, 85, 255, 0.5); /* complementary blue shadow */
}

.btn-modern:active {
    transform: scale(0.97);
    box-shadow: 0 6px 14px rgba(255, 128, 0, 0.3);
}

.back-link {
    display: inline-block;
    margin-top: 30px;
    text-align: center;
    font-weight: 600;
    color: var(--primary);
    text-decoration: none;
    padding: 10px 25px;
    border-radius: 12px;
    border: 2px solid var(--primary);
    user-select: none;
    transition: background 0.3s ease, color 0.3s ease;
}

.back-link:hover {
    background-color: var(--primary);
    color: #fff;
    text-decoration: none;
}

.error, .success {
    padding: 16px 18px;
    border-radius: 14px;
    margin-bottom: 25px;
    font-weight: 600;
    font-size: 1rem;
    user-select: none;
}

.error {
    background-color: var(--error-bg);
    color: var(--error-color);
    border: 1.8px solid var(--error-border);
    box-shadow: 0 3px 10px rgba(169, 68, 66, 0.2);
}

.success {
    background-color: var(--success-bg);
    color: var(--success-color);
    border: 1.8px solid var(--success-border);
    box-shadow: 0 3px 10px rgba(45, 119, 45, 0.2);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 520px) {
    .container {
        padding: 30px 25px;
    }
    h2 {
        font-size: 1.7rem;
    }
}

    </style>
</head>
<body>

    <?php include '../includes/admin_sidebar.php'; ?>
    <?php include '../includes/admin_header.php'; ?>

    <main class="container" role="main" aria-labelledby="pageTitle" tabindex="-1">
      <h2>➕ Add New Admin</h2>

<?php if (!empty($errors)): ?>
    <div class="error" role="alert"><?= implode('<br>', $errors) ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="success" role="alert"><?= $success ?></div>
<?php endif; ?>

<form method="POST">
    <label for="username">Admin Username</label>
    <input type="text" name="username" id="username" placeholder="e.g. admin123" required />

    <label for="phone">Phone Number</label>
    <input type="text" name="phone" id="phone" placeholder="e.g. 0912-345-6789" required 
           pattern="[\d\s\-\+\(\)]{7,}" title="Enter a valid phone number" />

    <label for="password">Password</label>
    <input type="password" name="password" id="password" placeholder="Choose a strong password" required minlength="6" />

    <button type="submit" class="btn-modern">Register Admin</button>
</form>




        <a href="manage_users.php" class="back-link" aria-label="Back to Back to Users">
            ← Back to Users
        </a>
    </main>
</body>
</html>

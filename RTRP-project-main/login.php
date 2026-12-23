<?php
session_start();
if (!empty($_SESSION['login']) && $_SESSION['login'] == 1) {
    header("Location: calculator.php");
    exit();
}

require_once("db_connect.php");

$error = "";
$uid = "";
$registered = isset($_GET['registered']) && $_GET['registered'] === '1';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $uid = trim($_POST['uid'] ?? '');
    $pwd = $_POST['pwd'] ?? '';

    if ($uid === '' || $pwd === '') {
        $error = "Fields cannot be empty";
    } else {
        $stmt = mysqli_prepare($con, "SELECT uid, pwd FROM users WHERE uid = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $uid);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $row = $result ? mysqli_fetch_assoc($result) : null;
            mysqli_stmt_close($stmt);

            if ($row && password_verify($pwd, $row['pwd'])) {
                session_regenerate_id(true);
                $_SESSION['login'] = 1;
                $_SESSION['uid'] = $row['uid'];
                header("Location: calculator.php");
                exit();
            } else {
                $error = "Invalid credentials";
            }
        } else {
            $error = "Database error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Guide - Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background-color: #f0fdf4;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            display: flex;
            width: 100%;
            max-width: 900px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            padding: 50px 35px;
            gap: 30px;
            align-items: center;
        }
        .welcome-panel {
            flex: 1;
            text-align: center;
            padding: 20px;
        }
        .welcome-panel h1 {
            color: #166534;
            font-size: 1.8rem;
            font-weight: bold;
        }
        .form-panel {
            flex: 1;
            padding: 0 20px;
        }
        .form-panel h2 {
            color: #166534;
            text-align: center;
            font-size: 1.6rem;
            margin-bottom: 24px;
        }
        .error-msg {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            margin-bottom: 16px;
            text-align: center;
        }
        .success-msg {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            margin-bottom: 16px;
            text-align: center;
        }
        .field {
            margin-bottom: 16px;
            position: relative;
        }
        .field input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }
        .field input:focus {
            border-color: #16a34a;
        }
        .password-field input {
            padding-right: 40px;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            color: #6b7280;
            padding: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .toggle-password:hover {
            color: #166534;
        }
        .btn {
            width: 100%;
            background-color: #16a34a;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-top: 6px;
        }
        .btn:hover {
            background-color: #15803d;
        }
        .bottom-link {
            text-align: center;
            margin-top: 18px;
            font-size: 0.9rem;
            color: #374151;
        }
        .bottom-link a {
            color: #1d4ed8;
            text-decoration: underline;
        }
        .bottom-link a:hover {
            color: #166534;
        }
        @media (max-width: 720px) {
            .card {
                flex-direction: column;
                padding: 35px 20px;
                gap: 15px;
            }
            .form-panel {
                width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="welcome-panel">
            <h1>Welcome to Green Guide</h1>
        </div>

        <div class="form-panel">
            <h2>Login</h2>

            <?php if ($registered && $error === ""): ?>
                <div class="success-msg" role="status">Account created successfully. Please log in.</div>
            <?php endif; ?>

            <?php if ($error !== ""): ?>
                <div class="error-msg" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" action="login.php" novalidate>
                <div class="field">
                    <input type="text" name="uid" id="uid" placeholder="Username" value="<?php echo htmlspecialchars($uid); ?>" required>
                </div>
                <div class="field password-field">
                    <input type="password" name="pwd" id="pwd" placeholder="Password" required>
                    <button type="button" class="toggle-password" data-target="pwd" aria-label="Toggle password visibility">&#128065;</button>
                </div>
                <button type="submit" class="btn">Login</button>
            </form>

            <div class="bottom-link">
                Don't have an account? <a href="signup.php">Sign Up</a>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.dataset.target);
                if (!input) return;
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                btn.style.color = isPassword ? '#166534' : '#6b7280';
            });
        });
    </script>
</body>
</html>

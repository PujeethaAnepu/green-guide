<?php
session_start();
if (!empty($_SESSION['login']) && $_SESSION['login'] == 1) {
    header("Location: calculator.php");
    exit();
}

require_once("db_connect.php");

$error = "";
$name = "";
$email = "";
$uid = "";
$phone = "";
$age = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $uid = trim($_POST['uid'] ?? '');
    $pwd = $_POST['pwd'] ?? '';
    $cpwd = $_POST['cpwd'] ?? '';
    $phone = trim($_POST['phone'] ?? '');
    $age = trim($_POST['age'] ?? '');

    if ($name === '' || $email === '' || $uid === '' || $pwd === '' || $cpwd === '' || $phone === '' || $age === '') {
        $error = "Details required";
    } elseif (
        !preg_match("/^[a-zA-Z\s.]{2,150}$/", $name) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 100 ||
        !preg_match("/^[a-zA-Z0-9_]{3,15}$/", $uid) ||
        strlen($pwd) < 4 ||
        $pwd !== $cpwd ||
        !preg_match("/^[0-9]{10}$/", $phone) ||
        !ctype_digit($age) ||
        (int)$age < 1 ||
        (int)$age > 99
    ) {
        $error = "Invalid format";
    } else {
        $checkStmt = mysqli_prepare($con, "SELECT uid FROM users WHERE uid = ?");
        mysqli_stmt_bind_param($checkStmt, "s", $uid);
        mysqli_stmt_execute($checkStmt);
        mysqli_stmt_store_result($checkStmt);

        if (mysqli_stmt_num_rows($checkStmt) > 0) {
            $error = "Username exists";
            mysqli_stmt_close($checkStmt);
        } else {
            mysqli_stmt_close($checkStmt);

            $hashedPwd = password_hash($pwd, PASSWORD_DEFAULT);
            $ageInt = (int)$age;

            $insertStmt = mysqli_prepare($con, "INSERT INTO users (name, email, uid, pwd, phone, age) VALUES (?, ?, ?, ?, ?, ?)");
            if ($insertStmt) {
                mysqli_stmt_bind_param($insertStmt, "sssssi", $name, $email, $uid, $hashedPwd, $phone, $ageInt);
                if (mysqli_stmt_execute($insertStmt)) {
                    mysqli_stmt_close($insertStmt);
                    header("Location: login.php?registered=1");
                    exit();
                } else {
                    $error = "Registration failed. Please try again.";
                    mysqli_stmt_close($insertStmt);
                }
            } else {
                $error = "Database error. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Guide - Signup</title>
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
            padding: 40px 30px;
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
            padding: 0 15px;
        }
        .form-panel h2 {
            color: #166534;
            text-align: center;
            font-size: 1.6rem;
            margin-bottom: 20px;
        }
        .error-msg {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            margin-bottom: 14px;
            text-align: center;
        }
        .field {
            margin-bottom: 14px;
            position: relative;
        }
        .field input {
            width: 100%;
            padding: 10px 12px;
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
        .uid-status {
            font-size: 0.8rem;
            margin-top: 4px;
            min-height: 16px;
        }
        .uid-status.available {
            color: #15803d;
        }
        .uid-status.exists {
            color: #b91c1c;
        }
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 16px;
        }
        .btn {
            background-color: #16a34a;
            color: #ffffff;
            border: none;
            padding: 10px 26px;
            border-radius: 5px;
            font-size: 0.95rem;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn:hover {
            background-color: #15803d;
        }
        .bottom-link {
            text-align: center;
            margin-top: 16px;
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
                padding: 30px 20px;
                gap: 10px;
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
            <h2>Signup</h2>

            <?php if ($error !== ""): ?>
                <div class="error-msg" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" action="signup.php" id="signup-form" novalidate>
                <div class="field">
                    <input type="text" name="name" id="name" placeholder="Full Name" value="<?php echo htmlspecialchars($name); ?>" required>
                </div>
                <div class="field">
                    <input type="email" name="email" id="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="field">
                    <input type="text" name="uid" id="uid" placeholder="Username (3-15 chars)" maxlength="15" value="<?php echo htmlspecialchars($uid); ?>" required>
                    <div class="uid-status" id="uid-status"></div>
                </div>
                <div class="field password-field">
                    <input type="password" name="pwd" id="pwd" placeholder="Password" required>
                    <button type="button" class="toggle-password" data-target="pwd" aria-label="Toggle password visibility">&#128065;</button>
                </div>
                <div class="field password-field">
                    <input type="password" name="cpwd" id="cpwd" placeholder="Confirm Password" required>
                    <button type="button" class="toggle-password" data-target="cpwd" aria-label="Toggle confirm password visibility">&#128065;</button>
                </div>
                <div class="field">
                    <input type="tel" name="phone" id="phone" placeholder="Phone Number (10 digits)" maxlength="10" value="<?php echo htmlspecialchars($phone); ?>" required>
                </div>
                <div class="field">
                    <input type="number" name="age" id="age" placeholder="Age" min="1" max="99" value="<?php echo htmlspecialchars($age); ?>" required>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn">Signup</button>
                    <button type="reset" class="btn" id="reset-btn">Reset</button>
                </div>
            </form>

            <div class="bottom-link">
                Already have an account? <a href="login.php">Login</a>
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

        const uidInput = document.getElementById('uid');
        const uidStatus = document.getElementById('uid-status');
        let checkTimer;

        function checkUidAvailability() {
            const val = uidInput.value.trim();
            if (val.length < 3) {
                uidStatus.textContent = '';
                uidStatus.className = 'uid-status';
                return;
            }
            const formData = new FormData();
            formData.append('uid', val);

            fetch('check_uid.php', {
                method: 'POST',
                body: formData
            })
            .then(function (res) { return res.text(); })
            .then(function (data) {
                const status = data.trim();
                if (status === 'exists') {
                    uidStatus.textContent = 'Username exists';
                    uidStatus.className = 'uid-status exists';
                } else if (status === 'available') {
                    uidStatus.textContent = 'Username is available';
                    uidStatus.className = 'uid-status available';
                } else {
                    uidStatus.textContent = '';
                    uidStatus.className = 'uid-status';
                }
            })
            .catch(function () {
                uidStatus.textContent = '';
                uidStatus.className = 'uid-status';
            });
        }

        uidInput.addEventListener('input', function () {
            clearTimeout(checkTimer);
            checkTimer = setTimeout(checkUidAvailability, 350);
        });
        uidInput.addEventListener('blur', checkUidAvailability);

        document.getElementById('reset-btn').addEventListener('click', function () {
            uidStatus.textContent = '';
            uidStatus.className = 'uid-status';
        });
    </script>
</body>
</html>

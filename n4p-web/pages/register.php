<?php
/**
 * N4P (Not4Posers) POS System
 * Register Page - FIXED VERSION
 */

require_once '../includes/config.php';
require_once '../includes/functions.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: ' . APP_URL . '/pages/dashboard.php');
    exit;
}

$message = '';
$message_type = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_btn'])) {
    $username = isset($_POST['username']) ? sanitize($_POST['username']) : '';
    $email = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $full_name = isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $password_confirm = isset($_POST['password_confirm']) ? $_POST['password_confirm'] : '';

    // Validation
    if (empty($username) || empty($email) || empty($full_name) || empty($password) || empty($password_confirm)) {
        $message = 'Semua field harus diisi!';
        $message_type = 'error';
    } elseif ($password !== $password_confirm) {
        $message = 'Password tidak cocok!';
        $message_type = 'error';
    } elseif (strlen($password) < 1) {
        $message = 'Password minimal 1 karakter!';
        $message_type = 'error';
    } elseif (!preg_match('/[A-Za-z0-9]/', $password)) {
        $message = 'Password harus mengandung huruf atau angka!';
        $message_type = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Format email tidak valid!';
        $message_type = 'error';
    } else {
        // Check if username or email already exists
        $check_query = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
        $check_stmt = $conn->prepare($check_query);
        
        if ($check_stmt) {
            $check_stmt->bind_param("ss", $username, $email);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                $message = 'Username atau email sudah terdaftar!';
                $message_type = 'error';
            } else {
                // Hash password and insert user
                $hashed_password = hashPassword($password);
                $insert_query = "INSERT INTO users (username, email, full_name, password, user_role, status) VALUES (?, ?, ?, ?, 'cashier', 'active')";
                $insert_stmt = $conn->prepare($insert_query);

                if ($insert_stmt) {
                    $insert_stmt->bind_param("ssss", $username, $email, $full_name, $hashed_password);

                    if ($insert_stmt->execute()) {
                        $new_user_id = $conn->insert_id;

                        if ($new_user_id > 0) {
                            // Set session
                            $_SESSION['user_id'] = $new_user_id;
                            $_SESSION['username'] = $username;
                            $_SESSION['full_name'] = $full_name;
                            $_SESSION['user_role'] = 'cashier';

                            $message = 'Akun berhasil dibuat! Mengalihkan...';
                            $message_type = 'success';
                            
                            // Redirect to dashboard
                            sleep(1);
                            header('Location: ' . APP_URL . '/pages/dashboard.php');
                            exit;
                        } else {
                            $message = 'Gagal mendapatkan ID user!';
                            $message_type = 'error';
                        }
                    } else {
                        $message = 'Gagal membuat akun: ' . $insert_stmt->error;
                        $message_type = 'error';
                    }
                } else {
                    $message = 'Database error: ' . $conn->error;
                    $message_type = 'error';
                }
            }
        } else {
            $message = 'Database error: ' . $conn->error;
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | N4P - Not4Posers POS System</title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
    <style>
        body {
            margin: 0;
            font-family: 'Arial', sans-serif;
            background: #000;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        #bgVideo {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
        }

        /* Fallback if video doesn't load */
        #bgVideo {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .video-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1;
        }

        .register-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            padding: 30px;
            margin: 10px;
            z-index: 2;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .logo-subtitle {
            font-size: 12px;
            color: #999;
            letter-spacing: 1px;
        }

        .message {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }

        .message.error {
            background-color: #fee2e2;
            color: #c33;
            border: 1px solid #fcc;
        }

        .message.success {
            background-color: #dcfce7;
            color: #2d7a2d;
            border: 1px solid #bfb;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .register-btn {
            width: 100%;
            padding: 10px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .register-btn:hover {
            background: #5568d3;
        }

        .register-btn:active {
            background: #4454b8;
        }

        .register-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }

        .register-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Background Video -->
    <video id="bgVideo" autoplay muted loop>
        <source src="<?php echo APP_URL; ?>/assets/video/login-bg.mp4" type="video/mp4">
        <source src="<?php echo APP_URL; ?>/assets/video/login-bg.webm" type="video/webm">
    </video>
    
    <!-- Background Overlay -->
    <div class="video-overlay"></div>

    <div class="register-container">
        <div class="register-header">
            <div class="logo">N4P</div>
            <div class="logo-subtitle">Not4Posers POS System</div>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="1">
            </div>

            <div class="form-group">
                <label for="password_confirm">Confirm Password</label>
                <input type="password" id="password_confirm" name="password_confirm" required minlength="1">
            </div>

            <button type="submit" name="register_btn" class="register-btn">Create Account</button>
        </form>

        <div class="register-footer">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>

    <script>
        // Animated canvas background as fallback
        const bgVideo = document.getElementById('bgVideo');
        const canvas = document.createElement('canvas');
        canvas.id = 'bgCanvas';
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
        canvas.style.cssText = 'position: fixed; top: 0; left: 0; z-index: 1; display: none;';
        
        // Show canvas if video fails to load
        bgVideo.addEventListener('error', function() {
            bgVideo.style.display = 'none';
            canvas.style.display = 'block';
            document.body.insertBefore(canvas, document.body.firstChild);
            animateCanvas();
        });

        function animateCanvas() {
            const ctx = canvas.getContext('2d');
            let hue = 0;

            function draw() {
                // Create gradient animation
                const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
                const color1 = `hsl(${hue}, 100%, 60%)`;
                const color2 = `hsl(${hue + 60}, 100%, 40%)`;
                
                gradient.addColorStop(0, color1);
                gradient.addColorStop(1, color2);
                
                ctx.fillStyle = gradient;
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                
                hue = (hue + 0.5) % 360;
                requestAnimationFrame(draw);
            }

            draw();
        }

        // Resize canvas on window resize
        window.addEventListener('resize', function() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        });
    </script>
</body>
</html>
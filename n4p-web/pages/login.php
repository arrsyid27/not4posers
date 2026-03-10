<?php
/**
 * N4P (Not4Posers) POS System
 * Login Page - FIXED VERSION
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

// Process login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_btn'])) {
    $username = isset($_POST['username']) ? sanitize($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($username) || empty($password)) {
        $message = 'Username dan password harus diisi!';
        $message_type = 'error';
    } else {
        // Query user
        $query = "SELECT * FROM users WHERE (username = ? OR email = ?) AND status = 'active' LIMIT 1";
        $stmt = $conn->prepare($query);

        if ($stmt) {
            $stmt->bind_param("ss", $username, $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // Verify password
                if (verifyPassword($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['full_name'] = $user['full_name'];
                    $_SESSION['user_role'] = $user['user_role'];

                    // Redirect to dashboard
                    header('Location: ' . APP_URL . '/pages/dashboard.php');
                    exit;
                } else {
                    $message = 'Password salah!';
                    $message_type = 'error';
                }
            } else {
                $message = 'Username atau email tidak ditemukan!';
                $message_type = 'error';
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
    <title>Login | N4P - Not4Posers POS System</title>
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

        .login-button-wrapper {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
        }

        .login-toggle-btn {
            width: 200px;
            padding: 15px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .login-toggle-btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .login-toggle-btn.hidden {
            display: none;
        }

        .login-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            padding: 30px;
            margin: 10px;
            position: relative;
        }

        .login-tab-wrapper {
            display: none;
            animation: slideInDown 0.3s ease-out;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1001;
        }

        .login-tab-wrapper.show {
            display: block;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            color: #333;
        }

        .login-header {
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

        .login-btn {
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

        .login-btn:hover {
            background: #5568d3;
        }

        .login-btn:active {
            background: #4454b8;
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }

        .login-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-footer a:hover {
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

    <!-- Login Button (Initially Visible) -->
    <div class="login-button-wrapper">
        <button class="login-toggle-btn" onclick="showLoginTab()">Login</button>
    </div>

    <!-- Login Tab/Container (Hidden by default) -->
    <div id="loginTabWrapper" class="login-container login-tab-wrapper">
        <button class="close-btn" onclick="hideLoginTab()">✕</button>
        
        <div class="login-header">
            <div class="logo">N4P</div>
            <div class="logo-subtitle">Not4Posers</div>
        </div>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" required autocomplete="off">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" name="login_btn" class="login-btn">Login</button>
        </form>

        <div class="login-footer">
            Don't have an account? <a href="register.php">Register here</a>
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

        function showLoginTab() {
            document.getElementById('loginTabWrapper').classList.add('show');
            document.querySelector('.login-toggle-btn').classList.add('hidden');
            document.getElementById('username').focus();
        }

        function hideLoginTab() {
            document.getElementById('loginTabWrapper').classList.remove('show');
            document.querySelector('.login-toggle-btn').classList.remove('hidden');
        }
    </script>
</body>
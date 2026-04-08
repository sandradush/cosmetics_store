<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = loginUser($_POST['email'], $_POST['password']);
    
    if ($result === true) {
        $_SESSION['success'] = "Welcome back, " . $_SESSION['user_name'] . "!";
        header("Location: index.php");
        exit();
    } else {
        $error = $result;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GlowCosmetics</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: #faf6f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 1000px;
            margin: 2rem;
        }

        .auth-container {
            display: flex;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border: 1px solid #e8e0d5;
        }

        .auth-brand {
            flex: 1;
            background: #1a3a3a;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo h2 {
            font-size: 2rem;
            color: #d4a843;
            margin-top: 1rem;
            font-weight: 700;
        }

        .brand-quote h3 {
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
            text-align: center;
        }

        .brand-quote p {
            color: rgba(255,255,255,0.8);
            text-align: center;
            line-height: 1.6;
        }

        .brand-features {
            list-style: none;
            margin-top: 2rem;
        }

        .brand-features li {
            padding: 0.7rem 0;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #d4a843;
        }

        .auth-form {
            flex: 1;
            padding: 3rem;
            background: white;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h1 {
            font-size: 1.8rem;
            color: #1a3a3a;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #6b6b6b;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1a3a3a;
        }

        .input-group input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e8e0d5;
            border-radius: 12px;
            font-size: 0.95rem;
        }

        .input-group input:focus {
            outline: none;
            border-color: #d4a843;
        }

        .login-btn {
            width: 100%;
            padding: 0.9rem;
            background: #1a3a3a;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 1.5rem;
        }

        .login-btn:hover {
            background: #d4a843;
            color: #1a3a3a;
        }

        .register-link {
            text-align: center;
            color: #6b6b6b;
        }

        .register-link a {
            color: #d4a843;
            text-decoration: none;
        }

        .alert {
            padding: 0.9rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            background: #fdeaea;
            color: #c97b6b;
            border-left: 3px solid #c97b6b;
        }

        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }
            
            .auth-brand {
                padding: 2rem;
            }
            
            .brand-features {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-container">
            <div class="auth-brand">
                <div class="brand-logo">
                    <h2>GlowCosmetics</h2>
                </div>
                <div class="brand-quote">
                    <h3>Welcome Back</h3>
                    <p>Continue your journey to radiant, glowing skin.</p>
                </div>
                <ul class="brand-features">
                    <li>✓ Cruelty-Free Products</li>
                    <li>✓ Natural Ingredients</li>
                    <li>✓ Free Shipping on $50+</li>
                    <li>✓ Member Rewards</li>
                </ul>
            </div>

            <div class="auth-form">
                <div class="form-header">
                    <h1>Sign In</h1>
                    <p>Access your beauty account</p>
                </div>

                <?php if($error): ?>
                    <div class="alert">⚠ <?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="hello@example.com" required>
                    </div>

                    <div class="input-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <button type="submit" class="login-btn">Sign In</button>

                    <div class="register-link">
                        <p>Don't have an account? <a href="register.php">Create Account</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
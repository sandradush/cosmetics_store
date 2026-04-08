<?php
require_once 'inc/config.php';
require_once 'inc/auth.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = registerUser($_POST['name'], $_POST['email'], $_POST['password'], $_POST['confirm_password']);
    
    if ($result === true) {
        $_SESSION['success'] = "Registration successful! Please login.";
        header("Location: login.php");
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
    <title>Register - GlowCosmetics</title>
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
            background: #ffffff;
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
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #d4a843;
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
            font-size: 1.8rem;
            color: #d4a843;
            margin-top: 1rem;
            font-weight: 700;
        }

        .brand-quote h3 {
            font-size: 1.5rem;
            color: #ffffff;
            margin-bottom: 1rem;
            text-align: center;
            font-weight: 600;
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
            opacity: 0.9;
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
            font-weight: 700;
        }

        .form-header p {
            color: #666666;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1a3a3a;
            font-size: 0.9rem;
        }

        .input-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #180909;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s;
            font-family: inherit;
        }

        .input-group input:focus {
            outline: none;
            border-color: #1a3a3a;
            box-shadow: 0 0 0 2px rgba(26, 58, 58, 0.1);
        }

        .register-btn {
            width: 100%;
            padding: 0.9rem;
            background: #1a3a3a;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 1.5rem;
            font-family: inherit;
        }

        .register-btn:hover {
            background: #0f2a2a;
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            color: #666666;
        }

        .login-link a {
            color: #1a3a3a;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .terms {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: #999999;
        }

        .alert {
            padding: 0.9rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            background: #ffebee;
            color: #c62828;
            border-left: 3px solid #c62828;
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
                    <h3>Join Our Community</h3>
                    <p>Create an account for exclusive offers and personalized recommendations.</p>
                </div>
                <ul class="brand-features">
                    <li>✓ Cruelty-Free Products</li>
                    <li>✓ Natural Ingredients</li>
                    <li>✓ Free Shipping on $50+</li>
                    <li>✓ Member Rewards</li>
                    <li>✓ 30-Day Guarantee</li>
                </ul>
            </div>

            <div class="auth-form">
                <div class="form-header">
                    <h1>Create Account</h1>
                    <p>Start your beauty journey</p>
                </div>

                <?php if($error): ?>
                    <div class="alert">⚠ <?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="input-group">
                        <label>Full Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>

                    <div class="input-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="hello@example.com" required>
                    </div>

                    <div class="input-group">
                        <label>Password (min 6 characters)</label>
                        <input type="password" name="password" placeholder="Create a password" required>
                    </div>

                    <div class="input-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" placeholder="Confirm your password" required>
                    </div>

                    <button type="submit" class="register-btn">Create Account</button>

                    <div class="login-link">
                        <p>Already have an account? <a href="login.php">Sign In</a></p>
                    </div>

                    <div class="terms">
                        <p>By creating an account, you agree to our Terms of Service and Privacy Policy</p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
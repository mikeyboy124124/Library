<?php
require_once 'db.php';

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = safe_input('username');
    $email    = safe_input('email');
    $name     = safe_input('name');
    $password = $_POST['password'] ?? '';
    $course   = safe_input('course');
    $year     = safe_input('year');
    $address  = safe_input('address');
    $role     = 'user';

    if ($username && $email && $name && $password && $course && $year && $address) {
        $check = $mysqli->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $check->bind_param('ss', $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $msg = '<div class="alert error">❌ Username or Email already taken.</div>';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("INSERT INTO users (username, email, name, password, role, course, year, address) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param('ssssssss', $username, $email, $name, $hashed, $role, $course, $year, $address);

            if ($stmt->execute()) {
                $msg = '<div class="alert success">✅ Registration successful! You can now <a href="login.php">login</a>.</div>';
            } else {
                $msg = '<div class="alert error">⚠️ Error during registration. Please try again.</div>';
            }
        }
        $check->close();
    } else {
        $msg = '<div class="alert error">⚠️ All fields are required.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Library Registration</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.6)),
                url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=1350&q=80') no-repeat center center/cover;
    position: relative;
}

.register-box {
    position: relative;
    z-index: 2;
    width: 460px;
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    box-shadow: 0 14px 30px rgba(0,0,0,0.35);
    padding: 45px 40px 35px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.3);
}

.register-box h2 {
    margin-bottom: 20px;
    color: #1e3a8a;
    font-weight: 600;
    font-size: 28px;
}

.alert {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
}
.alert.error { background: #fee2e2; color: #b91c1c; }
.alert.success { background: #dcfce7; color: #166534; }

form {
    text-align: left;
}

.form-group {
    position: relative;
    margin-bottom: 20px;
}

.form-group i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6b7280;
    font-size: 18px;
    pointer-events: none;
}

input {
    width: 100%;
    padding: 16px 16px 16px 40px;
    font-size: 16px;
    border-radius: 12px;
    border: 1.5px solid #cbd5e1;
    outline: none;
    transition: all 0.3s ease;
    box-sizing: border-box;
}

input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 12px rgba(37,99,235,0.3);
}

label {
    position: absolute;
    left: 40px;
    top: 16px;
    font-size: 15px;
    color: #9ca3af;
    pointer-events: none;
    transition: all 0.3s ease;
    background: white;
    padding: 0 4px;
}

input:focus + label,
input:not(:placeholder-shown) + label {
    top: -10px;
    left: 36px;
    font-size: 12px;
    color: #2563eb;
}

.btn {
    width: 100%;
    background: linear-gradient(135deg, #2563eb, #1e3a8a);
    border: none;
    padding: 14px;
    border-radius: 12px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    margin-top: 10px;
    transition: transform 0.2s, background 0.3s;
}

.btn:hover {
    background: linear-gradient(135deg, #1e40af, #1e3a8a);
    transform: scale(1.03);
}

p {
    margin-top: 15px;
    font-size: 14px;
    color: #374151;
    text-align: center;
}
p a { color: #2563eb; text-decoration: none; font-weight: 500; }
p a:hover { text-decoration: underline; }

@media (max-width: 500px) {
    .register-box { width: 95%; padding: 35px 25px; }
    h2 { font-size: 24px; }
    input { padding: 14px 14px 14px 38px; font-size: 15px; }
    .btn { padding: 12px; font-size: 15px; }
}
</style>
</head>
<body>

<div class="register-box">
    <h2>📚 Create Account</h2>
    <?php echo $msg; ?>
    <form method="post">
        <div class="form-group">
            <i class="fa fa-user"></i>
            <input name="name" placeholder=" " required>
            <label>Full Name</label>
        </div>
        <div class="form-group">
            <i class="fa fa-user-circle"></i>
            <input name="username" placeholder=" " required>
            <label>Username</label>
        </div>
        <div class="form-group">
            <i class="fa fa-envelope"></i>
            <input name="email" type="email" placeholder=" " required>
            <label>Email Address</label>
        </div>
        <div class="form-group">
            <i class="fa fa-lock"></i>
            <input name="password" type="password" placeholder=" " required>
            <label>Password</label>
        </div>
        <div class="form-group">
            <i class="fa fa-graduation-cap"></i>
            <input name="course" placeholder=" " required>
            <label>Course</label>
        </div>
        <div class="form-group">
            <i class="fa fa-calendar"></i>
            <input name="year" placeholder=" " required>
            <label>Year</label>
        </div>
        <div class="form-group">
            <i class="fa fa-map-marker-alt"></i>
            <input name="address" placeholder=" " required>
            <label>Address</label>
        </div>
        <button class="btn" type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>

</body>
</html>

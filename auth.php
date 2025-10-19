<?php
// auth.php

session_start();

// Database Class
class Database {
    private $host = "localhost";
    private $db_name = "watch_store";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
        return $this->conn;
    }
}

// User Class
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($username, $email, $password) {
        $password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);
        return $stmt->execute();
    }

    public function login($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        if ($result && password_verify($password, $result['password'])) {
            $_SESSION['user'] = $result['username'];
            return true;
        }
        return false;
    }
}

// Handle Form Submission
$db = (new Database())->connect();
$user = new User($db);

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        if ($user->register($_POST['username'], $_POST['email'], $_POST['password'])) {
            $message = "Registration successful!";
        } else {
            $message = "Registration failed.";
        }
    } elseif (isset($_POST['login'])) {
        if ($user->login($_POST['email'], $_POST['password'])) {
    header("Location: index.php");
    exit();
} else {
    $message = "Login failed. Check your credentials.";
}
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login & Register</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
            width: 300px;
        }
        h2 {
            text-align: center;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: white;
            border: none;
            margin-top: 10px;
        }
        .toggle {
            text-align: center;
            margin-top: 10px;
            cursor: pointer;
            color: #007bff;
        }
        .message {
            text-align: center;
            color: green;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 id="formTitle">Register</h2>
        <form method="POST" id="authForm">
            <input type="text" name="username" id="username" placeholder="Username" required>
            <input type="email" name="email" id="email" placeholder="Email" required>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <button type="submit" name="register" id="registerBtn">Register</button>
            <button type="submit" name="login" id="loginBtn" style="display:none;">Login</button>
        </form>
        <div class="toggle" onclick="toggleForm()">Switch to Login</div>
        <div class="message"><?= $message ?></div>
    </div>

    <script>
        let isLogin = false;
        function toggleForm() {
            isLogin = !isLogin;
            document.getElementById('formTitle').innerText = isLogin ? "Login" : "Register";
            document.getElementById('username').style.display = isLogin ? "none" : "block";
            document.getElementById('registerBtn').style.display = isLogin ? "none" : "block";
            document.getElementById('loginBtn').style.display = isLogin ? "block" : "none";
        }
    </script>
</body>
</html>
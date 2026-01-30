<?php
session_start();
// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        :root { --error: #ff4d4d; --success: #2ecc71; }
        body { 
            font-family: 'Segoe UI', sans-serif; background: #f4f7f6; 
            display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0;
        }
        .container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 380px; }
        h2 { text-align: center; color: #333; }
        input { 
            width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; 
            border-radius: 6px; box-sizing: border-box; transition: 0.3s;
        }
        /* Dynamic Validation Classes */
        .invalid { border: 2px solid var(--error) !important; box-shadow: 0 0 8px rgba(255, 77, 77, 0.3); }
        .valid { border: 2px solid var(--success) !important; }
        
        .error-text { color: var(--error); font-size: 13px; display: none; align-items: center; margin-bottom: 10px; }
        .error-text::before { content: '⚠ '; }
        
        button { width: 100%; padding: 12px; background: #3498db; color: white; border: none; cursor: pointer; border-radius: 6px; font-weight: bold; }
        .toggle-link { text-align: center; margin-top: 15px; cursor: pointer; color: #3498db; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <h2 id="formTitle">Login</h2>
    
    <form id="loginForm" action="process.php" method="POST">
        <input type="hidden" name="type" value="login">
        <input type="email" name="email" id="loginEmail" placeholder="Email" required>
        <input type="password" name="password" id="loginPass" placeholder="Password" required>
        <div id="loginError" class="error-text">Wrong credentials. Please try again.</div>
        <button type="submit">Login</button>
    </form>

    <form id="regForm" action="process.php" method="POST" style="display:none;">
        <input type="hidden" name="type" value="register">
        <input type="text" name="fname" placeholder="First Name" required>
        <input type="text" name="lname" placeholder="Last Name" required>
        <input type="number" id="phone" name="phone" placeholder="Phone (11 digits)" required>
        <input type="email" name="regEmail" placeholder="Email" required>
        <input type="password" name="password" id="regPass" placeholder="Password" required>
        <input type="password" name="confirm_password" id="regConfirm" placeholder="Confirm Password" required>
        <div id="regError" class="error-text">Details are incorrect.</div>
        <button type="submit">Register</button>
    </form>

    <div class="toggle-link" onclick="toggleForm()">Don't have an account? Register</div>
</div>

<script>
    // Phone Number 11-digit restriction
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function() {
        if (this.value.length > 11) this.value = this.value.slice(0, 11);
    });

    // Toggle logic
    function toggleForm() {
        const login = document.getElementById('loginForm');
        const reg = document.getElementById('regForm');
        const title = document.getElementById('formTitle');
        if (login.style.display === "none") {
            login.style.display = "block"; reg.style.display = "none"; title.innerText = "Login";
        } else {
            login.style.display = "none"; reg.style.display = "block"; title.innerText = "Register";
        }
    }

    // Check URL for errors to apply red boxes
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('login_failed')) {
        document.getElementById('loginEmail').classList.add('invalid');
        document.getElementById('loginPass').classList.add('invalid');
        document.getElementById('loginError').style.display = 'flex';
    }
    if (urlParams.has('reg_failed')) {
        toggleForm();
        document.getElementById('regError').style.display = 'flex';
    }
</script>
</body>
</html>
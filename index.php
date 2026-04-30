<?php
session_start();

/* OPTIONAL: SHOW MESSAGES */
$message = "";
if(isset($_GET['msg'])){
    $message = $_GET['msg'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EcoGuide Kakamega</title>

<style>

/* ===== BACKGROUND ===== */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: url("images/crying_stone.jpg") no-repeat center center fixed;
    background-size: cover;
}

/* overlay */
body::before {
    content: "";
    position: fixed;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.65);
    z-index: -1;
}

/* ===== NAVBAR ===== */
.navbar {
    display: flex;
    justify-content: space-between;
    padding: 15px 25px;
    background: rgba(0,0,0,0.6);
    color: white;
}

.navbar h2 {
    margin: 0;
}

/* ===== HERO ===== */
.hero {
    text-align: center;
    color: white;
    margin-top: 60px;
}

.hero h1 {
    font-size: 36px;
}

/* ===== FORM CARD ===== */
.container {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}

.card {
    background: rgba(255,255,255,0.95);
    padding: 25px;
    border-radius: 10px;
    width: 90%;
    max-width: 400px;
}

/* ===== INPUTS ===== */
input, select {
    width: 100%;
    padding: 10px;
    margin: 6px 0;
    border-radius: 5px;
    border: 1px solid #ccc;
}

/* ===== BUTTON ===== */
button {
    width: 100%;
    padding: 10px;
    background: #0b3d2e;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #0f5a41;
}

/* ===== TOGGLE ===== */
.toggle {
    text-align: center;
    margin-top: 10px;
    color: #0b3d2e;
    cursor: pointer;
    font-weight: bold;
}

/* ===== ROLE LABEL ===== */
.role-label {
    font-size: 13px;
    background: #e6f2ec;
    padding: 8px;
    margin-bottom: 8px;
    border-left: 4px solid green;
}

/* ===== MESSAGE ===== */
.message {
    text-align: center;
    color: red;
    margin-bottom: 10px;
}

/* ===== RESPONSIVE ===== */
@media(max-width: 600px) {
    .hero h1 {
        font-size: 24px;
    }
}

.hidden {
    display: none;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>EcoGuide Kakamega</h2>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Explore Kakamega with Local Guides</h1>
    <p>Discover nature, culture, and adventure</p>
</div>

<!-- FORM -->
<div class="container">

<div class="card">

<!-- SHOW ERROR MESSAGE -->
<?php if($message): ?>
<div class="message"><?php echo $message; ?></div>
<?php endif; ?>

<!-- LOGIN -->
<div id="loginBox">

<h3>Login</h3>

<form action="login.php" method="POST">

    <input type="text" name="identifier" placeholder="Email or Full Name" required>

    <input type="password" name="password" placeholder="Password" required>

    <select name="role" required>
        <option value="">Login as</option>
        <option value="tourist">Tourist</option>
        <option value="guide">Guide</option>
    </select>

    <button type="submit">Login</button>

</form>

<div class="toggle" onclick="showRegister()">Create Account</div>

</div>

<!-- REGISTER -->
<div id="registerBox" class="hidden">

<h3>Sign Up</h3>

<div class="role-label">
Select your role:
<br>✔ Tourist → Explore & book guides
<br>✔ Guide → Offer guiding services
</div>

<form action="register.php" method="POST" onsubmit="return validatePassword()">

    <input type="text" name="name" placeholder="Full Name" required>

    <input type="email" name="email" placeholder="Email Address" required>

    <input type="password" id="password" name="password" placeholder="Password (min 9 chars)" required>

    <input type="password" id="confirm" placeholder="Confirm Password" required>

    <select name="role" required>
        <option value="">Select Role</option>
        <option value="tourist">Tourist</option>
        <option value="guide">Guide</option>
    </select>

    <button type="submit">Register</button>

</form>

<div class="toggle" onclick="showLogin()">Already have account? Login</div>

</div>

</div>

</div>

<script>

/* TOGGLE */
function showRegister(){
    document.getElementById("loginBox").classList.add("hidden");
    document.getElementById("registerBox").classList.remove("hidden");
}

function showLogin(){
    document.getElementById("registerBox").classList.add("hidden");
    document.getElementById("loginBox").classList.remove("hidden");
}

/* PASSWORD VALIDATION */
function validatePassword(){
    let p = document.getElementById("password").value;
    let c = document.getElementById("confirm").value;

    if(p.length < 9){
        alert("Password must be at least 9 characters");
        return false;
    }

    if(p !== c){
        alert("Passwords do not match");
        return false;
    }

    return true;
}

</script>

</body>
</html>
<?php require BASE_PATH . '/view/layout/header.php'; ?>

<style>

/* ===== PAGE BACKGROUND ===== */
.auth-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 85vh;
    padding: 20px;

    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;

    /* warm orange gradient */
    background: linear-gradient(135deg, #fff1eb, #ffd8cc);
}

/* ===== LOGIN CARD ===== */
.auth-card {
    width: 100%;
    max-width: 420px;

    background: rgba(255,255,255,0.92);

    padding: 45px 35px;

    border-radius: 28px;

    position: relative;
    overflow: hidden;

    backdrop-filter: blur(10px);

    border: 1px solid rgba(255,255,255,0.5);

    box-shadow:
        0 15px 35px rgba(244, 109, 68, 0.18),
        0 5px 15px rgba(0,0,0,0.08);

    animation: cardShow 0.5s ease;
}

/* decorative glow */
.auth-card::before {
    content: "";
    position: absolute;

    width: 180px;
    height: 180px;

    background: #f46d44;

    border-radius: 50%;

    top: -80px;
    right: -80px;

    opacity: 0.12;
}

.auth-card::after {
    content: "";
    position: absolute;

    width: 160px;
    height: 160px;

    background: #ffb199;

    border-radius: 50%;

    bottom: -80px;
    left: -80px;

    opacity: 0.15;
}

/* animation */
@keyframes cardShow {
    from {
        opacity: 0;
        transform: translateY(25px) scale(0.97);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* ===== TITLE ===== */
.auth-card h2 {
    text-align: center;

    font-size: 34px;

    margin-bottom: 28px;

    color: #f46d44;

    font-weight: 700;

    letter-spacing: 1px;
}

/* ===== INPUTS ===== */
.auth-card input[type="email"],
.auth-card input[type="password"] {

    width: 100%;

    padding: 14px 16px;

    margin-bottom: 18px;

    border-radius: 14px;

    border: 2px solid #ffe0d6;

    background: #fffaf8;

    font-size: 15px;

    box-sizing: border-box;

    transition: all 0.3s ease;

    outline: none;
}

/* focus effect */
.auth-card input:focus {

    border-color: #f46d44;

    background: #ffffff;

    box-shadow: 0 0 12px rgba(244, 109, 68, 0.25);
}

/* ===== BUTTON ===== */
.auth-card button {

    width: 100%;

    padding: 14px;

    border: none;

    border-radius: 14px;

    background: linear-gradient(135deg, #f46d44, #ff8a65);

    color: white;

    font-size: 16px;

    font-weight: 700;

    cursor: pointer;

    transition: all 0.3s ease;
}

/* hover */
.auth-card button:hover {

    transform: translateY(-3px);

    box-shadow: 0 12px 25px rgba(244, 109, 68, 0.35);
}

/* ===== TEXT ===== */
.auth-card p {

    text-align: center;

    margin-top: 20px;

    color: #666;

    font-size: 14px;
}

/* link */
.auth-card a {

    color: #f46d44;

    text-decoration: none;

    font-weight: 700;
}

.auth-card a:hover {
    text-decoration: underline;
}

/* ===== ERROR BOX ===== */
.error-box {

    background: #ffe7df;

    color: #d84315;

    padding: 12px;

    border-radius: 12px;

    margin-bottom: 15px;

    font-size: 14px;
}

</style>

<div class="auth-container">

    <div class="auth-card">

<form method="POST" action="index.php?page=login-submit">

    <h2>Login</h2>

    <input type="email" name="email" placeholder="Email" required>
    <br>

    <input type="password" name="password" placeholder="Password" required>
    <br>

    <input type="hidden" name="redirect"
           value="<?= htmlspecialchars($_GET['redirect'] ?? 'index.php?page=home') ?>">


    <button type="submit">Login</button>

    <input type="hidden" name="redirect" value="<?= $_GET['redirect'] ?? 'index.php?page=home' ?>">

    <p>
        Don't have an account?
        <a href="<?= BASE_URL ?>/Public/index.php?page=register">Register here</a>
    </p>




</form>
  </div>

</div>
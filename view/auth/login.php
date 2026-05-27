<?php require BASE_PATH . '/view/layout/header.php'; ?>

<style>

/* ===== PAGE BACKGROUND ===== */
.login-container {
    display: flex;
    justify-content: center;
    align-items: center;

    min-height: 85vh;
    padding: 20px;

    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;

    background: linear-gradient(135deg, #fff2ed, #ffd9cc);
}

/* ===== LOGIN CARD ===== */
.login-card {

    width: 100%;
    max-width: 430px;

    background: rgba(255,255,255,0.92);

    padding: 45px 35px;

    border-radius: 30px;

    position: relative;
    overflow: hidden;

    backdrop-filter: blur(10px);

    border: 1px solid rgba(255,255,255,0.5);

    box-shadow:
        0 15px 40px rgba(244, 109, 68, 0.18),
        0 5px 15px rgba(0,0,0,0.08);

    animation: showCard 0.5s ease;
}

/* decorative circles */
.login-card::before {
    content: "";

    position: absolute;

    width: 180px;
    height: 180px;

    background: #f46d44;

    border-radius: 50%;

    top: -90px;
    right: -90px;

    opacity: 0.12;
}

.login-card::after {
    content: "";

    position: absolute;

    width: 160px;
    height: 160px;

    background: #ffb39c;

    border-radius: 50%;

    bottom: -80px;
    left: -80px;

    opacity: 0.15;
}

/* animation */
@keyframes showCard {

    from {
        opacity: 0;
        transform: translateY(25px) scale(0.96);
    }

    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* ===== TITLE ===== */
.login-card h2 {

    text-align: center;

    margin-bottom: 28px;

    font-size: 34px;

    color: #f46d44;

    font-weight: 700;

    letter-spacing: 1px;
}

/* ===== INPUTS ===== */
.login-card input {

    width: 100%;

    padding: 14px 16px;

    margin-bottom: 18px;

    border-radius: 14px;

    border: 2px solid #ffe2d9;

    background: #fffaf8;

    font-size: 15px;

    box-sizing: border-box;

    transition: all 0.3s ease;

    outline: none;
}

/* focus effect */
.login-card input:focus {

    border-color: #f46d44;

    background: #ffffff;

    box-shadow: 0 0 12px rgba(244, 109, 68, 0.25);
}

/* ===== ERROR TEXT ===== */
.field-error {

    color: red;

    font-size: 13px;

    display: block;

    margin-top: -10px;

    margin-bottom: 12px;
}

/* ===== BUTTON ===== */
.login-card button {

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

    margin-top: 8px;
}

/* hover */
.login-card button:hover {

    transform: translateY(-3px);

    box-shadow: 0 12px 24px rgba(244, 109, 68, 0.35);
}

/* ===== REGISTER TEXT ===== */
.register-link-text {

    text-align: center;

    margin-top: 22px;

    font-size: 14px;

    color: #666;
}

/* link */
.register-link-text a {

    color: #f46d44;

    font-weight: 700;

    text-decoration: none;
}

.register-link-text a:hover {
    text-decoration: underline;
}

</style>

<?php
function displayError($error)
{
    if (is_array($error)) {
        return htmlspecialchars($error[0] ?? '', ENT_QUOTES, 'UTF-8');
    }

    return htmlspecialchars($error ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<div class="login-container">

    <div class="login-card">

        <form method="POST" action="index.php?page=login-submit">

            <h2>Login</h2>

            <!-- EMAIL -->
            <input 
                type="email" 
                name="email" 
                placeholder="Email"
                value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
            >

            <span class="field-error">
                <?= displayError($error['email'] ?? '') ?>
            </span>

            <!-- PASSWORD -->
            <input 
                type="password" 
                name="password" 
                placeholder="Password"
            >

            <span class="field-error">
                <?= displayError($error['password'] ?? '') ?>
            </span>

            <button type="submit">Login</button>

            <p class="register-link-text">
                Don't have an account?
                <a href="index.php?page=register">Register here</a>
            </p>

        </form>

    </div>

</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>
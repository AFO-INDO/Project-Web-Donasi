<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Login Admin - SIGAP</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- v2.0 Yellow Theme -->
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #0a0f1a; overflow: hidden; }
        
        /* Glowing light at top */
        .glowing-light { position: absolute; top: 0; left: 50%; transform: translateX(-50%); width: 500px; height: 10px; background: #ffc107; border-radius: 20px; opacity: 0; transition: 0.5s ease; }
        body.light-on .glowing-light { opacity: 1; box-shadow: 0 0 50px #ffc107, 0 0 100px #ffdd00, 0 0 150px #ffc107; }
        
        .login-box { position: relative; width: 420px; background: #141414; border-radius: 20px; display: flex; justify-content: center; align-items: center; padding: 40px; border: 1px solid #2a2a2a; }
        .login-box form { width: 100%; }
        
        /* Admin badge */
        .admin-badge { display: inline-block; background: linear-gradient(135deg, #666, #888); padding: 8px 20px; border-radius: 30px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; color: #fff; margin-bottom: 15px; transition: 0.5s ease; }
        body.light-on .admin-badge { background: linear-gradient(135deg, #ffc107, #ff9800); color: #1a1a1a; box-shadow: 0 0 20px rgba(255, 193, 7, 0.5); }
        
        .logo-section { text-align: center; margin-bottom: 30px; }
        
        /* Logo icon */
        .logo-icon { font-size: 2.5rem; color: #666; margin-bottom: 10px; transition: 0.5s ease; }
        body.light-on .logo-icon { color: #ffc107; filter: drop-shadow(0 0 15px #ffc107); }
        
        /* Title */
        h2 { font-size: 2em; color: #fff; text-align: center; transition: 0.5s ease; margin-bottom: 5px; }
        body.light-on h2 { color: #ffc107; text-shadow: 0 0 15px #ffc107, 0 0 30px #ffdd00; }
        
        /* Subtitle */
        .subtitle { color: #666; font-size: 0.9rem; text-align: center; margin-bottom: 30px; transition: 0.5s ease; }
        body.light-on .subtitle { color: #ffc107; text-shadow: 0 0 10px rgba(255, 193, 7, 0.5); }
        
        /* Input box */
        .input-box { position: relative; width: 100%; margin: 25px 0; }
        .input-box .input-line { position: absolute; bottom: 0; left: 0; width: 100%; height: 2px; background: #333; transition: 0.5s ease; }
        body.light-on .input-box .input-line { background: #ffc107; box-shadow: 0 0 10px #ffc107; }
        
        .input-box label { position: absolute; top: 50%; left: 45px; transform: translateY(-50%); font-size: 1em; color: #666; pointer-events: none; transition: 0.5s ease; }
        .input-box input:focus ~ label, .input-box input:not(:placeholder-shown) ~ label { top: -8px; left: 0; font-size: 0.8em; }
        body.light-on .input-box label { color: #ffc107; text-shadow: 0 0 10px rgba(255, 193, 7, 0.5); }
        
        .input-box input { width: 100%; height: 50px; background: transparent; border: none; outline: none; font-size: 1em; color: #fff; padding: 0 40px 0 45px; transition: 0.5s ease; }
        body.light-on .input-box input { color: #ffc107; }
        
        .input-box .icon { position: absolute; left: 8px; top: 50%; transform: translateY(-50%); color: #666; font-size: 1.2em; transition: 0.5s ease; }
        body.light-on .input-box .icon { color: #ffc107; filter: drop-shadow(0 0 5px #ffc107); }
        
        /* Alerts */
        .alert { padding: 12px 15px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; }
        .alert-danger { background: rgba(255, 71, 87, 0.15); border: 1px solid #ff4757; color: #ff4757; }
        .alert-success { background: rgba(0, 212, 170, 0.15); border: 1px solid #00d4aa; color: #00d4aa; }
        
        /* Button */
        button { width: 100%; height: 45px; background: #333; border: none; outline: none; border-radius: 40px; cursor: pointer; font-size: 1em; color: #fff; font-weight: 600; transition: 0.5s ease; margin-top: 20px; }
        button:hover { transform: translateY(-2px); }
        body.light-on button { background: linear-gradient(135deg, #ffc107, #ffdd00); color: #1a1a1a; box-shadow: 0 0 20px rgba(255, 193, 7, 0.5), 0 0 40px rgba(255, 221, 0, 0.3); }
        
        /* Back link */
        .back-link { color: #666; font-size: 0.9em; text-align: center; margin-top: 25px; transition: 0.5s ease; }
        .back-link a { color: #888; text-decoration: none; font-weight: 500; transition: 0.3s ease; }
        .back-link a:hover { text-decoration: underline; }
        body.light-on .back-link { color: #ffc107; }
        body.light-on .back-link a { color: #ffc107; text-shadow: 0 0 10px #ffc107; }
        
        /* Light beam effect */
        .light { position: absolute; top: -200%; left: 0; width: 100%; height: 950px; background: linear-gradient(to bottom, rgba(255, 193, 7, 0.2) -50%, rgba(255, 221, 0, 0) 90%); clip-path: polygon(25% 0, 75% 0, 100% 100%, 0 100%); pointer-events: none; transition: 0.5s ease; }
        body.light-on .light { top: -90%; }
        
        /* Toggle switch */
        .toggle { position: absolute; top: 20px; right: -70px; width: 60px; height: 120px; background: #141414; border-radius: 10px; border: 1px solid #2a2a2a; cursor: pointer; }
        .toggle::before { content: ''; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 10px; height: 80%; background: #0a0a0a; border-radius: 5px; }
        .toggle-knob { position: absolute; top: 5px; left: 50%; transform: translateX(-50%); width: 45px; height: 45px; background: #333; border: 2px solid #1a1a1a; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.5); transition: 0.5s ease; pointer-events: none; }
        body.light-on .toggle-knob { top: 65px; background: #ffc107; box-shadow: 0 0 15px #ffc107, 0 0 30px #ffdd00; }
        
        .toggle .text { position: absolute; left: 50%; transform: translateX(-50%); color: #fff; font-size: 0.8em; text-transform: uppercase; pointer-events: none; transition: 0.5s ease; font-weight: 600; }
        .toggle .text.off { top: 17px; opacity: 1; }
        body.light-on .toggle .text.off { top: 76px; opacity: 0; }
        .toggle .text.on { top: 17px; opacity: 0; }
        body.light-on .toggle .text.on { top: 76px; opacity: 1; color: #ffc107; text-shadow: 0 0 15px #ffc107, 0 0 30px #ffdd00; }
        
        @media (max-width: 576px) { 
            .login-box { width: 90%; margin: 20px; padding: 30px 20px; } 
            .toggle { top: -80px; right: 50%; transform: translateX(50%) rotate(90deg); }
        }
    </style>
</head>
<body>
    <!-- YELLOW GLOW EFFECT - Color: #ffc107 -->
    <div class="glowing-light"></div>
    <div class="login-box">
        <div class="toggle" onclick="toggleLight()">
            <span class="text off">off</span>
            <span class="text on">on</span>
            <div class="toggle-knob"></div>
        </div>
        <div class="light"></div>
        
        <form action="/auth/admin/login" method="POST">
            <div class="logo-section">
                <span class="admin-badge"><i class="fas fa-shield-alt"></i> Admin Panel</span>
                <div class="logo-icon"><i class="fas fa-hands-helping"></i></div>
                <h2>SIGAP</h2>
                <p class="subtitle">Login khusus Administrator</p>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <div class="input-box">
                <span class="icon"><i class="fas fa-user-shield"></i></span>
                <input type="email" name="email" required placeholder=" " value="<?= old('email') ?>" />
                <label>Email Admin</label>
                <div class="input-line"></div>
            </div>
            <div class="input-box">
                <span class="icon"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" required placeholder=" " />
                <label>Password</label>
                <div class="input-line"></div>
            </div>
            <button type="submit"><i class="fas fa-sign-in-alt"></i> Masuk sebagai Admin</button>
            <div class="back-link"><a href="/"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a></div>
        </form>
    </div>
    <script>
        function toggleLight() {
            document.body.classList.toggle('light-on');
        }
    </script>
</body>
</html>

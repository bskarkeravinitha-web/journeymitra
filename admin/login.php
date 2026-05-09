<?php 
session_start();
require_once '../config.php';

// Redirect if already logged in
if(isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if(empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        $u = mysqli_real_escape_string($conn, $username);
        $admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' LIMIT 1"));
        if($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — JourneyMitra</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        min-height: 100vh;
        display: flex; align-items: center; justify-content: center;
        font-family: 'Segoe UI', system-ui, sans-serif;
        background: #0a0e1a;
        padding: 20px; overflow: hidden;
    }
    #adminCanvas { position: fixed; inset: 0; z-index: 0; }

    .ac {
        position: relative; z-index: 10;
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 40px 100px rgba(0,0,0,0.7), 0 0 80px rgba(255,107,53,0.08);
        width: 100%; max-width: 460px;
        padding: 48px 44px 40px;
    }
    .ah { text-align: center; margin-bottom: 32px; }
    .ah-icon {
        width: 68px; height: 68px; border-radius: 50%;
        background: linear-gradient(135deg,#FF6B35,#f7a240);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
        font-size: 28px; color: #fff;
        box-shadow: 0 8px 28px rgba(255,107,53,0.45);
    }
    .ah h1 { font-size: 26px; color: #1a1a2e; font-weight: 800; margin-bottom: 4px; }
    .ah p  { font-size: 13px; color: #6b7280; }
    .err-box {
        background: #fef2f2; border: 1px solid #fecaca;
        color: #dc2626; border-radius: 10px;
        padding: 11px 14px; font-size: 13px;
        margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
    }
    .fg { margin-bottom: 20px; }
    .fg label {
        display: flex; align-items: center; gap: 7px;
        font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 8px;
    }
    .fg label i { color: #FF6B35; font-size: 13px; }
    .fg-input {
        display: flex; align-items: center;
        border: 1.5px solid #e5e7eb; border-radius: 12px;
        background: #f9fafb; overflow: hidden;
        transition: border-color .2s, box-shadow .2s;
    }
    .fg-input:focus-within {
        border-color: #FF6B35;
        box-shadow: 0 0 0 3px rgba(255,107,53,.12);
        background: #fff;
    }
    .fg-input input {
        flex: 1; border: none; outline: none; background: transparent;
        padding: 13px 16px; font-size: 15px; color: #1f2937;
    }
    .fg-input input::placeholder { color: #9ca3af; }
    .eye-btn {
        padding: 0 14px; background: none; border: none;
        cursor: pointer; color: #9ca3af; font-size: 16px;
        display: flex; align-items: center; transition: color .2s;
    }
    .eye-btn:hover { color: #FF6B35; }
    .field-error { display: none; font-size: 12px; color: #dc2626; margin-top: 5px; }
    .btn-login {
        width: 100%; padding: 14px;
        background: linear-gradient(135deg,#FF6B35,#f7a240);
        color: #fff; border: none; border-radius: 12px;
        font-size: 16px; font-weight: 700; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        transition: transform .2s, box-shadow .2s; margin-top: 8px;
    }
    .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(255,107,53,.45); }
    .al { display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 22px; padding-top: 18px; border-top: 1px solid #f3f4f6; }
    .al a { color: #9ca3af; font-size: 13px; text-decoration: none; display: flex; align-items: center; gap: 4px; }
    .al a:hover { color: #FF6B35; }
    .al span { color: #e5e7eb; }
    </style>
</head>
<body>
<canvas id="adminCanvas"></canvas>

<div class="ac">
    <div class="ah">
        <div class="ah-icon"><i class="fas fa-shield-alt"></i></div>
        <h1>Admin Panel</h1>
        <p>JourneyMitra Control Center</p>
    </div>

    <?php if($error): ?>
    <div class="err-box"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" id="adminLoginForm" novalidate>
        <div class="fg">
            <label><i class="fas fa-user-shield"></i> Username</label>
            <div class="fg-input">
                <input type="text" name="username" id="adm_user" placeholder="Enter username" autofocus autocomplete="username">
            </div>
            <div class="field-error" id="adm_user_err"></div>
        </div>
        <div class="fg">
            <label><i class="fas fa-lock"></i> Password</label>
            <div class="fg-input">
                <input type="password" name="password" id="adm_pass" placeholder="Enter password" autocomplete="current-password">
                <button type="button" class="eye-btn" onclick="toggleEye('adm_pass',this)" tabindex="-1">
                    <i class="fas fa-eye-slash"></i>
                </button>
            </div>
            <div class="field-error" id="adm_pass_err"></div>
        </div>
        <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login to Dashboard</button>
    </form>

    <div class="al">
        <a href="forgot-password.php"><i class="fas fa-key"></i> Forgot Password?</a>
        <span>|</span>
        <a href="../index.php"><i class="fas fa-arrow-left"></i> Back to Website</a>
    </div>
</div>

<script>
// Live animated background with particles + waves
(function(){
    var c=document.getElementById('adminCanvas'),ctx=c.getContext('2d');
    var stars=[],particles=[],t=0;
    function resize(){c.width=innerWidth;c.height=innerHeight;}
    resize(); window.addEventListener('resize',resize);
    // Stars
    for(var i=0;i<220;i++) stars.push({x:Math.random()*innerWidth,y:Math.random()*innerHeight,r:Math.random()*1.8+0.2,a:Math.random(),speed:Math.random()*0.005+0.001,vx:(Math.random()-.5)*0.1,vy:(Math.random()-.5)*0.1});
    // Floating particles
    for(var i=0;i<25;i++) particles.push({x:Math.random()*innerWidth,y:Math.random()*innerHeight,r:Math.random()*3+1,vx:(Math.random()-.5)*0.4,vy:(Math.random()-.5)*0.4,alpha:Math.random()*0.4+0.1,color:Math.random()<0.5?'255,107,53':'247,162,64'});
    function draw(){
        t+=0.008;
        // Dark gradient bg
        ctx.fillStyle='#0a0e1a';ctx.fillRect(0,0,c.width,c.height);
        // Nebula gradient
        var ng=ctx.createRadialGradient(c.width*.5,c.height*.6,0,c.width*.5,c.height*.5,c.height*.9);
        ng.addColorStop(0,'rgba(20,8,45,0.98)');ng.addColorStop(.5,'rgba(10,5,25,0.6)');ng.addColorStop(1,'rgba(3,3,10,0)');
        ctx.fillStyle=ng;ctx.fillRect(0,0,c.width,c.height);
        // Orange glow bottom
        var og=ctx.createRadialGradient(c.width*.5,c.height,0,c.width*.5,c.height,c.height*.7);
        og.addColorStop(0,'rgba(255,107,53,0.18)');og.addColorStop(1,'rgba(255,107,53,0)');
        ctx.fillStyle=og;ctx.fillRect(0,0,c.width,c.height);
        // Side glows
        var lg=ctx.createRadialGradient(0,c.height*.4,0,0,c.height*.4,c.width*.4);
        lg.addColorStop(0,'rgba(80,40,180,0.10)');lg.addColorStop(1,'rgba(80,40,180,0)');
        ctx.fillStyle=lg;ctx.fillRect(0,0,c.width,c.height);
        // Stars
        stars.forEach(function(s){
            s.a+=s.speed; s.x+=s.vx; s.y+=s.vy;
            if(s.x<0)s.x=c.width; if(s.x>c.width)s.x=0;
            if(s.y<0)s.y=c.height; if(s.y>c.height)s.y=0;
            var alpha=0.2+Math.sin(s.a)*0.6;
            ctx.beginPath();ctx.arc(s.x,s.y,s.r,0,Math.PI*2);
            ctx.fillStyle='rgba(255,255,255,'+Math.max(0,alpha).toFixed(2)+')';ctx.fill();
        });
        // Floating particles
        particles.forEach(function(p){
            p.x+=p.vx; p.y+=p.vy;
            if(p.x<-10)p.x=c.width+10; if(p.x>c.width+10)p.x=-10;
            if(p.y<-10)p.y=c.height+10; if(p.y>c.height+10)p.y=-10;
            ctx.beginPath();ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
            ctx.fillStyle='rgba('+p.color+','+p.alpha+')';ctx.fill();
        });
        // Pulsing ring
        var pulse=0.5+Math.sin(t)*0.5;
        var pr=ctx.createRadialGradient(c.width*.5,c.height*.5,c.height*(0.1+pulse*0.05),c.width*.5,c.height*.5,c.height*(0.12+pulse*0.05));
        pr.addColorStop(0,'rgba(255,107,53,0)');
        pr.addColorStop(0.5,'rgba(255,107,53,'+(0.04*pulse).toFixed(3)+')');
        pr.addColorStop(1,'rgba(255,107,53,0)');
        ctx.fillStyle=pr;ctx.fillRect(0,0,c.width,c.height);
        requestAnimationFrame(draw);
    }
    draw();
})();
function toggleEye(id,btn){var i=document.getElementById(id),ic=btn.querySelector('i');if(i.type==='password'){i.type='text';ic.className='fas fa-eye';}else{i.type='password';ic.className='fas fa-eye-slash';}}
document.getElementById('adminLoginForm').addEventListener('submit',function(e){
    var ok=true;
    var u=document.getElementById('adm_user'),ue=document.getElementById('adm_user_err');
    var p=document.getElementById('adm_pass'),pe=document.getElementById('adm_pass_err');
    if(!u.value.trim()){ue.textContent='Username required.';ue.style.display='block';ok=false;}else{ue.style.display='none';}
    if(!p.value.trim()){pe.textContent='Password required.';pe.style.display='block';ok=false;}else{pe.style.display='none';}
    if(!ok)e.preventDefault();
});
</script>
</body>
</html>

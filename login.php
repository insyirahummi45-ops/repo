<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PPST Sports Participation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; border: none; border-radius: 15px; }
        .logo-img { height: 80px; width: auto; object-fit: contain; }
    </style>
</head>
<body>

<div class="card login-card shadow-lg p-4">
    <div class="text-center mb-3">
        <img src="ums_logo.png" alt="UMS Logo" class="logo-img">
    </div>

    <div class="text-center">
        <h4 class="fw-bold text-primary mb-1">PPST Sports Portal</h4>
        <p class="text-muted small mb-4">Universiti Malaysia Sabah</p>
    </div>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-danger py-2 small"><?= htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>
    
    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success py-2 small"><?= htmlspecialchars($_GET['success']); ?></div>
    <?php endif; ?>

    <form action="auth.php" method="POST">
        
        <div class="mb-3">
            <label class="form-label small fw-bold">Matrix Number / Username</label>
            <input type="text" name="username" id="usernameField" class="form-control" 
                   placeholder="e.g. FS25110001 or admin" required autocomplete="off">
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <div id="adminKeyArea" class="mb-3 p-3 bg-light rounded border border-danger" style="display:none;">
            <label class="form-label small fw-bold text-danger">Admin Security Key</label>
            <input type="password" name="secret_key" id="secretKeyField" class="form-control border-danger" 
                   placeholder="Enter Secret Code">
            <div class="form-text text-danger" style="font-size: 0.7rem;">Secondary verification required for Admin role.</div>
        </div>

        <button type="submit" class="btn btn-primary w-100 fw-bold py-2 mt-2 shadow-sm">Sign In</button>
    </form>

    <div class="text-center mt-4">
        <p class="small text-muted">First time here? <a href="register.php" class="text-decoration-none fw-bold">Register Account</a></p>
    </div>
</div>

<script>
    const usernameInput = document.getElementById('usernameField');
    const adminArea = document.getElementById('adminKeyArea');
    const secretInput = document.getElementById('secretKeyField');

    usernameInput.addEventListener('input', function() {
        // Automatically show secret key field if username is 'admin'
        if (this.value.toLowerCase() === 'admin') {
            adminArea.style.display = 'block';
            secretInput.setAttribute('required', 'true');
        } else {
            adminArea.style.display = 'none';
            secretInput.removeAttribute('required');
            secretInput.value = ''; 
        }
    });
</script>

</body>
</html>
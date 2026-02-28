<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
</head>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; }
        .center { display:flex; align-items:center; justify-content:center; height:100vh; }
        .card { background:white; padding:28px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.08); width:360px; }
        .card h1 { margin:0 0 18px; font-size:20px; }
        .field { margin-bottom:12px; }
        label { display:block; font-size:13px; margin-bottom:6px; color:#333; }
        input[type="text"], input[type="password"], input[type="email"] { width:100%; padding:10px; border:1px solid #ddd; border-radius:4px; }
        button { width:100%; padding:10px; background:#111827; color:white; border:none; border-radius:4px; cursor:pointer; }
        .meta { text-align:center; margin-top:12px; font-size:13px; }
    </style>
</head>
<body>
    <div class="center">
        <div class="card">
            <h1>Login</h1>

            <?php if($errors->any()): ?>
                <div style="color:red; margin-bottom:12px">
                    <ul style="margin:0; padding-left:18px">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="/login">
                <?php echo csrf_field(); ?>
                <div class="field">
                    <label>Username</label>
                    <input name="username" value="<?php echo e(old('username')); ?>" required />
                </div>
                <div class="field">
                    <label>Password</label>
                    <input name="password" type="password" required />
                </div>
                <button type="submit">Login</button>
            </form>

            <div class="meta">
                <p>No account? <a href="/register">Register</a></p>
            </div>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\KOMIK\comino\resources\views/auth/login.blade.php ENDPATH**/ ?>
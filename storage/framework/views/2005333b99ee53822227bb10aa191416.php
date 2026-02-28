<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo e(auth()->user()->name); ?></p>
    <p>You are logged in as admin.</p>

    <p><a href="/admin/comics/create">Tambah Komik Baru</a> | <a href="/logout" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a></p>

    <form id="logout-form" method="POST" action="/logout" style="display:none"><?php echo csrf_field(); ?></form>

    <h2>Daftar Komik</h2>

    <?php if(isset($comics) && $comics->isEmpty()): ?>
        <p>Tidak ada komik.</p>
    <?php else: ?>
        <table border="1" cellpadding="6" style="border-collapse:collapse; width:100%">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $comics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($comic->title); ?></td>
                        <td><?php echo e($comic->author); ?></td>
                        <td><?php echo e($comic->created_at->format('Y-m-d')); ?></td>
                        <td>
                            <a href="/comics/<?php echo e($comic->slug); ?>">View</a>
                            |
                            <a href="/admin/comics/<?php echo e($comic->id); ?>/edit">Edit</a>
                            |
                            <form action="/admin/comics/<?php echo e($comic->id); ?>" method="POST" style="display:inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" onclick="return confirm('Hapus komik?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\KOMIK\comino\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
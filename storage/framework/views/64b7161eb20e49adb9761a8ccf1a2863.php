<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Komik</title>
</head>
<body>
    <h1>Daftar Komik</h1>
    <p><a href="/">Beranda</a> | <a href="/login">Login</a></p>
    <?php if($comics->isEmpty()): ?>
        <p>Tidak ada komik.</p>
    <?php else: ?>
        <ul>
            <?php $__currentLoopData = $comics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li style="margin-bottom:12px;">
                    <?php if(!empty($comic->cover)): ?>
                        <?php
                            $coverUrl = (strpos($comic->cover, 'uploads/') === 0) ? asset($comic->cover) : asset('storage/'.$comic->cover);
                        ?>
                        <img src="<?php echo e($coverUrl); ?>" alt="cover" style="max-width:120px;max-height:120px;vertical-align:middle;margin-right:8px;" />
                    <?php endif; ?>
                    <a href="/comics/<?php echo e($comic->slug); ?>"><?php echo e($comic->title); ?></a>
                    <small>oleh <?php echo e($comic->author ?? 'Unknown'); ?></small>
                    <div><strong>Stock:</strong> <?php echo e($comic->stock ?? 0); ?></div>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\KOMIK\comino\resources\views/comics/index.blade.php ENDPATH**/ ?>
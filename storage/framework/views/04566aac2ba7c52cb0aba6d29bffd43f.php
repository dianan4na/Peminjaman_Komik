<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo e($comic->title); ?></title>
</head>
<body>
    <h1><?php echo e($comic->title); ?></h1>
    <?php if(!empty($comic->cover)): ?>
        <?php
            $coverUrl = (strpos($comic->cover, 'uploads/') === 0) ? asset($comic->cover) : asset('storage/'.$comic->cover);
        ?>
        <div>
            <img src="<?php echo e($coverUrl); ?>" alt="cover" style="max-width:320px;max-height:480px;" />
        </div>
    <?php endif; ?>
    <p><strong>Author:</strong> <?php echo e($comic->author ?? 'Unknown'); ?></p>
    <p><strong>Stock:</strong> <?php echo e($comic->stock ?? 0); ?></p>
    <p><?php echo e($comic->description); ?></p>
    <p><a href="/comics">Kembali ke daftar</a></p>
    <?php if(auth()->guard()->check()): ?>
        <p><a href="/comics/<?php echo e($comic->id); ?>/borrow">Pinjam</a></p>
    <?php else: ?>
        <p><a href="/login">Login untuk meminjam</a></p>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\KOMIK\comino\resources\views/comics/show.blade.php ENDPATH**/ ?>
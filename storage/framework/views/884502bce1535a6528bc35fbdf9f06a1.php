<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pinjam: <?php echo e($comic->title); ?></title>
</head>
<body>
    <h1>Pinjam: <?php echo e($comic->title); ?></h1>
    <p><a href="/comics/<?php echo e($comic->slug); ?>">Kembali</a></p>

    <?php if($errors->any()): ?>
        <div style="color:red">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="/comics/<?php echo e($comic->id); ?>/borrow">
        <?php echo csrf_field(); ?>
        <div>
            <label>Quantity (tersedia: <?php echo e($comic->stock ?? 0); ?>)</label>
            <input type="number" name="quantity" value="<?php echo e(old('quantity', 1)); ?>" min="1" max="<?php echo e($comic->stock ?? 0); ?>" required />
        </div>
        <button type="submit">Pinjam</button>
    </form>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\KOMIK\comino\resources\views/comics/borrow.blade.php ENDPATH**/ ?>
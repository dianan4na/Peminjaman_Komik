<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tambah Komik</title>
</head>
<body>
    <h1>Tambah Komik</h1>
    <p><a href="/admin/comics">Kembali</a></p>

    <?php if($errors->any()): ?>
        <div style="color:red">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="/admin/comics" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div>
            <label>Title</label>
            <input name="title" value="<?php echo e(old('title')); ?>" required />
        </div>
        <div>
            <label>Author</label>
            <input name="author" value="<?php echo e(old('author')); ?>" />
        </div>
        <div>
            <label>Description</label>
            <textarea name="description"><?php echo e(old('description')); ?></textarea>
        </div>
        <div>
            <label>Cover (gambar)</label>
            <input type="file" name="cover" accept="image/*" />
        </div>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\KOMIK\comino\resources\views/comics/admin/create.blade.php ENDPATH**/ ?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Komik</title>
</head>
<body>
    <h1>Edit Komik</h1>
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

    <form method="POST" action="/admin/comics/<?php echo e($comic->id); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div>
            <label>Title</label>
            <input name="title" value="<?php echo e(old('title', $comic->title)); ?>" required />
        </div>
        <div>
            <label>Author</label>
            <input name="author" value="<?php echo e(old('author', $comic->author)); ?>" />
        </div>
        <div>
            <label>Stock</label>
            <input type="number" name="stock" value="<?php echo e(old('stock', $comic->stock ?? 0)); ?>" min="0" />
        </div>
        <div>
            <label>Description</label>
            <textarea name="description"><?php echo e(old('description', $comic->description)); ?></textarea>
        </div>
        <div>
            <label>Current Cover</label>
            <?php if(!empty($comic->cover)): ?>
                <div>
                    <?php
                        $coverUrl = (strpos($comic->cover, 'uploads/') === 0) ? asset($comic->cover) : asset('storage/'.$comic->cover);
                    ?>
                    <img src="<?php echo e($coverUrl); ?>" alt="cover" style="max-width:200px;max-height:200px;" />
                </div>
            <?php else: ?>
                <div>Tidak ada gambar</div>
            <?php endif; ?>
        </div>
        <div>
            <label>Ganti Cover (gambar)</label>
            <input type="file" name="cover" accept="image/*" />
        </div>
        <button type="submit">Update</button>
    </form>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\KOMIK\comino\resources\views/comics/admin/edit.blade.php ENDPATH**/ ?>
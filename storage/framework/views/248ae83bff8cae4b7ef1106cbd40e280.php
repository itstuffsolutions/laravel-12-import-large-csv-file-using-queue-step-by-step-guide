<!DOCTYPE html>
<html>
<head>
    <title>How to Import Large Excel and CSV Files in Laravel 12 Complete Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <h5 class="card-header">How to Import Large Excel and CSV Files in Laravel 12 Complete Guide - ItStuffSolutiotions</h5>
            <div class="card-body">
                 <!-- Success/Error Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Import Form 
             16901.5766 ms = 16.9015766 s without cursor

5465.3168 ms = 5.4653168 s  cursor
             
            -->
            <form action="<?php echo e(route('users.import')); ?>" method="POST" enctype="multipart/form-data" class="mb-4 border p-4 rounded bg-light">
                <?php echo csrf_field(); ?>
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Select File (XLSX, CSV)</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Import Users</button>
                    </div>
                   
                </div>
            </form>
                <form action="<?php echo e(route('users.export.csv')); ?>" method="GET" enctype="multipart/form-data" class="mb-4 border p-4 rounded bg-light"> 
                     <div class="row align-items-end">
                          <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Export Users</button>
                    </div>
                   
                </div>
            </form>
                <table class="table table-bordered data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                        </tr>
                    </thead>
                     <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($user->id); ?></td>
                        <td><?php echo e($user->name); ?></td>
                        <td><?php echo e($user->email); ?></td>
                        <td><?php echo e($user->created_at->format('d M Y')); ?></td>
                        <td><?php echo e($user->updated_at->format('d M Y')); ?></td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center">No Users Found!!</td>
                    </tr>
                    <?php endif; ?>
                </table>
                 <!-- Pagination -->
            <div class="d-flex justify-content-center">
                <?php echo e($users->links()); ?>

            </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
   
</body>

</html>
<?php /**PATH C:\newxampp\htdocs\laravel-yajra-datable\resources\views/import.blade.php ENDPATH**/ ?>
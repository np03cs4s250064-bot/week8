

<?php $__env->startSection('title','Employee Database'); ?>

<?php $__env->startSection('content'); ?>
<a href="index.php?action=create" class="add-employee">+ Add Employee</a>
<ul>
    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <li>
        <div>
            <strong><?php echo e($e['name']); ?></strong> - <?php echo e($e['title']); ?>

        </div>
        <div style="margin-top: 8px;">
            <strong style="font-size: 14px; color: #666;">Skills:</strong>
            <ul>
                <?php $__currentLoopData = explode(',', $e['skills']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e(trim($skill)); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <div class="actions">
            <a href="index.php?action=edit&id=<?php echo e($e['id']); ?>">✏️ Edit</a>
            <a href="index.php?action=delete&id=<?php echo e($e['id']); ?>" style="color: #c0392b;" onclick="return confirm('Are you sure you want to delete this employee?')">🗑️ Delete</a>
        </div>
    </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/week8/app/views/employee/index.blade.php ENDPATH**/ ?>
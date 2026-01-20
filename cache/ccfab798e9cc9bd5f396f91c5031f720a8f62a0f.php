

<?php $__env->startSection('title','Create Employee'); ?>

<?php $__env->startSection('content'); ?>
<h3 style="color: #5a6c7d; margin-bottom: 20px;">Add New Employee</h3>
<form action="index.php?action=store" method="post">
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; color: #555; font-weight: 500;">Name</label>
        <input type="text" name="name" placeholder="Enter employee name" required />
    </div>
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 5px; color: #555; font-weight: 500;">Job Title</label>
        <input type="text" name="title" placeholder="Enter job title" required />
    </div>
    <div style="margin-bottom: 20px;">
        <label style="display: block; margin-bottom: 5px; color: #555; font-weight: 500;">Skills</label>
        <input type="text" name="skills" placeholder="Enter skills (comma separated)" required />
    </div>
    <button type="submit">💾 Save Employee</button>
    <a href="index.php" style="margin-left: 10px;">Cancel</a>
</form>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/week8/app/views/employee/create.blade.php ENDPATH**/ ?>
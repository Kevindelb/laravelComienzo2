<!DOCTYPE html>
<html lang="es">
<head>
    <title><?php echo $__env->yieldContent('titulo'); ?></title>
    </head>
<body>
    <?php echo $__env->make('partials.nav', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <div class="container">
        <?php echo $__env->yieldContent('contenido'); ?>
    </div>
    
</body>
</html><?php /**PATH /var/www/html/blog/resources/views/plantilla.blade.php ENDPATH**/ ?>
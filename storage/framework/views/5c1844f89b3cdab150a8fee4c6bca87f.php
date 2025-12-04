<nav style="background-color: #333; padding: 1rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto;">
        <ul style="list-style: none; margin: 0; padding: 0; display: flex; gap: 20px;">
            <li><a href="<?php echo e(route('inicio')); ?>" style="color: white; text-decoration: none;">Inicio</a></li>
            <li><a href="<?php echo e(route('posts.index')); ?>" style="color: white; text-decoration: none;">Listado de posts</a></li>
            
            <?php if(auth()->guard()->check()): ?>
                <li><a href="<?php echo e(route('posts.create')); ?>" style="color: white; text-decoration: none;">Crear post</a></li>
            <?php endif; ?>
        </ul>

        <div style="display: flex ; align-items: center; gap: 15px;">
            <?php if(auth()->guard()->check()): ?>
                <span style="color: white; margin-right: 15px;">
                    <?php echo e(auth()->user()->login); ?>

                </span>
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="display: inline;">
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="background-color: #dc3545; color: white; border: none; padding: 5px 15px; cursor: pointer; border-radius: 3px;">
                        Cerrar sesión
                    </button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" style="color: white; text-decoration: none; background-color: #007bff; padding: 5px 15px; border-radius: 3px;">
                    Iniciar sesión
                </a>
            <?php endif; ?>
          
        <p style='color: white;'>Fecha actual: <?php echo e(fechaActual()); ?></p>
    
        </div>
    </div>
</nav><?php /**PATH /var/www/html/blog/resources/views/partials/nav.blade.php ENDPATH**/ ?>
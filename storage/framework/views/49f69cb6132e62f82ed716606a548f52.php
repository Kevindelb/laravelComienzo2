<?php $__env->startSection('titulo', 'inicio'); ?>

<?php $__env->startSection('contenido'); ?>
    <h1>Listado de posts</h1>


<?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px;">
        <h3>
            <?php echo e($post->titulo); ?> 
            <?php if($post->usuario): ?>
                <span style="color: #666; font-size: 0.9em;">(<?php echo e($post->usuario->login); ?>)</span>
            <?php endif; ?>
        </h3>

        <p><?php echo e(Str::limit($post->contenido, 500)); ?></p>
        
        <a href="<?php echo e(route('posts.show', $post->id)); ?>" style="color: blue; text-decoration: none;">Ver</a>
        
        <?php if(auth()->guard()->check()): ?>
        <?php if(auth()->id() === $post->usuario_id): ?>
        <!-- Botón de editar -->
        <a href="<?php echo e(route('posts.edit', $post->id)); ?>" 
           style="margin-left: 10px; color: #007bff; text-decoration: none;">
            Editar
        </a>
        
      
        <form action="<?php echo e(route('posts.destroy', $post->id)); ?>" method="POST" style="display: inline; margin-left: 10px;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" onclick="return confirm('¿Estás seguro que quieres eliminar este post?')" 
                    style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">
                Eliminar
            </button>
        </form>

      

    <?php endif; ?>
    
    <?php endif; ?>
    
    </div>
    
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('plantilla', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/blog/resources/views/posts/listado.blade.php ENDPATH**/ ?>
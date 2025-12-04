<div style="margin-top: 20px;">
    <a href="<?php echo e(route('posts.index')); ?>" style="color: blue; text-decoration: none;">← Volver al listado</a>
    
    <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->id() === $post->usuario_id): ?>
        <a href="<?php echo e(route('posts.edit', $post->id)); ?>" 
           style="margin-left: 15px; color: #007bff; text-decoration: none;">
            Editar
        </a>
        
        <form action="<?php echo e(route('posts.destroy', $post->id)); ?>" method="POST" style="display: inline; margin-left: 15px;">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" onclick="return confirm('¿Estás seguro que quieres eliminar este post?')" 
                    style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px;">
                 Eliminar
            </button>
        </form>
    <?php endif; ?>
<?php endif; ?>
</div><?php /**PATH /var/www/html/blog/resources/views/posts/ficha.blade.php ENDPATH**/ ?>
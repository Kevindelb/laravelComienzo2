<?php $__env->startSection('titulo', 'Editar post'); ?>

<?php $__env->startSection('contenido'); ?>
    <h1>Editar post</h1>
    
    <form action="<?php echo e(route('posts.update', $post->id)); ?>" method="POST" style="max-width: 600px;">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        
        <div style="margin-bottom: 15px;">
            <label for="titulo" style="display: block; margin-bottom: 5px; font-weight: bold;">
                Título:
            </label>
            <input 
                type="text" 
                name="titulo" 
                id="titulo" 
                value="<?php echo e(old('titulo', $post->titulo)); ?>"
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
            
            <?php $__errorArgs = ['titulo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span style="color: red; font-size: 0.9em;"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label for="contenido" style="display: block; margin-bottom: 5px; font-weight: bold;">
                Contenido:
            </label>
            <textarea 
                name="contenido" 
                id="contenido" 
                rows="8"
                style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"><?php echo e(old('contenido', $post->contenido)); ?></textarea>
            
            <?php $__errorArgs = ['contenido'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span style="color: red; font-size: 0.9em;"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        
        <div style="margin-top: 20px;">
            <button 
                type="submit" 
                style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                Actualizar post
            </button>
            <a href="<?php echo e(route('posts.show', $post->id)); ?>" style="margin-left: 10px; color: #666;">Cancelar</a>
        </div>
    </form>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('plantilla', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/blog/resources/views/posts/editar.blade.php ENDPATH**/ ?>
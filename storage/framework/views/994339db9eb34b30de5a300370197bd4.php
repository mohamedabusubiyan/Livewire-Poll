<div>
 <form wire:submit.prevent="createPoll">
    <label>Poll Title</label>

    <input type="text" wire:model="title" />

    <!--[if BLOCK]><![endif]--><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
      <div class="text-red-500"><?php echo e($message); ?></div>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->

    Current title: <?php echo e($title); ?>

     <div class="mb-4 mt-4">
      <button class="btn" wire:click.prevent="addOption">Add Option</button>
    </div>

    <div>
      <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="mb-4">
          <label>Option <?php echo e($index + 1); ?></label>
          <div class="flex gap-2">
            <input type="text" wire:model="options.<?php echo e($index); ?>" />
            <button class="btn"
              wire:click.prevent="removeOption(<?php echo e($index); ?>)">Remove</button>
          </div>
            <!--[if BLOCK]><![endif]--><?php $__errorArgs = ["options.{$index}"];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-red-500"><?php echo e($message); ?></div>
          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </div>
      <button type="submit" class="btn">Create Poll</button>
  </form>
</div><?php /**PATH C:\Users\user\livewire-poll\resources\views/livewire/create-poll.blade.php ENDPATH**/ ?>
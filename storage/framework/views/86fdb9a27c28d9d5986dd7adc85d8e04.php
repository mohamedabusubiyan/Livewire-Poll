<div>
  <!--[if BLOCK]><![endif]--><?php $__empty_1 = true; $__currentLoopData = $polls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $poll): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="mb-4">
      <h3 class="mb-4 text-xl">
        <?php echo e($poll->title); ?> 
      </h3>
      <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $poll->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="mb-2">
          <button class="btn" 
          wire:click="vote(<?php echo e($option->id); ?>)">Vote</button>
          <?php echo e($option->name); ?> (<?php echo e($option->votes->count()); ?>)
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
    </div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="text-gray-500">
      No polls available
    </div>
  <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div><?php /**PATH C:\Users\user\livewire-poll\resources\views/livewire/polls.blade.php ENDPATH**/ ?>
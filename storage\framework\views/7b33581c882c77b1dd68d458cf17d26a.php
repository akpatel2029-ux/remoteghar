<?php $__env->startSection('title', 'Blog & Research — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-32 pb-14 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ NOTES FROM THE HUMAN LAYER ]</p>
        <h1 class="rg-display-l text-[#f5f3ef]">Blog &amp; <span class="text-[#fe5015]">Research.</span></h1>
        <p class="mt-4 text-sm sm:text-base text-[#f5f3ef]/75 max-w-2xl">
            Field notes on Indian language RLHF, speech data engineering, 4-layer QA, and remote AI trainer operations.
        </p>
    </div>
</section>

<section class="py-14 px-4 sm:px-6 max-w-[1280px] mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('blog.show', $post->slug)); ?>" class="rounded-2xl border border-white/10 bg-[#13132b]/85 hover:border-[#fe5015]/50 p-6 flex flex-col justify-between transition-colors">
            <div>
                <div class="flex items-center justify-between font-mono text-[10px] text-[#fe5015] mb-3">
                    <span>0<?php echo e($idx + 1); ?> · <?php echo e($post->category); ?></span>
                    <span class="text-[#f5f3ef]/50"><?php echo e($post->language_tag); ?></span>
                </div>
                <h2 class="font-mono font-bold text-lg text-white leading-snug"><?php echo e($post->title); ?></h2>
                <p class="mt-3 text-xs sm:text-sm text-[#f5f3ef]/65 leading-relaxed"><?php echo e($post->excerpt); ?></p>
            </div>
            <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between font-mono text-[11px] text-[#f5f3ef]/55">
                <span><?php echo e($post->read_time); ?></span>
                <span class="text-[#fe5015]">Read →</span>
            </div>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/pages/blog.blade.php ENDPATH**/ ?>
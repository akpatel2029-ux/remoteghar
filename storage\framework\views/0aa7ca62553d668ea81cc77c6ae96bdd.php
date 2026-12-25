<?php $__env->startSection('title', 'Case Studies — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ CASE STUDIES ]</p>
        <h1 class="rg-display-l text-[#f5f3ef]">
            Work we're <span class="text-[#fe5015]">proud of.</span>
        </h1>
        <p class="mt-5 text-sm sm:text-base text-[#f5f3ef]/75 max-w-2xl leading-relaxed">
            Real outcomes across RLHF, multilingual speech collection, and computer vision annotation — backed by 4-layer human QA.
        </p>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 space-y-8 max-w-[1280px] mx-auto">
    <?php
        $cases = [
            [
                'code' => 'CASE 01 · RLHF & ALIGNMENT',
                'title' => 'Hindi & Code-Mixed Hinglish Preference Ranking for a Foundation LLM',
                'stats' => [['500+', 'Prompts Ranked'], ['96.2%', 'QA Accuracy'], ['0.82 κ', 'IAA Kappa'], ['5 Days', 'Pilot Turnaround']],
                'problem' => 'The client\'s multilingual model produced stiff, literal translations of English idioms when prompted in Hinglish.',
                'approach' => 'Remote Ghar AI LLP deployed certified native Hindi/Hinglish trainers using a 7-point cultural naturalness rubric and 4-layer QA sign-off.',
            ],
            [
                'code' => 'CASE 02 · AUDIO & SPEECH',
                'title' => 'Multi-Accent Regional Speech Collection & Verbatim Transcription',
                'stats' => [['8', 'Indian Dialects'], ['95.8%', 'SNR Pass Rate'], ['0.84 κ', 'Transcript Kappa'], ['<4%', 'Rework Rate']],
                'problem' => 'ASR word error rates spiked above 28% on Tier-2 and Tier-3 Indian accents in noisy indoor/outdoor environments.',
                'approach' => 'Collected balanced demographic speech samples with automated SNR gating, AI phoneme alignment, and dual native peer review.',
            ],
            [
                'code' => 'CASE 03 · COMPUTER VISION',
                'title' => 'Dense Traffic & Retail Signage Bounding Box Annotation',
                'stats' => [['25,000+', 'Frames Labeled'], ['97.1%', 'Box IoU Pass'], ['4-Layer', 'QA Pipeline'], ['98%', 'On-Time Delivery']],
                'problem' => 'Off-the-shelf vision models failed on occluded vehicles, handcarts, and regional script signboards.',
                'approach' => 'Trained a dedicated CV annotation squad on custom edge-case taxonomies with pixel-level expert verification.',
            ],
        ];
    ?>

    <?php $__currentLoopData = $cases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6 sm:p-8">
            <div class="font-mono text-xs text-[#fe5015] mb-2"><?php echo e($c['code']); ?></div>
            <h2 class="font-mono font-bold text-xl sm:text-2xl text-white"><?php echo e($c['title']); ?></h2>

            <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-3">
                <?php $__currentLoopData = $c['stats']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-xl border border-white/10 bg-[#0f0f24]/80 p-3.5">
                        <div class="font-mono text-lg sm:text-xl font-bold text-white"><?php echo e($st[0]); ?></div>
                        <div class="font-mono text-[10px] uppercase tracking-wider text-[#f5f3ef]/55 mt-0.5"><?php echo e($st[1]); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6 text-xs sm:text-sm text-[#f5f3ef]/75 leading-relaxed">
                <div>
                    <span class="font-mono text-[11px] uppercase text-white block mb-1">Problem</span>
                    <?php echo e($c['problem']); ?>

                </div>
                <div>
                    <span class="font-mono text-[11px] uppercase text-[#fe5015] block mb-1">Remote Ghar Approach</span>
                    <?php echo e($c['approach']); ?>

                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/pages/case-studies.blade.php ENDPATH**/ ?>
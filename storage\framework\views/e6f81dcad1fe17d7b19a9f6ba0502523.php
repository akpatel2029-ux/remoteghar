<?php $__env->startSection('title', 'Our Services — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ Services ]</p>
        <h1 class="rg-display-l text-[#f5f3ef]">
            Six services. <span class="text-[#fe5015]">One quality bar.</span>
        </h1>
        <p class="mt-5 text-sm sm:text-base text-[#f5f3ef]/75 max-w-2xl leading-relaxed">
            End-to-end human data infrastructure for foundation models, voice AI, computer vision, and enterprise GenAI teams.
        </p>

        <div class="mt-7 flex flex-wrap gap-2 font-mono text-[11px]">
            <a href="<?php echo e(route('services.detail', 'ai-data-collection')); ?>" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015] text-white">01 AI Data Collection</a>
            <a href="<?php echo e(route('services.detail', 'data-annotation')); ?>" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015] text-white">02 Data Annotation</a>
            <a href="<?php echo e(route('services.detail', 'ai-model-training')); ?>" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015] text-white">03 AI Model Training &amp; RLHF</a>
            <a href="<?php echo e(route('services.detail', 'ai-evaluation')); ?>" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015] text-white">04 AI Evaluation</a>
            <a href="#s05" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015] text-white">05 Multilingual Processing</a>
            <a href="#s06" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015] text-white">06 AI R&amp;D</a>
        </div>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 space-y-6 max-w-[1280px] mx-auto">
    <?php
        $blocks = [
            ['id' => 's01', 'code' => '01 / DATA COLLECTION', 'title' => 'AI Data Collection (Image, Video, Audio & Speech)', 'desc' => 'Authentic multi-modal datasets collected across Indian dialects, accents, lighting conditions, and real-world scenarios with verified consent.', 'route' => route('services.detail', 'ai-data-collection')],
            ['id' => 's02', 'code' => '02 / ANNOTATION', 'title' => 'Data Annotation & Human Verification', 'desc' => 'Bounding boxes, semantic segmentation, NER, sentiment, speaker diarization, and timestamped transcription with 0.80+ kappa.', 'route' => route('services.detail', 'data-annotation')],
            ['id' => 's03', 'code' => '03 / MODEL TRAINING', 'title' => 'AI Model Training & RLHF Services', 'desc' => 'Pairwise preference ranking, SFT prompt-response authoring, and reasoning rubrics by certified native trainers.', 'route' => route('services.detail', 'ai-model-training')],
            ['id' => 's04', 'code' => '04 / EVALUATION', 'title' => 'AI Model Evaluation & Red-Teaming', 'desc' => 'Adversarial safety probing, hallucination scoring, RAG groundedness audits, and side-by-side translation evaluation.', 'route' => route('services.detail', 'ai-evaluation')],
            ['id' => 's05', 'code' => '05 / MULTILINGUAL', 'title' => 'Multilingual Data Processing (22+ Languages)', 'desc' => 'Code-mixed Hinglish, Tanglish, Bengali, Marathi, Telugu, Gujarati, Tamil, Kannada, Malayalam, Punjabi, and more.', 'route' => route('contact')],
            ['id' => 's06', 'code' => '06 / RESEARCH', 'title' => 'AI Research & Development', 'desc' => 'Custom benchmark design, taxonomy engineering, and human-in-the-loop QA pipelines tailored to your model roadmap.', 'route' => route('contact')],
        ];
    ?>

    <?php $__currentLoopData = $blocks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div id="<?php echo e($b['id']); ?>" class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <div class="font-mono text-xs text-[#fe5015] mb-2"><?php echo e($b['code']); ?></div>
                <h2 class="font-mono font-bold text-xl sm:text-2xl text-white"><?php echo e($b['title']); ?></h2>
                <p class="mt-2.5 text-sm text-[#f5f3ef]/70 leading-relaxed"><?php echo e($b['desc']); ?></p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="<?php echo e($b['route']); ?>" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/25 text-white hover:border-[#fe5015]">Explore details →</a>
                <a href="<?php echo e(route('contact')); ?>" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">Book a Call</a>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/pages/services.blade.php ENDPATH**/ ?>
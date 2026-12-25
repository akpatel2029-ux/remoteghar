<?php $__env->startSection('title', 'Trainer Certification — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ CERTIFICATION TRACK ]</p>
        <h1 class="rg-display-l text-[#f5f3ef]">
            Verify your <span class="text-[#fe5015]">AI skills.</span>
        </h1>
        <p class="mt-5 text-sm sm:text-base text-[#f5f3ef]/75 max-w-2xl leading-relaxed">
            Our 4-level certification program ensures every trainer meets Remote Ghar AI LLP's 95%+ accuracy and 0.80+ kappa standards before handling production RLHF and annotation batches.
        </p>
    </div>
</section>

<section class="py-14 px-4 sm:px-6 max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-5 space-y-4">
        <?php $__currentLoopData = [
            ['1', 'Level 1 · Foundation', 'Language fluency, instruction following, and PII safety basics.'],
            ['2', 'Level 2 · RLHF & Annotation', 'Preference ranking, bounding boxes, and verbatim transcription.'],
            ['3', 'Level 3 · Peer Reviewer', 'Kappa calibration and multi-annotator disagreement resolution.'],
            ['4', 'Level 4 · Domain Expert', 'Safety red-teaming, reasoning verification, and final QA sign-off.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lvl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-5">
                <div class="font-mono text-xs text-[#fe5015]">LEVEL 0<?php echo e($lvl[0]); ?></div>
                <h2 class="mt-1 font-mono font-bold text-base text-white"><?php echo e($lvl[1]); ?></h2>
                <p class="mt-1.5 text-xs text-[#f5f3ef]/65 leading-relaxed"><?php echo e($lvl[2]); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="lg:col-span-7 rounded-2xl border border-white/15 bg-[#13132b] p-6 sm:p-8">
        <h2 class="font-mono font-bold text-xl text-white mb-2">Take Certification Assessment</h2>
        <p class="text-xs text-[#f5f3ef]/65 mb-6">Score 80% or above to earn a verified Remote Ghar AI LLP certificate code.</p>

        <?php if(auth()->guard()->check()): ?>
            <form method="POST" action="<?php echo e(route('trainer.certification.submit')); ?>" class="space-y-5 text-xs sm:text-sm">
                <?php echo csrf_field(); ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Language Track</label>
                        <select name="language" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3.5 py-2.5 text-white">
                            <option value="Hindi / Hinglish">Hindi / Hinglish</option>
                            <option value="Tamil">Tamil</option>
                            <option value="Bengali">Bengali</option>
                            <option value="Marathi">Marathi</option>
                            <option value="Telugu">Telugu</option>
                            <option value="English (India)">English (India)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Level</label>
                        <select name="level" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3.5 py-2.5 text-white">
                            <option value="1">Level 1 — Foundation</option>
                            <option value="2">Level 2 — RLHF &amp; Annotation</option>
                            <option value="3">Level 3 — Peer Reviewer</option>
                            <option value="4">Level 4 — Domain Expert</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-2">Q1. Which Hindi response is preferred in RLHF?</label>
                    <select name="q1" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3.5 py-2.5 text-white">
                        <option value="literal">Word-for-word literal translation from English</option>
                        <option value="natural_idiom">Natural idiomatic Hindi matching cultural context and tone</option>
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-2">Q2. What guarantees dataset quality at Remote Ghar AI LLP?</label>
                    <select name="q2" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3.5 py-2.5 text-white">
                        <option value="single_pass">Single-pass unverified labeling</option>
                        <option value="four_layer_qa">4-Layer QA (Auto QA, AI Cross-Check, Peer Review, Expert Sign-Off)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-2">Q3. Briefly explain why PII redaction matters in voice &amp; text datasets (min 25 chars):</label>
                    <textarea name="q3" rows="3" required minlength="25" placeholder="Explain how removing personal phone numbers, Aadhaar, and names protects user privacy..."
                              class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3.5 py-2.5 text-white"></textarea>
                </div>

                <button type="submit" class="rg-pill-btn px-6 py-3 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">
                    Submit Certification Exam →
                </button>
            </form>
        <?php else: ?>
            <div class="rounded-xl border border-white/10 bg-[#0f0f24]/80 p-6 text-center">
                <p class="text-sm text-[#f5f3ef]/80 mb-4">Please log in or register as an AI Trainer to take the certification exam and receive your certificate code.</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <a href="<?php echo e(route('login')); ?>" class="rg-pill-btn px-5 py-2.5 text-xs bg-[#fe5015] text-white">Trainer Login →</a>
                    <a href="<?php echo e(route('register')); ?>" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/25 text-white">Register</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/pages/certification.blade.php ENDPATH**/ ?>
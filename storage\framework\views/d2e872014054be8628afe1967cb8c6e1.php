<?php $__env->startSection('title', 'Become an AI Trainer — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-32 pb-16 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7">
            <p class="rg-eyebrow mb-3">[ FOR AI TRAINERS · EARN REMOTELY ]</p>
            <h1 class="rg-display-l text-[#f5f3ef]">
                AI को सिखाओ, अपनी भाषा में कमाओ.<br>
                <span class="text-[#fe5015]">Teach AI, earn well.</span>
            </h1>
            <p class="mt-5 text-sm sm:text-base text-[#f5f3ef]/75 max-w-xl leading-relaxed">
                Join Remote Ghar AI LLP's verified network of Indian linguists, students, and domain reviewers. Complete RLHF, voice collection, and data annotation tasks from home with transparent UPI, IMPS, and NEFT payouts.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="<?php echo e(route('register')); ?>" class="rg-pill-btn px-6 py-3.5 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">
                    Register as AI Trainer →
                </a>
                <a href="<?php echo e(route('login')); ?>" class="rg-pill-btn px-6 py-3.5 text-xs border border-white/25 text-white hover:bg-white/5">
                    Trainer Login
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 rounded-2xl border border-white/15 bg-[#13132b] p-6">
            <div class="font-mono text-xs text-[#fe5015] mb-4">TRAINER TIER PROGRESSION</div>
            <div class="space-y-3 font-mono text-xs">
                <?php $__currentLoopData = [
                    ['tier' => 'BRONZE', 'req' => 'Level 1 Certified', 'desc' => 'Audio & text collection, basic tagging'],
                    ['tier' => 'SILVER', 'req' => 'Level 2 · 90%+ QA', 'desc' => 'RLHF preference ranking & transcription'],
                    ['tier' => 'GOLD', 'req' => 'Level 3 · 94%+ QA', 'desc' => 'Peer review & multilingual evaluation'],
                    ['tier' => 'PLATINUM', 'req' => 'Level 4 · 97%+ QA', 'desc' => 'Expert sign-off & domain red-teaming'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-3 rounded-xl border border-white/10 bg-[#0f0f24]/80 flex items-center justify-between gap-3">
                        <div>
                            <div class="font-bold text-white"><?php echo e($t['tier']); ?></div>
                            <div class="text-[11px] text-[#f5f3ef]/60 font-sans"><?php echo e($t['desc']); ?></div>
                        </div>
                        <span class="text-[10px] text-[#fe5015] shrink-0"><?php echo e($t['req']); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</section>

<section class="py-16 px-4 sm:px-6 max-w-[1280px] mx-auto">
    <p class="rg-eyebrow mb-3">[ ONBOARDING STEPS ]</p>
    <h2 class="rg-display-m text-[#f5f3ef] mb-8">How you start earning.</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php $__currentLoopData = [
            ['01', 'Create Account', 'Register with your city, native languages, and UPI ID.'],
            ['02', 'Pass Certification', 'Complete the Level 1 QA & language assessment inside your portal.'],
            ['03', 'Claim & Submit Tasks', 'Pick live RLHF, speech, or annotation tasks from your dashboard.'],
            ['04', 'Verified Payouts', 'Once tasks pass 4-layer QA, request payout via UPI, IMPS, or NEFT.'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-5">
                <div class="font-mono text-xs text-[#fe5015] font-bold"><?php echo e($s[0]); ?></div>
                <h3 class="mt-2 font-mono font-bold text-base text-white"><?php echo e($s[1]); ?></h3>
                <p class="mt-2 text-xs text-[#f5f3ef]/65 leading-relaxed"><?php echo e($s[2]); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/pages/ai-trainers.blade.php ENDPATH**/ ?>
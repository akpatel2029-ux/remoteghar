<?php $__env->startSection('title', 'Trainer Login — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-28 sm:pt-36 pb-20 px-4 sm:px-6 max-w-[1140px] mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
        
        <div class="lg:col-span-6 rounded-3xl border border-white/10 bg-[#13132b]/85 p-7 sm:p-10 flex flex-col justify-between">
            <div>
                <p class="rg-eyebrow mb-4">[ REMOTE GHAR TRAINER PORTAL ]</p>
                <h1 class="rg-display-m text-[#f5f3ef]">
                    Teach AI in your <span class="text-[#fe5015]">native language.</span>
                </h1>
                <p class="mt-4 font-serif italic text-xl text-[#f5f3ef]/85 leading-relaxed">
                    “Every task you verify—from Hindi RLHF to regional voice collection—makes AI safer and more accurate for India.”
                </p>
            </div>

            <div class="mt-8 pt-6 border-t border-white/10 grid grid-cols-3 gap-3 font-mono text-xs">
                <div>
                    <div class="text-white font-bold">22+</div>
                    <div class="text-[10px] text-[#f5f3ef]/55">LANGUAGES</div>
                </div>
                <div>
                    <div class="text-white font-bold">4-LAYER</div>
                    <div class="text-[10px] text-[#f5f3ef]/55">QA PIPELINE</div>
                </div>
                <div>
                    <div class="text-[#fe5015] font-bold">UPI / IMPS</div>
                    <div class="text-[10px] text-[#f5f3ef]/55">PAYOUT RAILS</div>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-6 rounded-3xl border border-white/15 bg-[#13132b] p-7 sm:p-10">
            <h2 class="font-mono font-bold text-2xl text-white">Sign in to Portal</h2>
            <p class="mt-1.5 text-xs text-[#f5f3ef]/60">Access your Trainer Dashboard, tasks, certifications, and payouts.</p>

            <form method="POST" action="<?php echo e(route('login.post')); ?>" class="mt-7 space-y-4 text-xs sm:text-sm">
                <?php echo csrf_field(); ?>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus
                           placeholder="you@example.com"
                           class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-[#f5f3ef]/70">
                        <input type="checkbox" name="remember" class="rounded bg-[#0f0f24] border-white/25">
                        <span>Keep me signed in</span>
                    </label>
                    <a href="<?php echo e(route('register')); ?>" class="font-mono text-[#fe5015] hover:underline">New trainer? Register →</a>
                </div>
                <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white">
                    Login to Dashboard →
                </button>
            </form>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/auth/login.blade.php ENDPATH**/ ?>
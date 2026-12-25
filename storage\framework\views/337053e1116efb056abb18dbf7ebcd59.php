<?php $__env->startSection('title', 'Trainer Registration — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-28 sm:pt-36 pb-20 px-4 sm:px-6 max-w-3xl mx-auto">
    <div class="rounded-3xl border border-white/15 bg-[#13132b] p-6 sm:p-10">
        <p class="rg-eyebrow mb-2">[ TRAINER ONBOARDING ]</p>
        <h1 class="rg-display-m text-white">Create AI Trainer Account</h1>
        <p class="mt-2 text-xs sm:text-sm text-[#f5f3ef]/65">Join Remote Ghar AI LLP to claim verified RLHF, speech, and annotation projects.</p>

        <form method="POST" action="<?php echo e(route('register.post')); ?>" class="mt-7 space-y-4 text-xs sm:text-sm">
            <?php echo csrf_field(); ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Full Name *</label>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Email Address *</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Phone / WhatsApp *</label>
                    <input type="text" name="phone" value="<?php echo e(old('phone')); ?>" required placeholder="10-digit mobile" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">City *</label>
                    <input type="text" name="city" value="<?php echo e(old('city')); ?>" required placeholder="e.g. Jaipur, Patna, Pune" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Languages Known *</label>
                    <input type="text" name="languages" value="<?php echo e(old('languages')); ?>" required placeholder="e.g. Hindi, English, Hinglish" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Primary Skills *</label>
                    <input type="text" name="skills" value="<?php echo e(old('skills')); ?>" required placeholder="RLHF, Audio, Image Annotation" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">UPI ID (Optional, for payouts)</label>
                <input type="text" name="upi_id" value="<?php echo e(old('upi_id')); ?>" placeholder="name@upi" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Password (min 6 chars) *</label>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required minlength="6" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
            </div>

            <button type="submit" class="w-full rg-pill-btn py-3.5 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-white">
                Create Trainer Account →
            </button>

            <p class="text-center text-xs text-[#f5f3ef]/60 pt-2">
                Already registered? <a href="<?php echo e(route('login')); ?>" class="text-[#fe5015] hover:underline">Login here</a>
            </p>
        </form>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/auth/register.blade.php ENDPATH**/ ?>
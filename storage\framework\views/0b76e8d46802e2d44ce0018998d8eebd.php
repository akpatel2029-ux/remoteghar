<?php $__env->startSection('title', 'Contact Us — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-32 pb-14 px-4 sm:px-6 border-b border-white/10">
    <div class="max-w-[1280px] mx-auto">
        <p class="rg-eyebrow mb-3">[ CONTACT US ]</p>
        <h1 class="rg-display-l text-[#f5f3ef]">Tell us <span class="text-[#fe5015]">which one you are.</span></h1>
    </div>
</section>

<section class="py-14 px-4 sm:px-6 max-w-[1280px] mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <div class="lg:col-span-7 rounded-2xl border border-white/15 bg-[#13132b] p-6 sm:p-8">
        
        <div class="flex flex-wrap gap-2 mb-6" role="tablist">
            <button type="button" onclick="setPersona('client', this)" class="persona-tab px-4 py-2 rounded-full font-mono text-[11px] bg-[#fe5015] text-white">I NEED DATA WORK DONE</button>
            <button type="button" onclick="setPersona('vendor', this)" class="persona-tab px-4 py-2 rounded-full font-mono text-[11px] border border-white/20 text-[#f5f3ef]/75">I WANT TO DELIVER WORK</button>
            <button type="button" onclick="setPersona('trainer', this)" class="persona-tab px-4 py-2 rounded-full font-mono text-[11px] border border-white/20 text-[#f5f3ef]/75">I WANT TO WORK AS TRAINER</button>
        </div>

        <form method="POST" action="<?php echo e(route('query.store')); ?>" class="space-y-4 text-xs sm:text-sm">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="persona_type" id="personaInput" value="client">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Full Name *</label>
                    <input type="text" name="name" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Email or WhatsApp *</label>
                    <input type="text" name="contact" required class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Company / Organization</label>
                    <input type="text" name="company" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none">
                </div>
                <div>
                    <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Service Interest</label>
                    <select name="service_interest" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white">
                        <option value="AI Data Collection">AI Data Collection</option>
                        <option value="Data Annotation">Data Annotation</option>
                        <option value="AI Model Training & RLHF">AI Model Training &amp; RLHF</option>
                        <option value="AI Evaluation">AI Evaluation</option>
                        <option value="Trainer Onboarding">Trainer Onboarding</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block font-mono text-[11px] uppercase text-[#f5f3ef]/70 mb-1.5">Project Details / Message *</label>
                <textarea name="question" rows="4" required minlength="5" placeholder="Tell us your target languages, volume, timeline, or question..."
                          class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-4 py-3 text-white focus:border-[#fe5015] focus:outline-none"></textarea>
            </div>

            <button type="submit" class="rg-pill-btn px-7 py-3.5 text-xs bg-[#fe5015] text-white hover:bg-[#e5450e]">
                Send Inquiry →
            </button>
        </form>
    </div>

    <div class="lg:col-span-5 space-y-5">
        <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6">
            <div class="font-mono text-xs text-[#fe5015] mb-2">DIRECT CHANNELS</div>
            <h2 class="font-mono font-bold text-lg text-white">REMOTE GHAR AI LLP</h2>
            <div class="mt-4 space-y-2.5 text-xs sm:text-sm text-[#f5f3ef]/75">
                <p>Email: <a href="mailto:<?php echo e($settings['support_email'] ?? 'mdsarfraz@remoteghar.com'); ?>" class="text-white underline"><?php echo e($settings['support_email'] ?? 'mdsarfraz@remoteghar.com'); ?></a></p>
                <p>WhatsApp: <a href="https://wa.me/91<?php echo e(preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398')); ?>" target="_blank" class="text-white underline">+91 <?php echo e($settings['whatsapp_number'] ?? '8228847398'); ?></a></p>
                <p>Location: India · Serving Globally</p>
            </div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b]/85 p-6">
            <div class="font-mono text-xs text-[#fe5015] mb-2">LOOKING TO EARN?</div>
            <p class="text-xs sm:text-sm text-[#f5f3ef]/70 mb-4">Skip the contact form and register directly for our AI Trainer Portal.</p>
            <a href="<?php echo e(route('register')); ?>" class="rg-pill-btn px-5 py-2.5 text-xs border border-white/25 text-white hover:border-[#fe5015]">Trainer Registration →</a>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function setPersona(val, btn) {
        document.getElementById('personaInput').value = val;
        document.querySelectorAll('.persona-tab').forEach(b => {
            b.classList.remove('bg-[#fe5015]', 'text-white');
            b.classList.add('border', 'border-white/20', 'text-[#f5f3ef]/75');
        });
        btn.classList.add('bg-[#fe5015]', 'text-white');
        btn.classList.remove('border', 'border-white/20', 'text-[#f5f3ef]/75');
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/pages/contact.blade.php ENDPATH**/ ?>
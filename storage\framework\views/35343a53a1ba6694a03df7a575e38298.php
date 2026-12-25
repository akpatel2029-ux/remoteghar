<?php $__env->startSection('title', 'Trainer Dashboard — REMOTE GHAR AI LLP'); ?>

<?php $__env->startSection('content'); ?>
<section class="pt-28 sm:pt-32 pb-16 px-4 sm:px-6 max-w-[1280px] mx-auto">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-8 border-b border-white/10">
        <div>
            <p class="rg-eyebrow mb-2">[ TRAINER WORKSPACE ]</p>
            <h1 class="font-mono font-bold text-2xl sm:text-3xl text-white">Welcome, <?php echo e($user->name); ?></h1>
            <div class="mt-2 flex flex-wrap items-center gap-2 font-mono text-[11px]">
                <span class="px-2.5 py-1 rounded-full bg-[#fe5015]/15 text-[#fe5015] border border-[#fe5015]/30">TIER: <?php echo e(strtoupper($user->tier)); ?></span>
                <span class="px-2.5 py-1 rounded-full bg-white/5 border border-white/15 text-white/80">CERT LEVEL: <?php echo e($user->certification_level); ?></span>
                <span class="px-2.5 py-1 rounded-full <?php echo e($user->is_verified ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : 'bg-amber-500/15 text-amber-300 border-amber-500/30'); ?> border">
                    <?php echo e($user->is_verified ? 'VERIFIED TRAINER' : 'PENDING VERIFICATION'); ?>

                </span>
            </div>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="<?php echo e(route('certification')); ?>" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 text-white hover:border-[#fe5015]">Take Certification</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-white/20 text-[#f5f3ef]/80 hover:text-white">Logout</button>
            </form>
        </div>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8">
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-5">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Active / Assigned</div>
            <div class="mt-1 font-mono text-2xl font-bold text-white"><?php echo e($stats['assigned_count']); ?></div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-5">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Approved Tasks</div>
            <div class="mt-1 font-mono text-2xl font-bold text-emerald-400"><?php echo e($stats['approved_count']); ?></div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-5">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Withdrawable Balance</div>
            <div class="mt-1 font-mono text-2xl font-bold text-[#fe5015]">₹<?php echo e(number_format($stats['withdrawable_balance'], 2)); ?></div>
        </div>
        <div class="rounded-2xl border border-white/10 bg-[#13132b] p-5">
            <div class="font-mono text-[10px] uppercase text-[#f5f3ef]/55">Total Paid Out</div>
            <div class="mt-1 font-mono text-2xl font-bold text-white">₹<?php echo e(number_format($stats['paid_out'], 2)); ?></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-8">
        
        <div class="lg:col-span-7 space-y-8">
            
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">My Task Queue</h2>
                <?php $__empty_1 = true; $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="mb-4 last:mb-0 rounded-xl border border-white/10 bg-[#0f0f24]/80 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="font-mono text-xs font-bold text-white"><?php echo e($a->title); ?></span>
                            <span class="px-2.5 py-0.5 rounded-full font-mono text-[10px] uppercase
                                <?php echo e($a->status === 'approved' ? 'bg-emerald-500/20 text-emerald-300' : ($a->status === 'rejected' ? 'bg-rose-500/20 text-rose-300' : 'bg-[#fe5015]/20 text-[#fe5015]')); ?>">
                                <?php echo e($a->status); ?>

                            </span>
                        </div>
                        <p class="mt-1.5 text-xs text-[#f5f3ef]/65"><?php echo e($a->instructions); ?></p>
                        <div class="mt-2 font-mono text-[11px] text-[#f5f3ef]/60">
                            Payout: <strong class="text-white">₹<?php echo e(number_format($a->payout_amount, 2)); ?></strong>
                            <?php if($a->qa_score !== null): ?>
                                · QA Score: <strong class="text-white"><?php echo e($a->qa_score); ?>%</strong>
                            <?php endif; ?>
                        </div>
                        <?php if($a->reviewer_notes): ?>
                            <div class="mt-2 text-xs text-amber-300 bg-amber-500/10 rounded-lg p-2">Reviewer Note: <?php echo e($a->reviewer_notes); ?></div>
                        <?php endif; ?>

                        <?php if($a->status === 'assigned' || $a->status === 'rejected'): ?>
                            <form method="POST" action="<?php echo e(route('trainer.assignments.submit', $a)); ?>" class="mt-3 space-y-2.5">
                                <?php echo csrf_field(); ?>
                                <textarea name="submission_text" rows="2" required minlength="10" placeholder="Enter your RLHF response, transcript, or annotation summary..."
                                          class="w-full rounded-lg bg-[#13132b] border border-white/20 px-3 py-2 text-xs text-white"></textarea>
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <input type="url" name="submission_url" placeholder="Optional Drive / File URL"
                                           class="flex-1 rounded-lg bg-[#13132b] border border-white/20 px-3 py-2 text-xs text-white">
                                    <button type="submit" class="rg-pill-btn px-4 py-2 text-xs bg-[#fe5015] text-white shrink-0">Submit for QA →</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-xs text-[#f5f3ef]/55">No tasks in your queue yet. Claim a project below to get started.</p>
                <?php endif; ?>
            </div>

            
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-lg text-white mb-4">Available Projects</h2>
                <div class="space-y-3">
                    <?php $__currentLoopData = $availableProjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proj): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="rounded-xl border border-white/10 bg-[#0f0f24]/80 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="font-mono text-xs font-bold text-white"><?php echo e($proj->title); ?></div>
                                <div class="text-[11px] text-[#f5f3ef]/60 mt-0.5"><?php echo e($proj->language); ?> · ₹<?php echo e(number_format($proj->task_rate ?? 50, 2)); ?>/task</div>
                            </div>
                            <form method="POST" action="<?php echo e(route('trainer.projects.claim', $proj)); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="rg-pill-btn px-4 py-2 text-xs border border-[#fe5015] text-[#fe5015] hover:bg-[#fe5015] hover:text-white">
                                    Claim Task →
                                </button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-5 space-y-6">
            
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Request Payout</h2>
                <form method="POST" action="<?php echo e(route('trainer.payouts.request')); ?>" class="space-y-3 text-xs">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-2 gap-3">
                        <input type="number" name="amount" min="100" step="1" required placeholder="Amount (min ₹100)"
                               class="rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                        <select name="method" class="rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                            <option value="UPI">UPI</option>
                            <option value="IMPS">IMPS</option>
                            <option value="NEFT">NEFT</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs bg-[#fe5015] text-white">Request Withdrawal</button>
                </form>

                <?php if($payouts->count() > 0): ?>
                    <div class="mt-4 pt-3 border-t border-white/10 space-y-2 text-xs">
                        <?php $__currentLoopData = $payouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center justify-between">
                                <span class="font-mono">₹<?php echo e(number_format($p->amount, 2)); ?> · <?php echo e($p->method); ?></span>
                                <span class="font-mono text-[10px] uppercase text-[#fe5015]"><?php echo e($p->status); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <h2 class="font-mono font-bold text-base text-white mb-3">Trainer Profile</h2>
                <form method="POST" action="<?php echo e(route('trainer.profile.update')); ?>" class="space-y-3 text-xs">
                    <?php echo csrf_field(); ?>
                    <input type="text" name="name" value="<?php echo e($user->name); ?>" required placeholder="Name" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <div class="grid grid-cols-2 gap-2.5">
                        <input type="text" name="phone" value="<?php echo e($user->phone); ?>" required placeholder="Phone" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                        <input type="text" name="city" value="<?php echo e($user->city); ?>" required placeholder="City" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    </div>
                    <input type="text" name="languages" value="<?php echo e($user->languages); ?>" required placeholder="Languages" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="skills" value="<?php echo e($user->skills); ?>" required placeholder="Skills" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <input type="text" name="upi_id" value="<?php echo e($user->upi_id); ?>" placeholder="UPI ID (e.g. name@upi)" class="w-full rounded-xl bg-[#0f0f24] border border-white/20 px-3 py-2.5 text-white">
                    <button type="submit" class="w-full rg-pill-btn py-2.5 text-xs border border-white/25 text-white hover:border-[#fe5015]">Save Profile</button>
                </form>
            </div>

            
            <div class="rounded-2xl border border-white/15 bg-[#13132b] p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-mono font-bold text-base text-white">Notifications</h2>
                    <form method="POST" action="<?php echo e(route('trainer.notifications.read')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="font-mono text-[10px] text-[#fe5015] hover:underline">Mark all read</button>
                    </form>
                </div>
                <div class="space-y-2 max-h-56 overflow-y-auto text-xs">
                    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-2.5 rounded-xl border border-white/10 <?php echo e($n->is_read ? 'opacity-60' : 'bg-white/[0.03]'); ?>">
                            <div class="font-semibold text-white"><?php echo e($n->title); ?></div>
                            <div class="text-[#f5f3ef]/65 mt-0.5"><?php echo e($n->message); ?></div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-[#f5f3ef]/50">No notifications yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/trainer/dashboard.blade.php ENDPATH**/ ?>
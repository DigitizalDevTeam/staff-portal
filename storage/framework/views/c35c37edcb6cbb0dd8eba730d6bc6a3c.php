<?php $__env->startSection('page-heading', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php
    use Illuminate\Support\Carbon;

    $stats = array_merge([
        'staff'        => 0,
        'clients'      => 0,
        'jobs'         => 0,
        'timesheets'   => 0,
        'pending'      => 0,
    ], $metrics ?? []);

    $recentStaff       = collect($staff ?? [])->take(5);
    $recentJobs        = collect($jobs ?? [])->take(5);
    $pendingTimesheets = collect($timesheets ?? [])->where('status', 'pending')->take(5);
?>

<div class="space-y-3 sm:space-y-4 md:space-y-6 w-full max-w-full">

    <!--<div class="rounded-3xl border border-gray-200 bg-gradient-to-r from-indigo-600 to-purple-500 px-8 py-10 text-white shadow-sm">-->
    <!--    <div class="flex flex-wrap items-center justify-between gap-6">-->
    <!--        <div>-->
    <!--            <p class="text-sm uppercase tracking-[0.2em] text-indigo-200">Overview</p>-->
    <!--            <h1 class="mt-3 text-3xl font-semibold">Control room</h1>-->
    <!--            <p class="mt-2 text-indigo-100">-->
    <!--                Monitor staff activity, client requests, and open jobs from a single pane.-->
    <!--            </p>-->
    <!--        </div>-->
    <!--        <div class="rounded-2xl border border-white/30 bg-white/10 px-6 py-4 text-center">-->
    <!--            <p class="text-4xl font-bold"><?php echo e($stats['pending']); ?></p>-->
    <!--            <p class="text-sm font-medium text-indigo-100">Pending approvals</p>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    <div class="rounded-xl sm:rounded-2xl md:rounded-3xl border border-gray-200 bg-gradient-to-r from-[#3346ae] to-[#3346ae] px-3 sm:px-4 md:px-6 lg:px-8 py-4 sm:py-6 md:py-8 lg:py-10 text-white shadow-sm overflow-hidden">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 sm:gap-4 md:gap-6">
        <div class="flex-1 min-w-0">
            <p class="text-[10px] sm:text-xs md:text-sm uppercase tracking-[0.15em] sm:tracking-[0.2em] text-white/70">Overview</p>
            <h1 class="mt-1.5 sm:mt-2 md:mt-3 text-xl sm:text-2xl md:text-3xl font-semibold text-white break-words">Control room</h1>
            <p class="mt-1.5 sm:mt-2 text-xs sm:text-sm md:text-base text-white/80 break-words">
                Monitor staff activity, client requests, and open jobs from a single pane.
            </p>
        </div>
        <div class="rounded-lg sm:rounded-xl md:rounded-2xl border border-white/20 bg-white/40 px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-center w-full sm:w-auto flex-shrink-0">
            <p class="text-2xl sm:text-3xl md:text-4xl font-bold text-white"><?php echo e($stats['pending']); ?></p>
            <p class="text-[10px] sm:text-xs md:text-sm font-medium text-white/70 mt-0.5 sm:mt-1">Pending approvals</p>
        </div>
    </div>
</div>


    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
        <div class="rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 bg-white p-3 sm:p-4 md:p-5 lg:p-6 shadow-sm">
            <p class="text-[11px] sm:text-xs md:text-sm text-gray-500">Active staff</p>
            <p class="mt-1.5 sm:mt-2 md:mt-3 text-xl sm:text-2xl md:text-3xl font-semibold text-gray-900"><?php echo e($stats['staff']); ?></p>
            <p class="text-[10px] sm:text-xs text-emerald-600 mt-0.5 sm:mt-1 break-words">All active and onboarded members</p>
        </div>
        <div class="rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 bg-white p-3 sm:p-4 md:p-5 lg:p-6 shadow-sm">
            <p class="text-[11px] sm:text-xs md:text-sm text-gray-500">Clients</p>
            <p class="mt-1.5 sm:mt-2 md:mt-3 text-xl sm:text-2xl md:text-3xl font-semibold text-gray-900"><?php echo e($stats['clients']); ?></p>
            <p class="text-[10px] sm:text-xs text-indigo-600 mt-0.5 sm:mt-1 break-words">Including active contracts</p>
        </div>
        <div class="rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 bg-white p-3 sm:p-4 md:p-5 lg:p-6 shadow-sm sm:col-span-2 lg:col-span-1">
            <p class="text-[11px] sm:text-xs md:text-sm text-gray-500">Open jobs</p>
            <p class="mt-1.5 sm:mt-2 md:mt-3 text-xl sm:text-2xl md:text-3xl font-semibold text-gray-900"><?php echo e($stats['jobs']); ?></p>
            <p class="text-[10px] sm:text-xs text-amber-600 mt-0.5 sm:mt-1 break-words">Visible on careers page</p>
        </div>
    </div>

    <div class="grid gap-3 sm:gap-4 md:gap-6 lg:grid-cols-3 w-full">
        <div class="lg:col-span-2 rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden w-full min-w-0">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-3 border-b border-gray-100 px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4">
                <div class="flex-1 min-w-0">
                    <h2 class="text-sm sm:text-base md:text-lg font-semibold text-gray-900 break-words">Pending timesheets</h2>
                    <p class="text-[10px] sm:text-xs md:text-sm text-gray-500 mt-0.5 sm:mt-1 break-words">Approve or reject latest submissions.</p>
                </div>
                <a href="<?php echo e(route('admin.timesheets.index')); ?>" class="text-[10px] sm:text-xs md:text-sm font-semibold text-indigo-600 hover:text-indigo-700 whitespace-nowrap flex-shrink-0">
                    Manage →
                </a>
            </div>
            <div class="w-full overflow-x-auto">
                <div class="table-responsive min-w-full">
                    <table class="w-full text-[11px] sm:text-xs md:text-sm text-gray-700" style="min-width: 500px;">
                        <thead class="bg-gray-50 text-[10px] sm:text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-3 sm:px-4 md:px-6 py-2 sm:py-2.5 md:py-3 text-left whitespace-nowrap">Staff</th>
                                <th class="px-3 sm:px-4 md:px-6 py-2 sm:py-2.5 md:py-3 text-left whitespace-nowrap">Date</th>
                                <th class="px-3 sm:px-4 md:px-6 py-2 sm:py-2.5 md:py-3 text-left whitespace-nowrap">Client</th>
                                <th class="px-3 sm:px-4 md:px-6 py-2 sm:py-2.5 md:py-3 text-left whitespace-nowrap">Hours</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            <?php $__empty_1 = true; $__currentLoopData = $pendingTimesheets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ts): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4">
                                        <div class="font-semibold text-[11px] sm:text-xs md:text-sm text-gray-900 break-words"><?php echo e($ts->staff->name ?? 'Staff member'); ?></div>
                                        <div class="text-[10px] sm:text-xs text-gray-400">#<?php echo e(str_pad($ts->id ?? 0, 4, '0', STR_PAD_LEFT)); ?></div>
                                    </td>
                                    <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-[11px] sm:text-xs md:text-sm whitespace-nowrap"><?php echo e(Carbon::parse($ts->date ?? now())->format('d M Y')); ?></td>
                                    <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-[11px] sm:text-xs md:text-sm break-words">
                                        <?php echo e($ts->client->name ?? 'Client #' . ($ts->client_id ?? '')); ?>

                                    </td>
                                    <td class="px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4 text-[11px] sm:text-xs md:text-sm font-semibold text-gray-900 whitespace-nowrap"><?php echo e(number_format($ts->total_hours ?? 0, 2)); ?> hrs</td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-3 sm:px-4 md:px-6 py-6 sm:py-8 md:py-10 text-center text-[11px] sm:text-xs md:text-sm text-gray-500">
                                        No timesheets waiting for review.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-100 px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4">
                <h2 class="text-sm sm:text-base md:text-lg font-semibold text-gray-900 break-words">Newly onboarded staff</h2>
                <p class="text-[10px] sm:text-xs md:text-sm text-gray-500 mt-0.5 sm:mt-1 break-words">Welcome them before first shift.</p>
            </div>
            <ul class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $recentStaff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="px-3 sm:px-4 md:px-6 py-2 sm:py-3 md:py-4">
                        <p class="font-semibold text-[11px] sm:text-xs md:text-sm lg:text-base text-gray-900 break-words"><?php echo e($member['name'] ?? 'Name withheld'); ?></p>
                        <p class="text-[10px] sm:text-xs md:text-sm text-gray-500 mt-0.5 sm:mt-1 break-words"><?php echo e($member['role'] ?? 'Staff'); ?></p>
                        <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5 sm:mt-1">
                            Joined <?php echo e(Carbon::parse($member['created_at'] ?? now())->diffForHumans()); ?>

                        </p>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="px-3 sm:px-4 md:px-6 py-6 sm:py-8 md:py-10 text-center text-[11px] sm:text-xs md:text-sm text-gray-500">
                        No recent hires to display.
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="grid gap-3 sm:gap-4 md:gap-6 lg:grid-cols-2">
        <div class="rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-3 border-b border-gray-100 px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4">
                <div class="flex-1 min-w-0">
                    <h2 class="text-sm sm:text-base md:text-lg font-semibold text-gray-900 break-words">Latest job posts</h2>
                    <p class="text-[10px] sm:text-xs md:text-sm text-gray-500 mt-0.5 sm:mt-1 break-words">Highlight roles on careers page.</p>
                </div>
                <a href="<?php echo e(route('admin.jobs.index') ?? '#'); ?>" class="text-[10px] sm:text-xs md:text-sm font-semibold text-emerald-600 hover:text-emerald-700 whitespace-nowrap flex-shrink-0">
                    Manage →
                </a>
            </div>
            <ul class="divide-y divide-gray-100">
                <?php $__empty_1 = true; $__currentLoopData = $recentJobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="px-3 sm:px-4 md:px-6 py-2 sm:py-3 md:py-4">
                        <div class="font-semibold text-[11px] sm:text-xs md:text-sm lg:text-base text-gray-900 break-words"><?php echo e($job['title'] ?? 'Untitled role'); ?></div>
                        <p class="text-[10px] sm:text-xs md:text-sm text-gray-500 mt-0.5 sm:mt-1 break-words">
                            <?php echo e($job['location'] ?? 'Location TBD'); ?> • <?php echo e($job['type'] ?? 'Contract'); ?>

                        </p>
                        <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5 sm:mt-1">
                            Posted <?php echo e(Carbon::parse($job['created_at'] ?? now())->diffForHumans()); ?>

                        </p>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="px-3 sm:px-4 md:px-6 py-6 sm:py-8 md:py-10 text-center text-[11px] sm:text-xs md:text-sm text-gray-500">
                        No job posts yet. Create one to attract applicants.
                    </li>
                <?php endif; ?>
            </ul>
        </div>

        
        <div class="rounded-lg sm:rounded-xl md:rounded-2xl border border-amber-200 bg-amber-50 shadow-sm overflow-hidden">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 sm:gap-3 border-b border-amber-200 px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4">
                <div class="flex-1 min-w-0">
                    <h2 class="text-sm sm:text-base md:text-lg font-semibold text-gray-900 break-words">⚠️ Expiring Certifications</h2>
                    <p class="text-[10px] sm:text-xs md:text-sm text-gray-600 mt-0.5 sm:mt-1 break-words">
                        <?php echo e($expiringCount ?? 0); ?> <?php echo e($expiringCount == 1 ? 'certification' : 'certifications'); ?> expiring within 30 days
                    </p>
                </div>
                <a href="<?php echo e(route('admin.certifications.index', ['status' => 'expiring'])); ?>" class="text-[10px] sm:text-xs md:text-sm font-semibold text-amber-700 hover:text-amber-800 whitespace-nowrap flex-shrink-0">
                    View All →
                </a>
            </div>
            <ul class="divide-y divide-amber-100">
                <?php $__empty_1 = true; $__currentLoopData = $expiringCertifications ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="px-3 sm:px-4 md:px-6 py-2 sm:py-3 md:py-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-[11px] sm:text-xs md:text-sm lg:text-base text-gray-900 break-words"><?php echo e($cert['name'] ?? 'Certification'); ?></p>
                                <p class="text-[10px] sm:text-xs md:text-sm text-gray-600 mt-0.5 sm:mt-1 break-words"><?php echo e($cert['staff_name'] ?? 'Staff member'); ?></p>
                                <p class="text-[10px] sm:text-xs text-gray-500 mt-0.5 sm:mt-1">
                                    Expires: <?php echo e(Carbon::parse($cert['expiry_date'] ?? now())->format('d M Y')); ?>

                                </p>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-[10px] sm:text-xs font-semibold bg-amber-200 text-amber-800 whitespace-nowrap flex-shrink-0">
                                <?php echo e($cert['days_until_expiry'] ?? 0); ?> <?php echo e($cert['days_until_expiry'] == 1 ? 'day' : 'days'); ?>

                            </span>
                        </div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="px-3 sm:px-4 md:px-6 py-6 sm:py-8 md:py-10 text-center text-[11px] sm:text-xs md:text-sm text-gray-500">
                        No certifications expiring soon.
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="grid gap-3 sm:gap-4 md:gap-6 lg:grid-cols-2">
        <div class="rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
            <div class="border-b border-gray-100 px-3 sm:px-4 md:px-6 py-2.5 sm:py-3 md:py-4">
                <!--<h2 class="text-sm sm:text-base md:text-lg font-semibold text-gray-900">Quick actions</h2>-->
                <p class="text-[10px] sm:text-xs md:text-sm text-gray-500 break-words">Perform common admin tasks faster.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3 md:gap-4 px-3 sm:px-4 md:px-6 py-3 sm:py-4 md:py-6">
                <a href="<?php echo e(route('admin.blogs.create') ?? '#'); ?>"
                   class="flex flex-col gap-1.5 sm:gap-2 rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 p-2.5 sm:p-3 md:p-4 hover:border-emerald-200 hover:bg-emerald-50 transition">
                    <span class="text-sm sm:text-base md:text-lg">✍️</span>
                    <p class="font-semibold text-[11px] sm:text-xs md:text-sm lg:text-base text-gray-900 break-words">New blog post</p>
                    <p class="text-[10px] sm:text-xs text-gray-500 break-words">Share announcements or updates</p>
                </a>
                <a href="<?php echo e(route('admin.jobs.create') ?? '#'); ?>"
                   class="flex flex-col gap-1.5 sm:gap-2 rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 p-2.5 sm:p-3 md:p-4 hover:border-blue-200 hover:bg-blue-50 transition">
                    <span class="text-sm sm:text-base md:text-lg">📋</span>
                    <p class="font-semibold text-[11px] sm:text-xs md:text-sm lg:text-base text-gray-900 break-words">Create job</p>
                    <p class="text-[10px] sm:text-xs text-gray-500 break-words">Add openings to careers page</p>
                </a>
                <a href="<?php echo e(route('admin.staff.index') ?? '#'); ?>"
                   class="flex flex-col gap-1.5 sm:gap-2 rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 p-2.5 sm:p-3 md:p-4 hover:border-violet-200 hover:bg-violet-50 transition">
                    <span class="text-sm sm:text-base md:text-lg">👥</span>
                    <p class="font-semibold text-[11px] sm:text-xs md:text-sm lg:text-base text-gray-900 break-words">Manage staff</p>
                    <p class="text-[10px] sm:text-xs text-gray-500 break-words">Edit roles & availability</p>
                </a>
                <a href="<?php echo e(route('admin.contact_enquiries')); ?>"
                   class="flex flex-col gap-1.5 sm:gap-2 rounded-lg sm:rounded-xl md:rounded-2xl border border-gray-200 p-2.5 sm:p-3 md:p-4 hover:border-amber-200 hover:bg-amber-50 transition">
                    <span class="text-sm sm:text-base md:text-lg">📨</span>
                    <p class="font-semibold text-[11px] sm:text-xs md:text-sm lg:text-base text-gray-900 break-words">Review enquiries</p>
                    <p class="text-[10px] sm:text-xs text-gray-500 break-words">Respond to contact form</p>
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\new_staff_portal\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
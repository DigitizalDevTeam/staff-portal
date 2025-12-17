<?php

namespace App\Observers;

use App\Models\Timesheet;
use App\Models\Notification;

class TimesheetObserver
{
    /**
     * Handle the Timesheet "created" event to notify admin.
     */
    public function created(Timesheet $timesheet): void
    {
        try {
            // Get all admin users
            $admins = \App\Models\User::where('role', 'admin')->get();
            
            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'type' => 'timesheet_submitted',
                    'title' => 'New Timesheet Submitted',
                    'message' => 'A new timesheet for ' . ($timesheet->date ?? 'the selected date') . ' has been submitted and is pending review.',
                    'data' => [
                        'timesheet_id' => $timesheet->id,
                        'date' => $timesheet->date ?? null,
                        'staff_id' => $timesheet->staff_id ?? null,
                    ],
                ]);
            }
            
            \Log::info('TimesheetObserver: Admin notifications created for new timesheet', [
                'timesheet_id' => $timesheet->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('TimesheetObserver: Failed to create admin notifications', [
                'timesheet_id' => $timesheet->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle the Timesheet "updated" event to detect status changes.
     */
    public function updated(Timesheet $timesheet): void
    {
        // Check if status was changed
        if ($timesheet->isDirty('status')) {
            $oldStatus = $timesheet->getOriginal('status');
            $newStatus = $timesheet->status;

            \Log::info('TimesheetObserver: Status changed', [
                'timesheet_id' => $timesheet->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'staff_id' => $timesheet->staff_id,
            ]);

            // Validate staff_id exists
            if (empty($timesheet->staff_id)) {
                \Log::warning('TimesheetObserver: staff_id is empty', [
                    'timesheet_id' => $timesheet->id,
                ]);
                return;
            }

            try {
                // Only create notification if status changed to approved or rejected
                if ($newStatus === 'approved' && $oldStatus !== 'approved') {
                    $notification = Notification::create([
                        'user_id' => $timesheet->staff_id,
                        'type' => 'timesheet_approved',
                        'title' => 'Timesheet Approved',
                        'message' => 'Your timesheet for ' . ($timesheet->date ?? 'the selected date') . ' has been approved.',
                        'data' => [
                            'timesheet_id' => $timesheet->id,
                            'date' => $timesheet->date ?? null,
                        ],
                    ]);
                    \Log::info('TimesheetObserver: Notification created (approved)', [
                        'notification_id' => $notification->id,
                        'user_id' => $notification->user_id,
                    ]);
                } elseif ($newStatus === 'rejected' && $oldStatus !== 'rejected') {
                    $notification = Notification::create([
                        'user_id' => $timesheet->staff_id,
                        'type' => 'timesheet_rejected',
                        'title' => 'Timesheet Rejected',
                        'message' => 'Your timesheet for ' . ($timesheet->date ?? 'the selected date') . ' has been rejected. ' . ($timesheet->admin_notes ? 'Reason: ' . $timesheet->admin_notes : 'Please contact admin for details.'),
                        'data' => [
                            'timesheet_id' => $timesheet->id,
                            'date' => $timesheet->date ?? null,
                            'admin_notes' => $timesheet->admin_notes ?? null,
                        ],
                    ]);
                    \Log::info('TimesheetObserver: Notification created (rejected)', [
                        'notification_id' => $notification->id,
                        'user_id' => $notification->user_id,
                    ]);
                }
            } catch (\Exception $e) {
                // Log error for debugging
                \Log::error('TimesheetObserver: Failed to create notification', [
                    'timesheet_id' => $timesheet->id,
                    'staff_id' => $timesheet->staff_id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
    }
}

<?php

namespace App\Observers;

use App\Models\Payslip;
use App\Models\Notification;

class PayslipObserver
{
    /**
     * Handle the Payslip "created" event.
     */
    public function created(Payslip $payslip): void
    {
        \Log::info('PayslipObserver: Payslip created', [
            'payslip_id' => $payslip->id,
            'staff_id' => $payslip->staff_id,
        ]);

        // Validate staff_id exists
        if (empty($payslip->staff_id)) {
            \Log::warning('PayslipObserver: staff_id is empty', [
                'payslip_id' => $payslip->id,
            ]);
            return;
        }

        // Create a notification for the staff member who owns the payslip
        try {
            $notification = Notification::create([
                'user_id' => $payslip->staff_id,
                'type' => 'payslip_uploaded',
                'title' => 'New Payslip Uploaded',
                'message' => 'A new payslip for ' . ($payslip->pay_period ?? 'the selected period') . ' has been uploaded. Please review it.',
                'data' => [
                    'payslip_id' => $payslip->id,
                    'pay_period' => $payslip->pay_period ?? null,
                ],
            ]);
            \Log::info('PayslipObserver: Notification created', [
                'notification_id' => $notification->id,
                'user_id' => $notification->user_id,
            ]);
        } catch (\Exception $e) {
            // Log error for debugging
            \Log::error('PayslipObserver: Failed to create notification', [
                'payslip_id' => $payslip->id,
                'staff_id' => $payslip->staff_id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}

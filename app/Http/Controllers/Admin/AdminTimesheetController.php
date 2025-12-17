<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Timesheet;
use App\Models\User;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminTimesheetController extends Controller
{

    /**
     * ADMIN – LIST WITH FILTERS
     */
    public function index(Request $request)
    {
        $query = Timesheet::with(['staff', 'client']);

        if ($request->staff_id) {
            $query->where('staff_id', $request->staff_id);
        }

        if ($request->client_id) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->from) {
            $query->where('date', '>=', $request->from);
        }

        if ($request->to) {
            $query->where('date', '<=', $request->to);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Get per_page from request, default to 5
        $perPage = $request->get('per_page', 5);
        // Validate per_page to only allow specific values
        if (!in_array($perPage, [5, 10, 25, 50])) {
            $perPage = 5;
        }

        return view('admin.timesheets.index', [
            // 'timesheets' => $query->orderBy('date', 'DESC')->get(),
            'timesheets' => $query->orderBy('date', 'DESC')->paginate($perPage)->withQueryString(),
            'staff'      => User::where('role', 'staff')->get(),
            'clients'    => Client::all(),
        ]);
    }
// public function index(Request $request)
// {
//     $query = Timesheet::with(['staff', 'client']);

//     // Staff filter
//     if ($request->staff_id) {
//         $query->where('staff_id', $request->staff_id);
//     }

//     // Client filter
//     if ($request->client_id) {
//         $query->where('client_id', $request->client_id);
//     }

//     /*
//     |--------------------------------------------------------------------------
//     | DATE RANGE FILTER FIXED
//     |--------------------------------------------------------------------------
//     */
//     if ($request->daterange) {

//         // Decode URL format "2025-11-01+-+2025-12-31"
//         $cleanRange = urldecode($request->daterange);

//         // Split into dates ignoring spaces
//         $parts = preg_split('/\s*-\s*/', trim($cleanRange));

//         if (count($parts) === 2) {

//             $from = trim($parts[0]);
//             $to   = trim($parts[1]);

//             // Store into request for UI repopulation
//             $request->merge([
//                 'from' => $from,
//                 'to'   => $to,
//             ]);

//             // Apply BETWEEN filter
//             $query->whereBetween('date', [$from, $to]);
//         }

//     } else {

//         // Fallback: apply individual from/to filters
//         if ($request->from) {
//             $query->where('date', '>=', $request->from);
//         }

//         if ($request->to) {
//             $query->where('date', '<=', $request->to);
//         }
//     }

//     // Status filter
//     if ($request->status) {
//         $query->where('status', $request->status);
//     }

//     return view('admin.timesheets.index', [
//         'timesheets' => $query->orderBy('date', 'DESC')->get(),
//         'staff'      => User::where('role', 'staff')->get(),
//         'clients'    => Client::all(),
//         'request'    => $request, // helpful for repopulating filter UI
//     ]);
// }

    /**
     * SHOW DETAILS PAGE
     */
    public function show($id)
    {
        $sheet = Timesheet::with(['staff', 'client'])->findOrFail($id);

        return view('admin.timesheets.show', compact('sheet'));
    }


    /**
     * APPROVE TIMESHEET
     */
    public function approve($id)
    {
        $sheet = Timesheet::findOrFail($id);

        if ($sheet->status != 'pending') {
            return back()->with('error', 'This timesheet is already processed.');
        }

        $sheet->status = 'approved';
        $sheet->locked = 1; // lock after approval
        $sheet->save();

        return redirect()->route('admin.timesheets.index')
                         ->with('success', 'Timesheet approved & locked.');
    }


    /**
     * REJECT TIMESHEET
     */
    public function reject($id)
    {
        $sheet = Timesheet::findOrFail($id);

        if ($sheet->status != 'pending') {
            return back()->with('error', 'This timesheet is already processed.');
        }

        $sheet->status = 'rejected';
        $sheet->locked = 1; // lock rejections too
        $sheet->save();

        return redirect()->route('admin.timesheets.index')
                         ->with('success', 'Timesheet rejected.');
    }


    /**
     * SAVE ADMIN NOTES
     */
    public function saveNotes(Request $request, $id)
    {
        $sheet = Timesheet::findOrFail($id);

        $sheet->admin_notes = $request->admin_notes;
        $sheet->save();

        return back()->with('success', 'Admin notes updated.');
    }


    /**
     * EXPORT CSV - with filters support
     */
    public function exportCSV(Request $request)
    {
        $filename = "timesheets_export_" . date('Y-m-d') . ".csv";

        // Build query with same filters as index
        $query = Timesheet::with(['staff', 'client']);

        if ($request->staff_id) {
            $query->where('staff_id', $request->staff_id);
        }

        if ($request->client_id) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->from) {
            $query->where('date', '>=', $request->from);
        }

        if ($request->to) {
            $query->where('date', '<=', $request->to);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $timesheets = $query->orderBy('date', 'DESC')->get();

        $response = new StreamedResponse(function () use ($timesheets) {
            $handle = fopen('php://output', 'w');

            // CSV header
            fputcsv($handle, [
                'ID',
                'Staff Name',
                'Staff Email',
                'Client',
                'Date',
                'Day',
                'Start Time',
                'End Time',
                'Break (mins)',
                'Total Hours',
                'Status',
                'Locked',
                'Staff Notes',
                'Admin Notes',
                'Submitted At'
            ]);

            // Data rows
            foreach ($timesheets as $sheet) {
                fputcsv($handle, [
                    $sheet->id,
                    $sheet->staff->name ?? 'Unknown',
                    $sheet->staff->email ?? '',
                    $sheet->client->name ?? 'Unknown',
                    $sheet->date,
                    \Carbon\Carbon::parse($sheet->date)->format('l'), // Day name
                    $sheet->start_time,
                    $sheet->end_time,
                    $sheet->break_minutes ?? 0,
                    $sheet->total_hours,
                    ucfirst($sheet->status),
                    $sheet->locked ? 'Yes' : 'No',
                    $sheet->notes ?? '',
                    $sheet->admin_notes ?? '',
                    $sheet->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        });

        // Headers
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', "attachment; filename=$filename");

        return $response;
    }

    /**
     * BULK APPROVE
     */
    public function bulkApprove(Request $request)
    {
        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return back()->with('error', 'No timesheets selected.');
        }

        // Use model instances to trigger observers
        $timesheets = Timesheet::whereIn('id', $ids)
            ->where('status', 'pending')
            ->get();

        $count = 0;
        foreach ($timesheets as $sheet) {
            $sheet->status = 'approved';
            $sheet->locked = 1;
            $sheet->save(); // This will trigger TimesheetObserver
            $count++;
        }

        return back()->with('success', "$count timesheet(s) approved and locked.");
    }

    /**
     * BULK REJECT
     */
    public function bulkReject(Request $request)
    {
        $ids = $request->input('ids', []);
        
        if (empty($ids)) {
            return back()->with('error', 'No timesheets selected.');
        }

        // Use model instances to trigger observers
        $timesheets = Timesheet::whereIn('id', $ids)
            ->where('status', 'pending')
            ->get();

        $count = 0;
        foreach ($timesheets as $sheet) {
            $sheet->status = 'rejected';
            $sheet->locked = 1;
            $sheet->save(); // This will trigger TimesheetObserver
            $count++;
        }

        return back()->with('success', "$count timesheet(s) rejected.");
    }
}

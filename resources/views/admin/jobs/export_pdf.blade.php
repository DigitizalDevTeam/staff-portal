<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #f2f2f2; font-weight: bold; }
        h2 { margin-bottom: 10px; color: #333; }
        .badge { 
            display: inline-block; 
            padding: 2px 6px; 
            border-radius: 3px; 
            font-size: 9px; 
            font-weight: bold;
        }
        .badge-yes { background: #d1fae5; color: #065f46; }
        .badge-no { background: #fef3c7; color: #92400e; }
        .text-muted { color: #666; font-size: 9px; }
        .cover-message { max-width: 200px; word-wrap: break-word; }
    </style>
</head>
<body>

<h2>
    Job Applications Report
    @if(isset($job))
        — {{ $job->title }}
    @endif
</h2>
<p class="text-muted">Generated: {{ date('F d, Y - H:i') }}</p>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Applicant</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Work Rights</th>
            <th>Job</th>
            <th>Cover Message</th>
            <th>Applied</th>
        </tr>
    </thead>
    <tbody>
    @foreach($applications as $i => $app)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $app->name }}</td>
            <td>{{ $app->email }}</td>
            <td>{{ $app->phone ?? '-' }}</td>
            <td>
                @if($app->has_work_rights)
                    <span class="badge badge-yes">Yes</span>
                @else
                    <span class="badge badge-no">No</span>
                    @if($app->work_rights_details)
                        <br><span class="text-muted">{{ $app->work_rights_details }}</span>
                    @endif
                @endif
            </td>
            <td>{{ $app->job->title ?? 'N/A' }}</td>
            <td class="cover-message">{{ Str::limit($app->cover_message, 100) ?? '-' }}</td>
            <td>{{ $app->created_at->format('Y-m-d') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<p class="text-muted" style="margin-top: 20px;">
    Total Applications: {{ count($applications) }}
</p>

</body>
</html>

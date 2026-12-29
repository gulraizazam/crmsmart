<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Veloxa Aesthetics — {{ $title }}</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #14232b; margin: 0; }
        .report { width: 100%; border-collapse: collapse; }
        .report th { background: #14232b; color: #ffffff; text-align: left; padding: 8px; font-size: 10px; }
        .report td { padding: 7px 8px; border-bottom: 1px solid #c6dee8; }
        .report tr.alt td { background: #f4f9fb; }
        .empty { padding: 24px; text-align: center; color: #71848d; }
        .total { margin-top: 12px; text-align: right; color: #3d525c; }
    </style>
</head>
<body>
    @include('admin.partials.pdf-letterhead', ['title' => $title, 'subtitle' => $subtitle])

    <table class="report">
        <thead>
            <tr>
                @foreach($header as $column)
                    <th>{{ $column }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr class="{{ $loop->even ? 'alt' : '' }}">
                    @foreach($row as $value)
                        <td>{{ $value !== '' ? $value : '—' }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td class="empty" colspan="{{ count($header) }}">No employees found.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="total">Total employees: <strong>{{ count($rows) }}</strong></div>
</body>
</html>

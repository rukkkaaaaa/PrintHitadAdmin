<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Translated Ads</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 6px; }
        .range { margin: 0 0 12px; color: #555; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #bbb; padding: 5px; text-align: left; vertical-align: top; overflow-wrap: break-word; }
        th { background: #f0f2f5; }
        .id { width: 6%; }
        .source, .translated { width: 31%; }
        .reference { width: 12%; }
        .translator { width: 10%; }
        .completed { width: 10%; }
    </style>
</head>
<body>
    <h1>My Translated Ads</h1>
    <p class="range">
        Translated date range:
        {{ $translatedDateFrom ?: 'Any date' }} to {{ $translatedDateTo ?: 'Any date' }}
    </p>

    <table>
        <thead>
            <tr>
                <th class="id">Ad ID</th>
                <th class="source">Source Description</th>
                <th class="translated">Translated Description</th>
                <th class="reference">Translated Reference</th>
                <th class="translator">Translated By</th>
                <th class="completed">Completed</th>
            </tr>
        </thead>
        <tbody>
            @forelse($advertisements as $advertisement)
                <tr>
                    <td>#{{ $advertisement->id }}</td>
                    <td>{{ $advertisement->retyped_advertisement_description ?: '—' }}</td>
                    <td>{{ $advertisement->translated_advertisement_description ?: '—' }}</td>
                    <td>{{ $advertisement->translated_reference_number ?: '—' }}</td>
                    <td>{{ $advertisement->translated_by_name ?: '—' }}</td>
                    <td>
                        {{ $advertisement->approved_at
                            ? \Illuminate\Support\Carbon::parse($advertisement->approved_at)->format('d/m/Y H:i')
                            : '—' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No translated advertisements found for the selected date range.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

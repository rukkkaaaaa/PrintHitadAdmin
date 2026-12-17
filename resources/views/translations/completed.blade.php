@extends('layouts.app')

@section('title', 'My Translated Ads')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">My Translated Ads</h2>
        <a href="{{ route('translation.queue') }}" class="btn btn-outline-secondary">Back to Translation Queue</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ad ID</th>
                        <th>Source Description</th>
                        <th>Translated Description</th>
                        <th>Translated Reference</th>
                        <th>Translated By</th>
                        <th>Completed</th>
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
                            <td colspan="6" class="text-center text-muted py-4">You have not completed any translations yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            @include('advertisements._pagination_count', ['ads' => $advertisements])
            {{ $advertisements->links() }}
        </div>
    </div>
</div>
@endsection

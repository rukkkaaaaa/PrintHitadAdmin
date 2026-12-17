@extends('layouts.app')

@section('title', 'My Translated Ads')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h2 class="mb-0">My Translated Ads</h2>
        <a href="{{ route('translation.queue') }}" class="btn btn-outline-secondary">Back to Translation Queue</a>
    </div>

    <form action="{{ route('translation.queue.history') }}" method="GET" class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label for="translated_date_from" class="form-label">Translated date from</label>
            <input
                type="date"
                id="translated_date_from"
                name="translated_date_from"
                class="form-control"
                value="{{ $translatedDateFrom ?? request('translated_date_from') }}"
            >
        </div>
        <div class="col-md-3">
            <label for="translated_date_to" class="form-label">Translated date to</label>
            <input
                type="date"
                id="translated_date_to"
                name="translated_date_to"
                class="form-control"
                value="{{ $translatedDateTo ?? request('translated_date_to') }}"
            >
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('translation.queue.history') }}" class="btn btn-outline-secondary">Clear</a>
            <a
                href="{{ route('translation.queue.history.pdf', request()->only(['translated_date_from', 'translated_date_to'])) }}"
                class="btn btn-success"
            >
                Download PDF
            </a>
        </div>
    </form>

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
                            <td colspan="6" class="text-center text-muted py-4">
                                @if(!empty($translatedDateFrom) || !empty($translatedDateTo))
                                    No translated advertisements found for the selected date range.
                                @else
                                    You have not completed any translations yet.
                                @endif
                            </td>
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

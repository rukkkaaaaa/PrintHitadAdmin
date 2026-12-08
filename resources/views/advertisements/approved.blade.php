@extends('layouts.app')

@section('content')

@php

    $currentRole = strtolower(
        trim((string) data_get(session('user'), 'role', ''))
    );

    $showAuditColumns = $currentRole === 'administrative level';

@endphp

<div style="min-height: calc(100vh - 220px); display:flex; flex-direction:column;">

    <div class="container mt-4">

        <h2 class="mb-3">{{ $pageTitle }}</h2>

        <style>
            .ads-card {
                border-radius: 12px;
                box-shadow: 0 6px 18px rgba(18,38,63,0.06);
                overflow: hidden;
            }

            .ads-table thead th {
                background: #f8fafc;
                border-bottom: 2px solid #e9eef4;
                font-weight: 600;
                color: #5b6b7a;
            }

            .ads-table td,
            .ads-table th {
                vertical-align: middle;
            }

            .ads-table tbody tr:hover {
                background: rgba(99,102,241,0.04);
            }

            .viewed-row > td {
                background-color: #f3f4f6 !important;
            }

            .viewed-row:hover > td {
                background-color: #e9ecef !important;
            }
        </style>


        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))

            <div class="alert alert-success">
                {{ session('success') }}
            </div>

        @endif


        {{-- ERROR MESSAGE --}}
        @if(session('error'))

            <div class="alert alert-danger">
                {{ session('error') }}
            </div>

        @endif


        <form action="{{ url()->current() }}" method="GET" class="row g-2 align-items-end mb-3">
            <div class="col-md-3">
                <label for="publish_date_from" class="form-label">Publish date from</label>
                <input
                    type="date"
                    id="publish_date_from"
                    name="publish_date_from"
                    class="form-control"
                    value="{{ request('publish_date_from') }}"
                >
            </div>
            <div class="col-md-3">
                <label for="publish_date_to" class="form-label">Publish date to</label>
                <input
                    type="date"
                    id="publish_date_to"
                    name="publish_date_to"
                    class="form-control"
                    value="{{ request('publish_date_to') }}"
                >
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ url()->current() }}" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>


        <div class="card ads-card">

            <div class="card-body p-0">

                <div class="table-responsive p-3">

                    <table class="table table-hover ads-table align-middle mb-0">

                        <thead>

                            <tr>

                                <th>ID</th>

                                <th>Customer</th>

                                <th>Category</th>

                                <th>Publish Date</th>

                                @if($showAuditColumns)
                                    <th>Viewed By</th>
                                @endif

                                <th>Actions</th>

                            </tr>

                        </thead>


                        <tbody>

                        @forelse($ads as $ad)

                            <tr class="{{ !empty($ad->viewed_by_admin_id) ? 'viewed-row' : '' }}">

                                {{-- ID --}}
                                <td>
                                    {{ $ad->id }}
                                </td>


                                {{-- CUSTOMER --}}
                                <td>
                                    {{ $ad->customer_name }}
                                </td>


                                {{-- CATEGORY --}}
                                <td>
                                    {{ $ad->category_name }}
                                </td>


                                {{-- PUBLISH DATE --}}
                                <td>
                                    {{ $ad->publish_date }}
                                </td>

                                @if($showAuditColumns)
                                {{-- VIEWED BY --}}
                                <td>

                                    @if(!empty($ad->viewed_by_admin_id))

                                        <span class="badge bg-success">

                                            <i class="bx bx-user-check"></i>

                                            {{ $ad->viewed_admin_name ?? 'Admin' }}

                                        </span>


                                        @if(!empty($ad->viewed_at))

                                            <small class="text-muted d-block mt-1">

                                                {{ \Carbon\Carbon::parse($ad->viewed_at)->format('Y-m-d H:i') }}

                                            </small>

                                        @endif

                                    @else

                                        <span class="text-muted">
                                            Not Viewed
                                        </span>

                                    @endif

                                </td>
                                @endif


                                {{-- ACTION --}}
                                <td>

                                    @php
                                        $viewUrl = $publication === 'lahipita'
                                            ? url('/advertisements/lahipita/approved/' . $ad->id . '/view')
                                            : url('/advertisements/hitad/approved/' . $ad->id . '/view');
                                    @endphp

                                    <form method="POST" action="{{ $viewUrl }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-info">
                                            <i class="bx bx-show"></i>
                                            {{ empty($ad->viewed_by_admin_id) ? 'View' : 'Retrieve' }}
                                        </button>
                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="{{ $showAuditColumns ? 6 : 5 }}"
                                    class="text-center text-muted py-4"
                                >

                                    No approved advertisements found.

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>


                    <div class="mt-3">

                        @include('advertisements._pagination_count', ['ads' => $ads])

                        {{ $ads->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
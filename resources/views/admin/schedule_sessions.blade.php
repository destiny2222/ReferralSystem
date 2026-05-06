@extends('layouts.master')
@section('content')
    <div class="card w-100 position-relative overflow-hidden">
        <div class="px-4 py-3 border-bottom">
            <h4 class="card-title mb-0">Schedule Sessions</h4>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive mb-4 border rounded-1">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4 bg-light">
                        <tr>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">#</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Details</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Date</h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($scheduleSessions as $session)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $session->title ?? ($session->description ?? 'N/A') }}</td>
                                <td>{{ $session->created_at?->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">No schedule sessions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

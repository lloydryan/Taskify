@extends('layout')

@section('title', 'Tasks')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">All Tasks</h1>
        <a href="/tasks/create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add New Task
        </a>
    </div>

    <div class="card shadow-sm rounded-3">
        <div class="card-body">
            <div style="max-height: 400px; overflow-y: auto;" class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tasks as $index => $task)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $task->title }}</td>
                                <td>
                                    <span class="badge {{ $task->completed ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $task->completed ? 'Done' : 'Pending' }}
                                    </span>
                                </td>
                                <td>{{ $task->created_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    <a href="/tasks/{{ $task->id }}/edit" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="/tasks/{{ $task->id }}" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this task?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No tasks found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ✅ Toast for success messages --}}
@if(session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="successToast" class="toast align-items-center text-bg-success border-0 shadow" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const toastEl = document.getElementById("successToast");
        const toast = new bootstrap.Toast(toastEl, { delay: 3000 }); // 3s
        toast.show();
    });
</script>
@endif
@endsection

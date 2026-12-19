@extends('layouts.layout')
@section('title','Students')
@section('body')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="eyebrow">MANAGEMENT</div>
            <h1>Students</h1>
            <div class="muted">
                Manage student profiles and course enrollments.
            </div>
        </div>
        <a class="btn btn-primary" href="{{ route('students.add') }}"><i class="bi bi-plus-lg me-2"></i>Add student</a>
    </div>
    <div class="panel">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="rows">
                    @foreach ($Students as $Student )
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    {{-- <span class="avatar">????</span> --}}
                                    <strong data-user-content="">{{ $Student->name }}</strong>
                                </div>
                            </td>
                            <td>{{ $Student->email }}</td>
                            <td>{{ $Student->phone }}</td>
                            <td>
                                <span class="pill" data-user-content="">
                                    {{ $Student->course?->title ?? 'No course' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    {{-- <button aria-label="View" class="action" data-bs-target="#viewModal" data-bs-toggle="modal"
                                        data-record-details="ahmed@example.com · 01012345678 · Laravel Fundamentals"
                                        data-record-name="Ahmed Hassan" title="View" type="button">
                                        <i class="bi bi-eye"></i></button> --}}
                                        <a aria-label="Edit" class="action"
                                        href="student-edit.html?id=1" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="post" action="/deleteStudent/{{ $Student->id }}">
                                            @csrf
                                            @method('delete')
                                        <button
                                            aria-label="Delete" class="action delete" 
                                            type="submit">
                                            <!--data-bs-target="#deleteModal" data-bs-toggle="modal" data-record-id="1" data-record-name="Ahmed Hassan" title="Delete" -->
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div aria-hidden="true" aria-labelledby="delete-title" class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-2">
                <div class="modal-header border-0">
                    <h2 class="modal-title" id="delete-title">Confirm deletion</h2>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete <strong id="delete-name"></strong>?
                    This action cannot be undone.
                </div>
                <div class="modal-footer border-0">
                    <button class="btn btn-light"
                        data-bs-dismiss="modal">Cancel</button><!-- Backend: wire confirmation to DELETE route; no operation in template. --><button
                        class="btn btn-danger" data-bs-dismiss="modal" id="confirm-delete" type="button">
                        Delete record
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div aria-hidden="true" aria-labelledby="view-title" class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 p-2">
                <div class="modal-header border-0">
                    <h2 class="modal-title" id="view-title">View record</h2>
                    <button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body">
                    <h3 data-user-content="" id="view-name"></h3>
                    <p class="muted mb-0" data-user-content="" id="view-details"></p>
                </div>
                <div class="modal-footer border-0">
                    <button class="btn btn-light" data-bs-dismiss="modal" type="button">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

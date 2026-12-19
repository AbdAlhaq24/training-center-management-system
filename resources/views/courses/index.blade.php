@extends('layouts.layout')
@section('title','Courses')
@section('body')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="eyebrow">MANAGEMENT</div>
            <h1>Courses</h1>
            <div class="muted">Manage your course catalog.</div>
        </div>
        <a class="btn btn-primary" href="{{ route('courses.add') }}"><i class="bi bi-plus-lg me-2"></i>Add course</a>
    </div>
    <div class="panel">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Students</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="rows">
                    <!-- Static sample rows: replace with Blade foreach. -->
                    @foreach ( $courses as $course )                        
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="course-icon"><i class="bi bi-journal-code"></i></span>
                                    <div>
                                        <strong data-user-content="">{{ $course->title }}</strong>
                                        <div class="muted small">Course #{{ $course->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $course->price }} <span>EGP</span></td>
                            <td>{{ $course->duration }} <span>hours</span></td>
                            <td><span class="pill">{{ $course->students_count }}</span></td>
                            <td>
                                <div class="d-flex gap-2">
                                    {{-- <button aria-label="View" class="action" data-bs-target="#viewModal" data-bs-toggle="modal"
                                        data-record-details="2,500 EGP · 40 hours" data-record-name="Laravel Fundamentals"
                                        title="View" type="button">
                                        <i class="bi bi-eye"></i>
                                    </button> --}}
                                    <a aria-label="Edit" class="action"
                                        href="course-edit.html?id=1" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="post" action="/deletecourse/{{ $course->id }}">
                                        @csrf
                                        @method('delete')
                                        <button
                                            aria-label="Delete" class="action delete" 
                                            title="Delete" type="submit">
                                            <!-- data-bs-target="#deleteModal" data-bs-toggle="modal" data-record-id="1" data-record-name="Laravel Fundamentals" -->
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
                        <button class="btn btn-light" type="button"
                            data-bs-dismiss="modal">Cancel</button><!-- Backend: wire confirmation to DELETE route; no operation in template. --><button
                            class="btn btn-danger" data-bs-dismiss="modal" id="confirm-delete" type="submit">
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

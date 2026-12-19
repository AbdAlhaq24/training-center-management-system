@extends('layouts.layout')
@section('body')
        <a class="text-decoration-none muted" href="students.html"><i class="bi bi-arrow-left me-2"></i>Back to
            students</a>
        <div class="mt-3">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <div class="eyebrow">MANAGEMENT</div>
                    <h1>Add New Student</h1>
                    <div class="muted">
                        Complete the information below. Required fields are marked with
                        an asterisk.
                    </div>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-xl-8">
                <form class="panel" id="entity-form" method="post" action="{{ route('students.create') }}" novalidate="">
                    @csrf
                    <div class="section-pad border-bottom">
                        <h2>Student information</h2>
                        <div class="muted">Enter the basic details.</div>
                    </div>
                    <div class="section-pad">
                        <div class="mb-4">
                            <label class="form-label" for="name">Full name *</label>
                            <input class="form-control @error('name') is-invalid @enderror"
                                id="name" maxlength="255" name="name" value="{{ old('name') }}" placeholder="e.g. Ahmed Hassan"
                                required="" />
                                @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email address *</label><input
                                    class="form-control @error('email') is-invalid @enderror" id="email" maxlength="255" name="email" value="{{ old('email') }}"
                                    placeholder="name@example.com" required="" type="email" />
                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">Phone number</label><input class="form-control @error('phone') is-invalid @enderror"
                                    id="phone" maxlength="30" name="phone" value="{{ old('phone') }}" placeholder="010 1234 5678"
                                    type="tel" />
                                    @error('phone')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                            </div>
                        </div>
                        <div>
                            <label class="form-label @error('course_id') is-invalid @enderror" for="course_id">Assigned course *</label><select
                                class="form-select" id="course_id" name="course_id" required="">
                                <option value="">Select a course</option>
                                @foreach ($Courses as $Course )
                                    <option data-user-content="" value="{{ $Course->id }}">
                                        {{ $Course->title }}
                                    </option>
                                @endforeach
                            </select>
                                @error('course_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            <div class="form-text">
                                Select one course for this student.
                            </div>
                        </div>
                    </div>
                    <div class="section-pad border-top d-flex justify-content-end gap-2">
                        <a class="btn btn-light" href="students.html">Cancel</a><button class="btn btn-primary"
                            type="submit">
                            <i class="bi bi-check2 me-2"></i>Create student
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-xl-4">
                <div class="panel section-pad">
                    <span class="stat-icon mb-3"><i class="bi bi-lightbulb"></i></span>
                    <h2>Good to know</h2>
                    <p class="muted mb-0">
                        Each student must have a unique email and be enrolled in one
                        existing course. Phone numbers are optional.
                    </p>
                </div>
            </div>
        </div>
@endsection
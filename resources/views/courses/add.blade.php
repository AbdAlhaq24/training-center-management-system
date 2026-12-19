@extends('layouts.layout')
@section('title','Create course')
@section('body')
    <a class="text-decoration-none muted" href="courses.html"><i class="bi bi-arrow-left me-2"></i>Back to courses</a>
    <div class="mt-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="eyebrow">MANAGEMENT</div>
                <h1>Add New Course</h1>
                <div class="muted">
                    Complete the information below. Required fields are marked with
                    an asterisk.
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-xl-8">
            <form class="panel" id="entity-form" method="post" action="{{ route('courses.create') }}" novalidate="">
                @csrf
                <!-- Backend: set action, CSRF token and method spoofing here. Change save button to submit when wired. -->
                <div class="section-pad border-bottom">
                    <h2>Course information</h2>
                    <div class="muted">Enter the basic details.</div>
                </div>
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="section-pad">
                    <div class="mb-4">
                        <label class="form-label" for="title">Course title *</label><input class="form-control @error('title') is-invalid @enderror"
                            id="title" maxlength="255" name="title" value="{{ old('title') }}" placeholder="e.g. Laravel Fundamentals"
                            required="" />
                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" placeholder="What will students learn?"
                            rows="5">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="price">Price (EGP) *</label><input class="form-control @error('price') is-invalid @enderror"
                                id="price" min="0" name="price" value="{{ old('price') }}" placeholder="0.00" required=""
                                step="0.01" type="number" />
                            @error('price')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="duration">Duration (hours) *</label><input class="form-control @error('duration') is-invalid @enderror"
                                id="duration" min="1" name="duration" value="{{ old('duration') }}" placeholder="40" required="" step="1"
                                type="number" />
                            @error('duration')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="section-pad border-top d-flex justify-content-end gap-2">
                    <a class="btn btn-light" href="courses.html">Cancel</a>
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-check2 me-2"></i>Create course
                    </button>
                </div>
            </form>
        </div>
        <div class="col-xl-4">
            <div class="panel section-pad">
                <span class="stat-icon mb-3"><i class="bi bi-lightbulb"></i></span>
                <h2>Good to know</h2>
                <p class="muted mb-0">
                    Use a clear course title and accurate duration. Courses with
                    enrolled students cannot be deleted.
                </p>
            </div>
        </div>
    </div>
@endsection
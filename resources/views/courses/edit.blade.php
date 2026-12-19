@extends('layouts.layout')
@section('body')
    <a class="text-decoration-none muted" href="courses.html"><i class="bi bi-arrow-left me-2"></i>Back to courses</a>
    <div class="mt-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <div class="eyebrow">MANAGEMENT</div>
                <h1>Edit Course</h1>
                <div class="muted">
                    Complete the information below. Required fields are marked with
                    an asterisk.
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-xl-8">
            <form class="panel" id="entity-form" method="post" novalidate="">
                <!-- Backend: set action, CSRF token and method spoofing here. Change save button to submit when wired. -->
                <div class="section-pad border-bottom">
                    <h2>Course information</h2>
                    <div class="muted">Enter the basic details.</div>
                </div>
                <div class="section-pad">
                    <div class="mb-4">
                        <label class="form-label" for="title">Course title *</label><input class="form-control"
                            id="title" maxlength="255" name="title" placeholder="e.g. Laravel Fundamentals"
                            required="" />
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" placeholder="What will students learn?"
                            rows="5"></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="price">Price (EGP) *</label><input class="form-control"
                                id="price" min="0" name="price" placeholder="0.00" required=""
                                step="0.01" type="number" />
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="duration">Duration (hours) *</label><input class="form-control"
                                id="duration" min="1" name="duration" placeholder="40" required="" step="1"
                                type="number" />
                        </div>
                    </div>
                </div>
                <div class="section-pad border-top d-flex justify-content-end gap-2">
                    <a class="btn btn-light" href="courses.html">Cancel</a><button class="btn btn-primary" type="button">
                        <i class="bi bi-check2 me-2"></i>Save changes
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
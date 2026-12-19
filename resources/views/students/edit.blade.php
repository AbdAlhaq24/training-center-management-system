@extends('layouts.layout')
@section('body')
        <a class="text-decoration-none muted" href="students.html"><i class="bi bi-arrow-left me-2"></i>Back to
            students</a>
        <div class="mt-3">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <div class="eyebrow">MANAGEMENT</div>
                    <h1>Edit Student</h1>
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
                        <h2>Student information</h2>
                        <div class="muted">Enter the basic details.</div>
                    </div>
                    <div class="section-pad">
                        <div class="mb-4">
                            <label class="form-label" for="name">Full name *</label><input class="form-control"
                                id="name" maxlength="255" name="name" placeholder="e.g. Ahmed Hassan"
                                required="" />
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label" for="email">Email address *</label><input
                                    class="form-control" id="email" maxlength="255" name="email"
                                    placeholder="name@example.com" required="" type="email" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="phone">Phone number</label><input class="form-control"
                                    id="phone" maxlength="30" name="phone" placeholder="010 1234 5678"
                                    type="tel" />
                            </div>
                        </div>
                        <div>
                            <label class="form-label" for="course_id">Assigned course *</label><select
                                class="form-select" id="course_id" name="course_id" required="">
                                <option value="">Select a course</option>
                                <option data-user-content="" value="1">
                                    Laravel Fundamentals
                                </option>
                                <option data-user-content="" value="2">
                                    Python Essentials
                                </option>
                                <option data-user-content="" value="3">
                                    Frontend Development
                                </option>
                                <option data-user-content="" value="4">UI/UX Design</option>
                            </select>
                            <div class="form-text">
                                Select one course for this student.
                            </div>
                        </div>
                    </div>
                    <div class="section-pad border-top d-flex justify-content-end gap-2">
                        <a class="btn btn-light" href="students.html">Cancel</a><button class="btn btn-primary"
                            type="button">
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
                        Each student must have a unique email and be enrolled in one
                        existing course. Phone numbers are optional.
                    </p>
                </div>
            </div>
        </div>
@endsection
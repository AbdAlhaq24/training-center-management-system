<!doctype html>
<html data-bs-theme="light" lang="en">

@include('layouts.head')

<body data-page="students">
    @include('layouts.aside')
    <div class="mobile-overlay"></div>
    <div class="workspace">
        @include('layouts.header')
        @include('layouts.main')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/i18n.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>
    <head>
        <meta charset="utf-8" />
        <meta content="width=device-width, initial-scale=1" name="viewport" />
        <title>@yield('title') | Learnly</title>
        <script>
            document.documentElement.lang =
                localStorage.getItem("learnly-language") === "ar" ? "ar" : "en";
            document.documentElement.dir =
                document.documentElement.lang === "ar" ? "rtl" : "ltr";
            document.documentElement.dataset.bsTheme =
                localStorage.getItem("learnly-theme") === "dark" ? "dark" : "light";
        </script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" id="bootstrap-css"
            rel="stylesheet" />
        <script>
            if (document.documentElement.dir === "rtl")
                document.getElementById("bootstrap-css").href =
                "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css";
        </script>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet" />
        <link href="{{ asset('css/style.css') }}" rel="stylesheet" />
    </head>

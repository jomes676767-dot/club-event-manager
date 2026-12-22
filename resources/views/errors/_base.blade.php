<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Club Event Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container text-center py-5">
        <div class="display-1 fw-bold text-secondary">@yield('code')</div>
        <h3 class="mb-3">@yield('heading')</h3>
        <p class="text-muted mb-4">@yield('message')</p>
        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Back to dashboard</a>
    </div>
</body>
</html>
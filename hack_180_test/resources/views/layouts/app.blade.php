<!-- qui inserirò il mio bootstrap collegamento link x css minimo -->


<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>K-KAMP Database</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <x-navbar /> <main class="container">
        {{ $slot }} </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
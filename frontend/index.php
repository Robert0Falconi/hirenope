<!doctype html>
<html lang="it">

<head>
    <title>HireNope</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/frontend/assets/img/favicon.ico" />

    <!-- Bootstrap CSS v5.3.2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="stylesheet" href="/frontend/assets/css/style.css">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">

    <!-- JQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
    <!-- JavaScript -->
    <script src="/frontend/assets/js/inactive-btn.js" defer></script>
    <script src="/frontend/assets/js/form.js" defer></script>
    <script src="/frontend/assets/js/filtri.js" defer></script>
    <script>
        const paeseCtrl = initPaeseSelect();
    </script>
</head>

<body>
    <div class="bg-sky py-xxl-3 py-md-5">
        <div class="w-100">
            <a href="/frontend/index.php"><img src="/frontend/assets/img/HireNope_Logo.png" alt="HireNope Logo" class="logo"></a>
        </div>
        <div class="container d-flex justify-content-center" style="min-height: 70vh;">
            <div class="row justify-content-center position-relative">
                <?php include __DIR__ . '/views/main.php'; ?>
            </div>
        </div>
    </div>
    <footer>
        <div class="bg-hn w-100 p-4">
            <p class="text-white text-center mb-0 text-mobile-small">©2025 | HireNope - Let’s check the unopportunity.</p>
        </div>
    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>
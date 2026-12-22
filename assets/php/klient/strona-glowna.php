<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passat Express - Strona Główna</title>
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-theme');
        }
    </script>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="strona-glowna.php" class="logo">Passat <span>Express</span></a>
            <nav>
                <a href="strona-glowna.php" class="active">Strona Główna</a>
                <a href="modele.php">Oferta (Modele)</a>
                <a href="o-nas.php">O nas</a>
                <a href="../diler/logowanie.php" class="nav-divider">Strefa Dilera</a>
                <button type="button" id="theme-toggle">Ciemny</button>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="hero">
            <h2>Witaj w Passat Express</h2>
            <p>Platforma łącząca zweryfikowanych dilerów z klientami poszukującymi pewnych samochodów. Znajdź swój wymarzony model szybko i bezpiecznie.</p>
            <a href="modele.php" class="btn">Przeglądaj dostępne modele</a>
        </div>
    </main>

    <script>
        const btn = document.getElementById('theme-toggle');
        const root = document.documentElement;
        const sync = () => btn.textContent = root.classList.contains('dark-theme') ? 'Jasny' : 'Ciemny';
        sync();
        btn.addEventListener('click', () => {
            const dark = root.classList.toggle('dark-theme');
            localStorage.setItem('theme', dark ? 'dark' : 'light');
            sync();
        });
    </script>
</body>
</html>
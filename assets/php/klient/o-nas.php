<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O nas - Passat Express</title>
    <link rel="stylesheet" href="o-nas.css">

</head>
<body>
    <header>
        <div class="nav-container">
            <a href="strona-glowna.php" class="logo">Passat <span>Express</span></a>
            <nav>
                <a href="strona-glowna.php">Strona Główna</a>
                <a href="modele.php">Oferta (Modele)</a>
                <a href="o-nas.php" class="active">O nas</a>
                <a href="../diler/logowanie.php" style="border-left: 1px solid #475569; padding-left: 20px;">Strefa Dilera</a>
                <button id="theme-toggle">Ciemny</button>
            </nav>
        </div>
    </header>

    <div class="container">
        <h2>Kim jesteśmy?</h2>
        <p>Passat Express to nowoczesna platforma stworzona z myślą o miłośnikach motoryzacji. Naszym celem jest połączenie rzetelnych dilerów samochodowych z klientami poszukującymi pewnych i sprawdzonych aut.</p>
        <p>Stawiamy na przejrzystość ofert, łatwy kontakt i bezpieczne transakcje. Każdy pojazd w naszej bazie jest dodawany przez zweryfikowanych sprzedawców.</p>
        
        <div class="info-box">
            <strong>Bezpieczeństwo na pierwszym miejscu</strong><br>
            Dbamy o to, aby wszystkie oferty w zakładce <i>Modele</i> były aktualne i pochodziły wyłącznie od autoryzowanych dilerów korzystających z naszego systemu.
        </div>
    </div>
    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const body = document.body;

        // Sprawdź, czy użytkownik miał już zapisany ciemny motyw
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-theme');
            themeToggleBtn.textContent = 'Jasny';
        }

        // Akcja po kliknięciu przycisku
        themeToggleBtn.addEventListener('click', () => {
            body.classList.toggle('dark-theme');
            
            // Zapisz wybór i zmień tekst na przycisku
            if (body.classList.contains('dark-theme')) {
                localStorage.setItem('theme', 'dark');
                themeToggleBtn.textContent = 'Jasny';
            } else {
                localStorage.setItem('theme', 'light');
                themeToggleBtn.textContent = 'Ciemny';
            }
        });
    </script>
</body>
</html>
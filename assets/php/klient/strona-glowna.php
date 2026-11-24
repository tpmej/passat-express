<?php
// Podłączenie do bazy danych z folderu serwer
// require_once '../serwer/server.php'; 
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passat Express - Strona Główna</title>
    <!-- Zewnętrzny plik CSS podpięty ścieżką względną -->
    <link rel="stylesheet" href="strona-glowna.css">
</head>
<body>
    <header>
        <div class="nav-container">
            <a href="strona-glowna.php" class="logo">Passat <span>Express</span></a>
            <nav>
                <a href="strona-glowna.php" class="active">Strona Główna</a>
                <a href="modele.php">Oferta (Modele)</a>
                <a href="o-nas.php">O nas</a>
                <a href="../diler/logowanie.php" style="border-left: 1px solid #475569; padding-left: 20px;">Strefa Dilera</a>
                
                <!-- Przycisk do zmiany motywu -->
                <button id="theme-toggle">Ciemny</button>
            </nav>
        </div>
    </header>

    <div class="container">
        <div class="hero">
            <h2>Witaj w Passat Express</h2>
            <p>Platforma łącząca zweryfikowanych dilerów z klientami poszukującymi pewnych samochodów. Znajdź swój wymarzony model szybko i bezpiecznie.</p>
            <a href="modele.php" class="btn">Przeglądaj dostępne modele</a>
        </div>
    </div>
    

    <div class="images">
        <img src="" alt="">

    <!-- Skrypt obsługujący zmianę motywu -->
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
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oferta (Modele) - Passat Express</title>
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
                <a href="strona-glowna.php">Strona Główna</a>
                <a href="modele.php" class="active">Oferta (Modele)</a>
                <a href="o-nas.php">O nas</a>
                <a href="../diler/logowanie.php" class="nav-divider">Strefa Dilera</a>
                <button type="button" id="theme-toggle">Ciemny</button>
            </nav>
        </div>
    </header>

    <main class="container">
        <h2>Dostępne modele</h2>
        

        <div class="offers-grid">
            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 1.5 eTSI</h3>
                    <p class="offer-meta">2026 · 150 KM · DSG · Essence · Nowy</p>
                </div>
                <div>
                    <div class="offer-price">168 900 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>

            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 1.5 eTSI</h3>
                    <p class="offer-meta">2026 · 150 KM · DSG · Business · Nowy</p>
                </div>
                <div>
                    <div class="offer-price">184 500 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>

            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 2.0 TDI</h3>
                    <p class="offer-meta">2026 · 150 KM · DSG · Business · Nowy</p>
                </div>
                <div>
                    <div class="offer-price">196 900 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>

            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 2.0 TDI</h3>
                    <p class="offer-meta">2026 · 150 KM · DSG · Elegance · Nowy</p>
                </div>
                <div>
                    <div class="offer-price">212 400 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>

            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 2.0 TDI 4Motion</h3>
                    <p class="offer-meta">2026 · 193 KM · DSG · Elegance · Nowy</p>
                </div>
                <div>
                    <div class="offer-price">229 800 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>

            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 2.0 TDI 4Motion</h3>
                    <p class="offer-meta">2026 · 193 KM · DSG · R-Line · Nowy</p>
                </div>
                <div>
                    <div class="offer-price">239 500 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>

            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 2.0 TSI</h3>
                    <p class="offer-meta">2026 · 204 KM · DSG · Elegance · Nowy</p>
                </div>
                <div>
                    <div class="offer-price">218 000 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>

            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 2.0 TSI 4Motion</h3>
                    <p class="offer-meta">2026 · 265 KM · DSG · R-Line · Nowy</p>
                </div>
                <div>
                    <div class="offer-price">254 900 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>

            <article class="offer-card">
                <div>
                    <h3>VW Passat B9 Variant 1.5 eHybrid</h3>
                    <p class="offer-meta">2026 · 204 KM · DSG · Elegance · Hybryda</p>
                </div>
                <div>
                    <div class="offer-price">234 900 zł</div>
                    <a href="#" class="btn">Szczegóły</a>
                </div>
            </article>


        </div>
    </main>

    <script>
        const btn = document.getElementById('theme-toggle');
        const root = document.documentElement;
        const sync = () => {
            if (btn) btn.textContent = root.classList.contains('dark-theme') ? 'Jasny' : 'Ciemny';
        };
        sync();
        btn?.addEventListener('click', () => {
            const dark = root.classList.toggle('dark-theme');
            localStorage.setItem('theme', dark ? 'dark' : 'light');
            sync();
        });
    </script>
</body>
</html>
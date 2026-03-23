<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restauracja Wszystkie Smaki</title>
    <link rel="stylesheet" href="styl_1.css">
</head>
<body>
    <header>
        <h1>Witamy w restauracji Wszystkie Smaki</h1>
    </header>
    <main>
        <section id="left">
            <img src="menu.jpg" alt="Nasze danie">
        </section>
        <section id="right">
            <h4>U nas dobrze zjesz!</h4>
            <ol>
                <li>Obiady od 40zł</li>
                <li>Przekąski od 10zł</li>
                <li>Kolacje od 20zł</li>
            </ol>
        </section>
        <section id="under">
            <h2>
                Zarezerwuj stolik online
            </h2>
            <form action="rezerwacja.php" method="POST">
                Data (rrrr-mm-dd) <br>
                <input type="date" name="data" required> <br>
                Liczba osób <br>
                <input type="number" name="osoby" required> <br>
                Twój numer telefonu <br>
                <input type="text" name="telefon" required> <br>
                <input type="checkbox" name="zgoda" required>
                <label for="zgoda">Wyrażam zgodę na przetwarzanie danych osobowych</label> <br>
                <button type="reset">Wyczyść</button>
                <button type="submit">Zarezerwuj</button>
            </form>
        </section>
    </main>
    <footer>
        Strone opracował: XXXXXXXXXXX
    </footer>
</body>
</html>
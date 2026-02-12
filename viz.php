<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tablazat.css">
    <title>Űrlap feldogozás</title>
</head>
<body>
    <main>
        <form action="szamitas.php" method="post">
            <div>
                <label for="v">V (folyadékáram)[m/s]:</label>
                <input type="number" name="sebesseg" id="v" min="0" value="0" required>
            </div>
            <div>
                <label for="a">A (keresztmetszet)[m^2]:</label>
                <input type="number" name="keresztmetszet" id="a" min="0" value="0" required>
            </div>
            <button type="submit" value="Küldés" name="kuldes">Számítás</button>
        </form>
        <nav>
            <a href="index.php">Vissza a főoldalra</a>
            <a href="fogyasztas.php">Fogyasztás</a>
            <a href="megujulo.php">Megújuló</a>
        </nav>
    </main>
</body>
</html>
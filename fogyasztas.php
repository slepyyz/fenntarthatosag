<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tablazat.css">
    <title>Document</title>
</head>
<body>
    <main>
        <h3>Fogyasztás, környezet és fenntarthatóság kapcsolata</h3 >
        <?php
            $header = array("A megújuló erőforrások fogyasztása","A környezet helyzete","Fenntarthatóság");
            $nemFenntarthato = array("több, mint amit a természet újratermelni képes", "a környezet pusztul", "nem fenntartható");
            $fenntarthato = array("a természet újratermelő kapacitásával azonos mértékű","környezeti egyensúly","fenntartható, nem változó állapot");
            $fejlodes = array("kevesebb, mint amit a természet újratermelni képes","a környezet megújul","fenntartható fejlődés");

            echo "<table>";
            echo "<tr>";
            for ($i = 0; $i < count($header); $i++){
                echo "<th>$header[$i]</th>";
            }
            echo "</tr>";
            echo "<tr>";
            foreach($nemFenntarthato as $elem){
                echo "<td>$elem</td>";
            }
            echo "</tr>";
            echo "<tr>";
            for ($i = 0; $i < count($fenntarthato); $i++){
                echo "<td>$fenntarthato[$i]</td>";
            }
            echo "</tr>";
            echo "<tr>";
            foreach($fejlodes as $elem){
                echo "<td>$elem</td>";
            }
            echo "</tr>";
            echo "</table>";
        ?>
        <nav>
            <a href="index.php">Vissza a főoldalra</a>
            <a href="megujulo.php">Megújuló</a>
            <a href="viz.php">Víz</a>
        </nav>
    </main>
</body>
</html>
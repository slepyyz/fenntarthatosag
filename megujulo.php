<!DOCTYPE html>
<html lang="hu-HU">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="tablazat.css">
    <title>Megújuló energiaforrás</title>
</head>
<body>
    <main>
        <h1>Megújuló energiaforrás</h1>
        <?php
            $megujAr = array("EU-Átalg"=>20, "Belgium"=> rand(20,25), "Bulgária"=>rand(10,20), "Dánia"=> rand(10,20), "Magyarország"=> rand(0,10));
            $megujAr["Németország"] = 18;

            echo "Megújuló energiaforrásnak nevezzük az energiahordozók azon csoportját, amelyek emberi időléptékben képesek megújulni, azaz nem fogynak el, ellentétben a nem megújuló energiaforrásokkal. A megújuló energiaforrások a napenergia közvetlen termikus és fotoelektromos hasznosítása, a biomassza, szélenergia, vízenergia, a tenger hullámzásából kinyerhető energia, a geotermikus energia, valamint a Holddal összefüggésben az árapály energia. A geotermikus energia a Nappal való kapcsolat, a földfelszín Napból és a magmából származó energiaáram jelentős különbsége alapján sorolható a megújuló energiaforrások közé.";

            echo "<table>";
            foreach($megujAr as $kulcs=>$ertek){
                echo "<tr><td> $kulcs </td> <td> $ertek </td> </tr>";
            }
            echo "</table>";
        ?>
        <nav>
            <a href="index.php">Vissza a főoldalra</a>
            <a href="fogyasztas.php">Fogyasztás</a>
            <a href="viz.php">Víz</a>
        </nav>
    </main>
</body>
</html>
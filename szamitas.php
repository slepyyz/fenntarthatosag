<?php
    if (isset($_POST["kuldes"])) {
        $eredmeny = $_POST["sebesseg"]*$_POST["keresztmetszet"];
        echo "Az átáramló folyadék térfogata: $eredmeny m^3/s";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <table>
        <thead>
            <tr>
                <th>Jméno</th>
                <th>Příjmení</th>
                <th>Věk</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $pripojeni = new mysqli("localhost", "root", "", "databazebobra");

            $vysledek = $pripojeni->query("SELECT * FROM osoba");

            while($radek = $vysledek->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($radek['jmeno']) . "</td>";
                echo "<td>" . htmlspecialchars($radek['prijmeni']) . "</td>";
                echo "<td>" . htmlspecialchars($radek['vek']) . "</td>";
                echo "</tr>";
            }
        ?>
        </tbody>
    </table>

</body>
</html>
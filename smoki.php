<?php
$conn = mysqli_connect("localhost", "root", "", "smoki");
?>

<!DOCTYPE html>
<html lang="pl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smoki</title>
    <link rel="stylesheet" href="styl.css" />
</head>

<body>
    <header>
        <h2>Poznaj smoki!</h2>
    </header>

    <nav>
        <!-- W bloku 1 kod JS do zrobienia -->
        <article id="blok1" onclick="zmianaKoloru1()">Baza</article>
        <article id="blok2" onclick="zmianaKoloru2()">Opisy</article>
        <article id="blok3" onclick="zmianaKoloru3()">Galeria</article>
    </nav>

    <main>
        <!-- Sekcja pierwsza -->
        <section id="sekcja1">
            <h3>Baza Smoków</h3>
            <!-- Zmienić na smoki.php -->
            <form action="smoki.php" method="post">
                <select name="kraj">
                    <!-- Wypełniony select przez skrypt 1 -->
                    <?php
                    $sql = "SELECT DISTINCT pochodzenie FROM smok ORDER BY 'pochodzenie';";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()) {
                        echo "<option>";
                        echo $row["pochodzenie"];
                        echo "</option>";
                    }
                    ?>
                </select>
                <button type="submit">Szukaj</button>
                <!-- <input type="submit" value="Szukaj"> -->
            </form>

            <table>
                <tr>
                    <th>Nazwa</th>
                    <th>Długość</th>
                    <th>Szerokość</th>
                </tr>
                <?php

                $pochodzenie = $_POST["kraj"];

                $sql1 = "SELECT nazwa, dlugosc, szerokosc FROM smok WHERE pochodzenie = '$pochodzenie';";

                $result = $conn->query($sql1);

                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>";
                    echo $row["nazwa"];
                    echo "</td>";
                    echo "<td>";
                    echo $row["dlugosc"];
                    echo "</td>";
                    echo "<td>";
                    echo $row["szerokosc"];
                    echo "</td>";
                    echo "</tr>";
                }

                ?>
            </table>
        </section>
        <!-- Sekcja druga -->
        <section id="sekcja2">
            <h3>Opisy smoków</h3>
            <dl>
                <dt>Smok czerwony</dt>
                <dd>Pochodzi z Chin. Ma 1000 lat. Żywi się mniejszymi zwierzętami. Posiada łuski cenne na rynkach wschodnich do wyrabiania lekarstw. Jest dziki i groźny.</dd>

                <dt>Smok zielony</dt>
                <dd>Pochodzi z Bułgarii. Ma 10000 lat. Żywi się mniejszymi zwierzętami, ale tylko w kolorze zielonym. Jest kosmaty. Z sierści zgubionej przez niego, tka się najdroższe materiały.</dd>

                <dt>Smok niebieski></dt>
                <dd>Pochodzi z Francji. Ma 100 lat. Żywi się owocami morza. Jest natchnieniem dla najlepszych malarzy. Często im pozuje. Smok ten jest przyjacielem ludzi i czasami im pomaga. Jest jednak próżny i nie lubi się przepracowywać.</dd>
            </dl>
        </section>
        <!-- Sekcja trzecia -->
        <section id="sekcja3">
            <h3>Galeria</h3>
            <img src="smok1.JPG" alt="Smok czerwony">
            <img src="smok2.JPG" alt="Smok wielki">
            <img src="smok3.JPG" alt="Skrzydlaty łaciaty">
        </section>
    </main>

    <footer>
        <p>
            Stronę opracował: 00000000000
        </p>
    </footer>
    <script src="script.js"></script>
</body>

</html>

<?php
$conn->close();
?>
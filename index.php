<?php
    $path = "users.csv";
    $ultimo_id = 0;
    if (($file = fopen($path, "r")) !== false) {
        while (($riga = fgetcsv($file, 0, ",", '"', "\\")) !== false) {
            $ultimo_id = (int)$riga[0];
        }
        fclose($file);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>tabella_con_file.csv</title>
</head>
<body>
    <form action="index.php" method="post">
        <h3>INSERISCI I DATI DEL NUOVO UTENTE</h3>
        <label for="nome">Nome: </label>
        <input type="text" name="nome" required>
        <br>
        <label for="cognome">Cognome: </label>
        <input type="text" name="cognome" required>
        <br>
        <label for="email">Email: </label>
        <input type="text" name="email" required>
        <br>
        <label for="data">Data di nascita: </label>
        <input type="text" name="data" required>
        <br>
        <label for="indirizzo">Indirizzo: </label>
        <input type="text" name="indirizzo" required>
        <br>
        <label for="città">Città: </label>
        <input type="text" name="città" required>
        <br>
        <label for="provicia">Provincia: </label>
        <input type="text" name="provincia" required>
        <br><br>
        <input type="submit">
    </form>
    <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $id = $ultimo_id + 1;
            $nome = $_POST["nome"];
            $cognome = $_POST["cognome"];
            $email = $_POST["email"];
            $data = $_POST["data"] ?? "";
            $indirizzo = $_POST["indirizzo"];
            $citta = $_POST["città"];
            $provincia = $_POST["provincia"];
                
            if (($file = fopen($path, "a")) !== false) {
                fputcsv($file, [$id, $nome, $cognome, $email, $data, $indirizzo, $citta, $provincia], ",", '"', "\\");
                fclose($file);
            } else {
                echo "Impossibile aprire il file CSV.</p>";
            }
        }
        $file = fopen($path, "r");
        echo "<table>";
        while (($riga = fgetcsv($file, 0, ",", '"', "\\")) !== false) {
            echo "<tr>";
            foreach ($riga as $campo) {
                echo "<td>" . htmlspecialchars($campo ?? "") . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        fclose($file);
    ?>
</body>
</html>
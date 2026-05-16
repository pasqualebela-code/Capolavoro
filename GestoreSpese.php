<?php
if ($_POST) {
    $con = new mysqli("localhost", "root", "", "Capolavoro_database");

    if (mysqli_connect_errno()) {
        echo("Errore di connessione: " . mysqli_connect_error());
        exit();
    }

    if (isset($_POST['aggiungi_spesa'])) {
        $email = $_POST['email_nascosta'];
        $password = $_POST['password_nascosta'];
        $descrizione = $_POST['descrizione'];
        $importo = $_POST['importo'];

        $inserisci_spesa = "INSERT INTO spese (email_utente, descrizione, importo) VALUES ('$email', '$descrizione', '$importo')";
        $con->query($inserisci_spesa);
        
        $login_corretto = true;
    } 
    else {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $stringa_query = "SELECT nome, cognome FROM utenti WHERE email='$email' AND password='$password'";
        $ris = $con->query($stringa_query);

        if ($ris->num_rows > 0) {
            $login_corretto = true;
        } else {
            $login_corretto = false;
            echo "<h3 style='color:red; text-align:center; font-family:sans-serif;'>Email o Password errate!</h3>";
            // CORRETTO: Rimanda al nome file corretto
            echo "<p style='text-align:center;'><a href='GestoreSpese.php'>Torna al Login</a></p>";
            exit();
        }
    }

    if ($login_corretto) {
        $dati_utente = $con->query("SELECT nome, cognome FROM utenti WHERE email='$email'")->fetch_assoc();
        ?>
        <html>
        <head>
            <title>MONITORAGGIO SPESE - CAPOLAVORO</title>
            <style>
                body { font-family: sans-serif; background-color: #f4f6f9; color: #333; padding: 20px; text-align: center; }
                .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0px 4px 12px rgba(0,0,0,0.1); }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
                th { background-color: #2c3e50; color: white; }
                .totale { font-size: 18px; font-weight: bold; background-color: #ecf0f1; }
                input[type="text"], input[type="number"] { padding: 8px; margin: 5px; border: 1px solid #ccc; border-radius: 4px; }
                .btn { background-color: #27ae60; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>Salvadanaio Digitale 💰</h2>
                <p>Benvenuto, <b><?php echo $dati_utente['nome'] . " " . $dati_utente['cognome']; ?></b></p>
                <hr>

                <h3>Aggiungi una nuova spesa</h3>
                <!-- CORRETTO: action adesso punta a GestoreSpese.php -->
                <form action="GestoreSpese.php" method="post">
                    <input type="hidden" name="email_nascosta" value="<?php echo $email; ?>">
                    <input type="hidden" name="password_nascosta" value="<?php echo $password; ?>">
                    
                    <input type="text" name="descrizione" placeholder="Es. Pizza, Cinema, Libri.." required>
                    <input type="number" step="0.01" name="importo" placeholder="Prezzo (Es. 12.50)" required>
                    <input type="submit" name="aggiungi_spesa" value="Inserisci" class="btn">
                </form>

                <h3>Le tue Spese Recenti</h3>
                <table>
                    <tr>
                        <th>Descrizione</th>
                        <th>Importo Speso</th>
                    </tr>
                    <?php
                    $elenco_spese = $con->query("SELECT descrizione, importo FROM spese WHERE email_utente='$email'");
                    $totale_complessivo = 0;

                    if ($elenco_spese->num_rows > 0) {
                        foreach ($elenco_spese as $spesa) {
                            echo "<tr>";
                            echo "<td>" . $spesa['descrizione'] . "</td>";
                            echo "<td>€ " . number_format($spesa['importo'], 2) . "</td>";
                            echo "</tr>";
                            $totale_complessivo += $spesa['importo'];
                        }
                    } else {
                        echo "<tr><td colspan='2' style='text-align:center;'>Nessuna spesa registrata. Ottimo risparmio!</td></tr>";
                    }
                    ?>
                    <tr class="totale">
                        <td>TOTALE SPESO:</td>
                        <td style="color: #c0392b;">€ <?php echo number_format($totale_complessivo, 2); ?></td>
                    </tr>
                </table>
                <br>
                <!-- CORRETTO: Il Logout ora torna al file corretto -->
                <a href="GestoreSpese.php" style="color: #e74c3c; text-decoration: none; font-weight: bold;">Effettua il Logout</a>
            </div>
        </body>
        </html>
        <?php
    }
    $con->close();
} else {
?>
<html>
<head>
    <title>ACCEDI - SALVADANAIO</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f6f9; padding-top: 100px; }
        table { border: 1px solid #ccc; border-collapse: collapse; background: white; margin: auto; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); border-radius: 8px; }
        th { background-color: #2980b9; color: white; padding: 15px; font-size: 20px; border-top-left-radius: 7px; border-top-right-radius: 7px; }
        td { padding: 15px; text-align: center; }
        input[type="email"], input[type="password"] { padding: 8px; width: 200px; border: 1px solid #ccc; border-radius: 4px; }
        input[type="submit"] { background: #2980b9; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        a { color: #2980b9; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

    <form action="GestoreSpese.php" method="post">
        <table>
         <tr>
             <th colspan="2">Login - Gestione Spese</th>
         </tr>
         <tr>
             <td>Email</td>
             <td><input type="email" name="email" placeholder="La tua email.." required></td>
         </tr>
         <tr>
             <td>Password</td>
             <td><input type="password" name="password" placeholder="La tua password.." required></td>
         </tr>
         <tr>
             <td colspan="2"><input type="submit" value="Accedi"></td>
         </tr>
         <tr>
             <td colspan="2"><a href="registro_spese_registrazione.php">Crea un account vuoto</a></td>
         </tr>
        </table>
    </form>

</body>
</html>
<?php
}
?>
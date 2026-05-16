<?php
if($_POST){
    $nome = $_POST['nome'];
    $cognome = $_POST['cognome'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $con = new mysqli("localhost", "root", "", "Capolavoro_database");
    if(mysqli_connect_errno()){
        echo("Errore di connessione: " . mysqli_connect_error());
        exit();
    }

    // Controllo duplicati
    $verifica_email = "SELECT id FROM utenti WHERE email='$email'";
    $verifica = $con->query($verifica_email);

    if($verifica->num_rows > 0){
        echo "<h3 style='color:red; text-align:center; font-family:sans-serif;'>Errore: Email già registrata!</h3>";
        // CORRETTO: Adesso punta esattamente a questo file
        echo "<p style='text-align:center;'><a href='registro_spese_registrazione.php'>Riprova</a></p>";
        exit();
    }

    // Inserimento
    $stringa_query = "INSERT INTO utenti (nome, cognome, email, password) VALUES ('$nome','$cognome','$email','$password')";
    $con->query($stringa_query);

    $con->close();
    
    echo "<h3 style='color:green; text-align:center; font-family:sans-serif;'>Account creato correttamente!</h3>";
    // CORRETTO: Adesso punta a GestoreSpese.php con le maiuscole corrette
    echo "<p style='text-align:center;'><a href='GestoreSpese.php'>Vai al Login per testarlo</a></p>";

} else {
?>
<html>
<head>
 <title>REGISTRAZIONE - GESTORE SPESE</title>
 <style>
    body { font-family: sans-serif; background-color: #f4f6f9; padding-top: 100px; }
    table { border: 1px solid #ccc; border-collapse: collapse; background: white; margin: auto; box-shadow: 0px 4px 10px rgba(0,0,0,0.1); border-radius: 8px; }
    th { background-color: #27ae60; color: white; padding: 15px; font-size: 20px; border-top-left-radius: 7px; border-top-right-radius: 7px; }
    td { padding: 12px; text-align: center; }
    input[type="text"], input[type="email"], input[type="password"] { padding: 8px; width: 200px; border: 1px solid #ccc; border-radius: 4px; }
    input[type="submit"] { background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
    a { color: #27ae60; text-decoration: none; font-weight: bold; }
 </style>
</head>
<body>

 <form action="registro_spese_registrazione.php" method="post">
    <table>
     <tr>
         <th colspan="2">Registrazione Nuovo Utente</th>
     </tr>
     <tr>
         <td>Nome</td>
         <td><input type="text" name="nome" placeholder="Nome" required></td>
     </tr>
     <tr>
         <td>Cognome</td>
         <td><input type="text" name="cognome" placeholder="Cognome" required></td>
     </tr>
     <tr>
         <td>Email</td>
         <td><input type="email" name="email" placeholder="Email" required></td>
     </tr>
     <tr>
         <td>Password</td>
         <td><input type="password" name="password" placeholder="Password" required></td>
     </tr>
     <tr>
         <td colspan="2"><input type="submit" value="Crea Account"></td>
     </tr>
     <tr>
         <!-- CORRETTO: Nome file con maiuscole corrette -->
         <td colspan="2"><a href="GestoreSpese.php">Accedi se sei già registrato</a></td>
     </tr>
    </table>
</form>

</body>
</html>
<?php
}
?>
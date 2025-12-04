<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration page</title>
</head>
<body>
    <h1>Registratie</h1>
    <form method="POST">
        <input type="text" name="naam" placeholder="Schrijf uw volledige naam" required>
        <input type="email" name="email" placeholder="Uw email adres" required>
        <input type="password" name="wachtwoord" placeholder="wachtwoord" required>
        <input type="password" name="conformWachtwoord" placeholder="Herhaal uw wachtwoord" required>

        <button type="submit">Registreer</button>


    </form>
</body>
</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="login.php" method="post" onsubmit="return validar();">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <br>
        <button type="submit">Login</button>
        <button type="button" onclick="window.location.href='registro.php'">Create account</button>
    </form>

    <script>
        function validar() {
            let username = document.getElementById('username').value;
            let password = document.getElementById('password').value;
            if (username === '' || password === '') {
                alert('Both fields are required.');
                return false;
            }
            return true;
        }
    </script>
</body>

</html>
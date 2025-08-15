<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        form{
            width: 40%;
        }

        fieldset{
            display: block;

            
        }
    </style>
</head>
<body>
    <form action="admin.php" method="post">
        <fieldset>
            <legend>Login</legend>
            <label for="user">User:</label>
            <input type="text" id="user" name="user">
            <label for="pass">Pass:</label>
            <input type="password" id="pass" name="pass">
            <button type="submit">Go</button>
        </fieldset>
    </form>
</body>
</html>
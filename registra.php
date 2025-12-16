<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <input type="hidden" name="type" value="register">

        <label for="username">Username:</label><br>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <label for="email">Email:</label><br>
        <input type="text" id="email" name="email" required><br><br>

        <button type="submit">Registrati</button>
    </form>

    <script>
        async function hashPassword() {
            const pwdField = document.getElementById("password");
            const text = pwdField.value;

            const encoder = new TextEncoder();
            const data = encoder.encode(text);

            const hashBuffer = await crypto.subtle.digest("SHA-256", data);

            // Converti ArrayBuffer → stringa esadecimale
            const hashArray = Array.from(new Uint8Array(hashBuffer));
            const hashHex = hashArray.map(b => b.toString(16).padStart(2, "0")).join("");

            pwdField.value = hashHex;
        }

        document.querySelector("form").addEventListener("submit", async (e) => {
            e.preventDefault();
            await hashPassword();
            e.target.submit();
        });
    </script>
</body>
</html>
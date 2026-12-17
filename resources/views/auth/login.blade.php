<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ProjectCV</title>
</head>
<body>
    <h1>Halaman Login</h1>

    <form method="POST" action="/login">
        @csrf
        <div>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" placeholder="nama@email.com">
        </div>

        <div>
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password">
        </div>

        <div>
            <label for="role">Masuk sebagai Role</label><br>
            <select id="role" name="role">
                <option value="super_admin">Super Administrator</option>
                <option value="registered_user">Registered User</option>
                <option value="public_visitor">Public Visitor (Tautan Publik)</option>
            </select>
        </div>

        <button type="submit">Masuk</button>
    </form>
</body>
</html>

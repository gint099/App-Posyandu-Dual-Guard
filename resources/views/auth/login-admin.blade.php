<h2>Login Admin Kelurahan</h2>
<form action="/login/admin" method="POST">
    @csrf
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Masuk Admin</button>
</form>

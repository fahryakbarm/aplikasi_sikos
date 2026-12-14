<h2>Login SIKOS</h2>

@error('email') <p style="color:red">{{ $message }}</p> @enderror

<form method="POST" action="/login">
    @csrf
    <p><input type="email" name="email" placeholder="Email" required></p>
    <p><input type="password" name="password" placeholder="Kata sandi" required></p>
    <button type="submit">Masuk</button>
</form>
<h2>Login {{ $role }}</h2>
@if(session('error')) <p>{{ session('error') }}</p> @endif
<form method="POST" action="{{ route('login.post') }}">
    @csrf
    <input type="hidden" name="role" value="{{ $role }}">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
<a href="{{ route('home') }}">Kembali</a>

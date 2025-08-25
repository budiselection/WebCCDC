<form method="POST" action="{{ route('register') }}">
    @csrf
    <input name="name"      placeholder="Nama" required>
    <input name="username"  placeholder="Username" required>
    <input name="email"     type="email" placeholder="Email" required>
    <input name="password"  type="password" placeholder="Password" required>
    <input name="password_confirmation" type="password" placeholder="Konfirmasi" required>
    <input name="nim"       placeholder="NIM (opsional)">
    <select name="gender" required>
        <option value="">--Gender--</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select>
    <input name="no_hp"     placeholder="No HP" required>
    <select name="role" required>
        <option value="">--Role--</option>
        <option>Mahasiswa</option>
        <option>Alumni</option>
        <option>Umum</option>
    </select>
    <button type="submit">Register</button>
</form>
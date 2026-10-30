<!DOCTYPE html>
<html>
<head>
  <title>Tambah Menu</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <header>
    <h1>Buku Menu Restoran</h1>
    <nav>
      <a href="/menu">Daftar Menu</a>
      <a href="/menu/tambah">Tambah Menu</a>
    </nav>
  </header>

  <main>
    <h2>Tambah Menu Baru</h2>

    <form method="POST" action="/menu">

      <label>Nama Menu</label>
      <input type="text" name="nama_menu">

      <label>Deskripsi</label>
      <textarea name="deskripsi"></textarea>

      <label>Harga</label>
      <input type="text" name="harga">

      <label>Halal</label>
      <div>
        <input type="radio" name="halal" value="Halal"> Halal
        <input type="radio" name="halal" value="Non-Halal"> Non-Halal
      </div>

      <label>Alergen</label>
      <input type="text" name="alergen">

      <button type="submit">Simpan</button>
    </form>

    <a href="/menu">&laquo; Kembali ke Daftar Menu</a>
  </main>

  <footer>
    Nama: M. RAFI SHOFIYULLAH <br>
    NIM: 102022500374 <br>
    Modul: Buku Menu (Versi Laravel)
  </footer>

</body>
</html>
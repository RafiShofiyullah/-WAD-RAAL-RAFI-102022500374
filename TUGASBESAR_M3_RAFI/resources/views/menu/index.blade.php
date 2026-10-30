<!DOCTYPE html>
<html>
<head>
  <title>Buku Menu</title>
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
    <h2>Daftar Menu</h2>
    <p>Ini adalah daftar menu makanan dan minuman</p>

    <table border="1">
      <tr>
        <th>No</th>
        <th>Nama Menu</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>Halal</th>
        <th>Alergen</th>
        <th>Aksi</th>
      </tr>

      @foreach ($menus as $index => $menu)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $menu->nama_menu }}</td>
        <td>{{ $menu->deskripsi }}</td>
        <td>{{ $menu->harga }}</td>
        <td>{{ $menu->halal }}</td>
        <td>{{ $menu->alergen }}</td>
        <td>
          <form action="{{ url('/menu/'.$menu->id) }}" method="POST" style="display:inline;"
                onsubmit="return confirm('Yakin mau hapus menu ini?');">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
          </form>
        </td>
      </tr>
      @endforeach

    </table>
  </main>

  <footer>
    Nama: M. RAFI SHOFIYULLAH <br>
    NIM: 102022500374 <br>
    Modul: Buku Menu
  </footer>

</body>
</html>
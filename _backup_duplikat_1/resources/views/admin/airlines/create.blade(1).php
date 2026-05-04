<form action="{{ route('airlines.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="text" name="name" placeholder="Nama Maskapai (Citilink)">
    <input type="text" name="code" placeholder="Kode (QG)">
    <input type="file" name="logo">
    <button type="submit">Simpan</button>
</form>
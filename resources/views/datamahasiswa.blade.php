@extends ('layouts.backend')

@section ('content')

<div class="container align-center mt-4 mb-4 text-center"> 
    <h3>Data Mahasiswa</h3>
</div>
<a href="/tambahmahasiswa" type="button" class="btn-solid theme-success">Tambah</a>

@if (session('success'))
<div class="alert theme-success" role="alert">
  <p>{{ session('success') }}</p>
</div>
@endif

<div class="border rounded overflow-hidden">
  <table class="table table-striped mb-0">
     <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">NIM</th>
      <th scope="col">Prodi</th>
        <th scope="col">Email</th>
        <th scope="col">No.Hp</th>
        <th scope="col">Foto</th>
        <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php $no = 1 ?>
    @foreach ($datas as $data)
    <tr>
      <td>{{$no++}}</td>
      <td>{{$data->nama}}</td>
      <td>{{$data->nim}}</td>
      <td>{{$data->prodi}}</td>
      <td>{{$data->email}}</td>
      <td>{{$data->nohp}}</td>
      <td>{{$data->foto}}</td>
      <td>
        <a href="/tampildata/{{ $data->id }}" type="button" class="btn-solid theme-primary">Edit</a>
       
        <a href="/hapusdata/{{ $data->id }}" type="button" class="btn-solid theme-danger" onclick="return confirm('Yakin?')">Hapus</a>

    </td>

    </tr>
    @endforeach
  </tbody>
  </table>
</div>

@endsection 
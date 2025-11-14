@extends('layouts.app')

@section('content')

<a href="{{ route('fruits.create') }}" class="btn btn-primary mb-3">+ Tambah Buah</a> 

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Buah</th> 
            <th>Foto</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fruits as $fruit) 
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $fruit->nama_buah }}</td> 
            <td>
                @if($fruit->foto) 
                    <img src="{{ asset('storage/'.$fruit->foto) }}" width="80"> 
                @else
                    <small class="text-muted">Tidak ada</small>
                @endif
            </td>
            <td>Rp {{ number_format($fruit->harga, 0, ',', '.') }}</td> 
            <td>
                <a href="{{ route('fruits.edit', $fruit->id) }}" class="btn btn-warning btn-sm">Edit</a> 
                <form action="{{ route('fruits.destroy', $fruit->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')"> 
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
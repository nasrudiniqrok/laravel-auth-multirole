@extends('layouts.mantis')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Detail Bagian {{$bagian->nama}}</h4>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pegawai</th>
                    <th>Email</th>
                    <th>Jenis Kelamin</th>
                </tr>
                </thead>
                <tbody>
                    @foreach ($bagian->pegawai as $index => $item)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>{{$item->nama_pegawai}}</td>
                        <td>{{$item->user->email}}</td>
                        <td>{{$item->jenis_kelamin}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
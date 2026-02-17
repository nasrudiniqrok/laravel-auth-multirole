@extends('layouts.mantis')
@section('content')
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Data bagian</h4>
        </div>
        <div class="card-body">
            <table class="table">
                <thead>
                    <th>No</th>
                    <th>Bagian</th>
                    <th>Opsi</th>
                </thead>
                <tbody>
                    @foreach ($bagian as $item)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$item->nama_bagian}}</td>
                            <td>
                                <a href="{{route('bagian.show', $item->id)}}">Detail</a>
                                <a href="{{ route('bagian.destroy', $item->id) }}" class="btn text-danger" data-confirm-delete="true">Hapus Data</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
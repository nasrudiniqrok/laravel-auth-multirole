@extends('layouts.mantis')
@section('content')
    <div class="card">
        <div class="card-header">
            <h class="card-title">Data Users</h>
        </div>
        <div class="card-body">
            <table class="table table-sm" id="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $item)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{$item->nama}}</td>
                            <td>{{$item->email}}</td>
                            <td>{{$item->role?->role_name}}</td>
                            <td>
                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#roleModal{{$item->id}}">
                                Ganti Role
                              </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- Modal -->
    @foreach ($users as $item)
    <div class="modal fade" id="roleModal{{$item->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Ganti Role</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h4 class="my-2 text-center text-secondary">Mengganti Role dapat merubah hak akses user, klik Ganti Role untuk melanjutkan</h4>
                <form action="{{route('users.update-role')}}" method="post">
                    @csrf
                    <input type="hidden" name="user_id" 
                    value="{{$item->id}}">
                    <div>
                        <label for="role_id">Tentukan Role Akses</label>
                        <select name="role_id" id="role_id" class="form-control">
                            <option value="">Pilih Role</option>
                            @foreach ($roles as $role)
                                <option value="{{$role->id}}">{{$role->role_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        {{-- <button type="button" class="btn btn-secondary mt-2" data-bs-dismiss="modal">Kembali</button> --}}
                        <button type="submit" class="btn btn-primary mt-2 w-100">Ganti Role</button>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
    @endforeach

@endsection
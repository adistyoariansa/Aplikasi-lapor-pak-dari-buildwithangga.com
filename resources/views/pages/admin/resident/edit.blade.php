@extends('layouts.admin')

@section('title', 'Edit Data Masyarakat')


@section('content')

<a href="{{route('admin.resident.index')}}" class="btn btn-danger mb-3">Kembali</a>



<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit data</h6>
    </div>
    <div class="card-body">
        <form action="{{route('admin.resident.update', $resident->id)}}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" value="{{ $resident->id }}">

            <div class="form-group">
                <label for="name">name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                       name="name" autocomplete="off" value="{{old('name', $resident->user->name)}}">
                @error('name')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">email</label>
                <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email" autocomplete="off" value="{{old('email', $resident->user->email)}}"readonly>
                @error('email')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="off">
                @error('password')
                <div class="invalid-feedback">
                    {{$message}}
                </div>
                @enderror
            </div>

            <div class="form-group">
                <label for="avatar">foto profil</label>
                <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="avatar" name="avatar" autocomplete="off">
                @error('avatar')
                <div class="invalid-feedback">
                    {{$message}}
                </div>

                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection
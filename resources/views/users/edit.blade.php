@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit User</h2>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
        </div>

        <div class="mb-3">
            <label>Hobi</label>
            <div id="hobby-wrapper">
                @foreach ($user->hobbies as $hobby)
                <input type="text" name="hobbies[]" class="form-control mb-2" value="{{ $hobby->hobby }}">
                @endforeach
            </div>
            <button type="button" class="btn btn-sm btn-secondary" onclick="addHobby()">+ Tambah Hobi</button>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
    function addHobby() {
        let wrapper = document.getElementById('hobby-wrapper');
        let input = document.createElement('input');
        input.type = 'text';
        input.name = 'hobbies[]';
        input.className = 'form-control mb-2';
        input.placeholder = 'Masukkan hobi';
        wrapper.appendChild(input);
    }
</script>
@endsection
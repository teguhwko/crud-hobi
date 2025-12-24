@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Tambah User</h2>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Hobi</label>
            <div id="hobby-wrapper">
                <input type="text" name="hobbies[]" class="form-control mb-2" placeholder="Masukkan hobi" required>
            </div>
            <button type="button" class="btn btn-sm btn-secondary" onclick="addHobby()">+ Tambah Hobi</button>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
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
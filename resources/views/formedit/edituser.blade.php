<x-home-layout page_title="Edit User">
    <form action="{{ route('update.user', $data->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-groub">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ @old('nama') }}">
            @error('nama')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-groub">
            <label>email</label>
            <input type="email" name="email" class="form-control" value="{{ @old('email') }}">
            @error('email')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-groub">
            <label>Label</label>
            <select name="level" class="form-control">
                <option value="admin" {{ $data->level == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="staff" {{ $data->level == 'staff' ? 'selected' : '' }}>Staff</option>
            </select>
            @error('label')
                <small class="form-text text-danger">{{ $message }}</small>
            @enderror
        </div>
        <a href="{{ route('user') }}" class="btn btn-secondary">Close</a>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

</x-home-layout>

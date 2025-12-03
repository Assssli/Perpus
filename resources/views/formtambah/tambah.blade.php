<x-home-layout page_title="Tambah User" title="Tambah User">
    <form action="{{ route('user.store') }}" method="POST">
      @csrf
  <div class="form-group">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" class="form-control"  value="{{@old('nama')}}"  >
    @error('nama')
    <small class="form-text text-danger">{{$message}}</small>
      
    @enderror
  </div>
  <div class="form-group">
    <label ">Email address</label>
    <input type="email" name="email" class="form-control"  value="{{@old('email')}}" aria-describedby="emailHelp">
    @error('email')
    <small class="form-text text-danger">{{$message}}</small>
      
    @enderror
  </div>
  <div class="form-group">
    <label >Password</label>
    <input type="text" name="password" class="form-control"  value="{{@old('password')}}">
      @error('password')
    <small class="form-text text-danger">{{$message}}</small>
      
    @enderror
    
  
  </div>
  <div class="form-group">
    <label>Level</label>
    <select name="level" class="form-control">
        <option value="">-- Pilih Level --</option>
        <option value="admin" {{ old('level') == 'admin' ? 'selected' : '' }}>Admin</option>
        <option value="staff" {{ old('level') == 'staff' ? 'selected' : '' }}>Staff</option>
        
    </select>

    @error('level')
        <small class="form-text text-danger">{{ $message }}</small>
    @enderror
</div>

  <div>
  <a href="{{ route('user') }}" class="btn btn-secondary">Close</a>
  <button type="submit" class="btn btn-primary" >Submit</button>
    </div>
</form>
</x-home-layout>

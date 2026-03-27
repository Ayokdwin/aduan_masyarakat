@extends('admin.layout.app')
@section('title','Edit Masyarakat')
@section('content')
<style>
    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus,
    textarea:-webkit-autofill,
    textarea:-webkit-sutofill:hover,
    textarea:-webkit-sutofill:focus,
    select:-webkit-autofill,
    select:-webkit-autofill:hover,
    select:-webkit-autofill:focus{
        -webkit-text-fill-color: black;
        -webkit-box-shadow:0 0 0 30px black inset !important;
    }

</style>

<section class="content mt-5">
    <div class="card ">
        @foreach ( $user as $row )
        <form>
            <fieldset disabled>
              <legend>Edit Level</legend>
              <div class="mb-3">
                <label for="disabledTextInput" class="form-label">nama</label>
                <input type="text" id="disabledTextInput" class="form-control" placeholder="{{ $row->name }}">
              </div>
            </fieldset>
          </form>
        @endforeach
        <div class="card-body">
            <div class="container-fluid ">
                <form action="/admin/update_petugas/{{ $id_user }}"  method="post">
                    @csrf
                    <div class="form-floating my-3">
                        <label for="floatingTextarea">Ubah Level</label>
                        <select name="level" id="" class="form-control">
                            <option value="administrator">Administrator</option>
                            <option value="masyarakat">Masyarakat</option>
                        </select>
                      </div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                  </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

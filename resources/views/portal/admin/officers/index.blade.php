@extends('layouts.portal')

@section('title', 'Tourists - TAMS')
    
@section('main-content')
    @section('page-title')
        <div class="page-title d-flex align-items-center">
            <i class='bx bxs-user-circle icon'></i>
            <h5>Tourism Officer</h5>
        </div>
    @endsection
    
    <div class="d-flex align-items-center justify-content-end">
        <div>
            <button class="btn-add" data-bs-toggle="modal" data-bs-target="#exampleModal">
                <i class='bx bxs-user-plus'></i>
                Add Officer
            </button>
        </div>
    </div>

    <div class="row">
        <div class="card table-card">
            <div class="card-body">
                <table class="table page-table" style="width: 100%">
                    <thead>
                        <th>Action</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Contact No.</th>
                        <th>Municipality</th>
                    </thead>
                    <tbody>
                        @foreach ($officers as $officer)
                            <tr>
                                <td></td>
                                <td>{{ $officer->name }}</td>
                                <td>{{ $officer->email }}</td>
                                <td>{{ $officer->contact_no }}</td>
                                <td>{{ $officer->municipality }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <div class="modal-title" id="exampleModalLabel">
                <i class='bx bxs-user-plus'></i>
                Add Officer
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('add.officers') }}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <label for="">Name</label>
                        <input type="text" class="form-control form-auth @error('name') is-invalid @enderror" name="name" placeholder="" value="{{ old('name') }}" required autocomplete="name" autofocus>
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-row">
                        <label for="">Email</label>
                        <input type="text" class="form-control form-auth @error('email') is-invalid @enderror" name="email" placeholder="" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="form-row row">
                        <div class="col-xl-6">
                            <label for="">Password</label>
                            <input type="password" class="form-control form-auth @error('password') is-invalid @enderror" name="password" placeholder="" required autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-xl-6">
                            <label for="">Confirm Password</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" placeholder="" required autocomplete="new-password">
                        </div>
                    </div>
                    <div class="form-row row">
                        <div class="col-xl-6">
                            <label for="">Contact No</label>
                            <input type="text" class="form-control form-auth" name="contact_no" placeholder="" value="{{ old('contact_no') }}" required autocomplete="cnumber">
                        </div>
                        <div class="col-xl-6">
                            <label for="">Municipality</label>
                            <select name="municipality" class="form-control form-select" id="">
                                <option value="">Select a municipality</option>
                                <option value="Barcelona">Barcelona</option>
                                <option value="Bulan">Bulan</option>
                                <option value="Bulusan">Bulusan</option>
                                <option value="Casiguran">Casiguran</option>
                                <option value="Castilla">Castilla</option>
                                <option value="Donsol">Donsol</option>
                                <option value="Gubat">Gubat</option>
                                <option value="Irosin">Irosin</option>
                                <option value="Juban">Juban</option>
                                <option value="Magallanes">Magallanes</option>
                                <option value="Matnog">Matnog</option>
                                <option value="Pilar">Pilar</option>
                                <option value="Prieto Diaz">Prieto Diaz</option>
                                <option value="Santa Magdalena">Santa Magdalena</option>
                                <option value="Sorsogon City">Sorsogon City</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-save">
                        <i class='bx bxs-save'></i>
                        Save
                    </button>
                </div>
            </form>
        </div>
        </div>
    </div>
@endsection
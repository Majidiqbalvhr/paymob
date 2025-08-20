@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <div class="page-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-6">
                    <div class="card ">
                        <form method="POST" action="{{ route('admin.agent.profile.update') }}" novalidate=""
                              enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
{{--                                display validations errors--}}
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="text-center">
                                    <img
                                        class="img-thumbnail rounded-circle avatar-xl mx-auto my-2 img-fluid text-center"
                                        src="{{ !empty($userData->profile_image) ? url('upload/user_images/' . $userData->profile_image) : url('upload/no_image.jpg') }}"
                                        alt="Failed to load">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Name</label>
                                    <input value="{{$userData->name}}" type="text" name="name" class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter name">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Email address</label>
                                    <input value="{{$userData->email}}" type="email" name="email" class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter email">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Phone Number</label>
                                    <input value="{{$userData->phone_number}}" type="text" name="phone_number"
                                           class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter phone number">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Shop/Company Name</label>
                                    <input value="{{$userData->shop_company_name}}" type="text" name="shop_company_name"
                                           class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter shop/company name">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Shop/Company Address</label>
                                    <input value="{{$userData->shop_company_address}}" type="text"
                                           name="shop_company_address"
                                           class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter shop/company address">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Codice Fiscal</label>
                                    <input value="{{$userData->codice_fiscal}}" type="text" name="codice_fiscal"
                                           class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter codice fiscal">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Piva Number</label>
                                    <input value="{{$userData->piva_number}}" type="text" name="piva_number"
                                           class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter piva number">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">PEC ID</label>
                                    <input value="{{$userData->pec_id}}" type="text" name="pec_id"
                                           class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter pec id">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Codice Univoco</label>
                                    <input value="{{$userData->codice_univoco}}" type="text" name="codice_univoco"
                                           class="form-control"
                                           id="exampleInputEmail1"
                                           aria-describedby="emailHelp" placeholder="Enter codice univoco">
                                </div>
                    
                                <input type="hidden" value="{{ $userData->id }}" name="user_id">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                        <!-- end card -->
                    </div>
                </div>

            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function () {
                $('#select-img').change(function (e) {
                    var reader = new FileReader();
                    reader.onload = function (e) {
                        $('#show-img').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(e.target.files['0']);
                });
            });
        </script>

@endsection

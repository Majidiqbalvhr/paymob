@extends('admin.admin_master')
@section('admin')
    <div class="page-content">
        <div class="container-fluid">


            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="card text-center">
                        <img class="img-thumbnail rounded-circle avatar-xl mx-auto my-2 img-fluid"
                            src="{{ !empty($adminData->profile_image) ? url('upload/admin_images/' . $adminData->profile_image) : url('upload/no_image.jpg') }}"
                            alt="Failed to load">

                        <div class="card-body">
                            <h4 class="card-title">Name : {{ $adminData->name }}</h4>
                            <hr>
                            <h4 class="card-title">Username : {{ $adminData->username }}</h4>
                            <hr>
                            <h4 class="card-title">Email : {{ $adminData->email }}</h4>
                            <hr>
                            <div class="d-grid">
                                {{-- <a type="button" href="{{ route('edit.profile') }}"
                                    class="btn btn-primary waves-effect waves-light">
                                    Edit <i class=" ri-pencil-fill align-middle ms-2"></i>
                                </a> --}}
                                <a type="button" href="{{ route('admin.dashboard') }}"
                                    class="btn my-3 btn-primary waves-effect waves-light">
                                    All Users <i class=" ri-pencil-fill align-middle ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


        </div>
    </div>
@endsection

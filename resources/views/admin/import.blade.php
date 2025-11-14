@extends('layout.admin')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4"><span class="text-muted fw-light"></span>Import Fichier</h4>

    <!-- Basic Layout & Basic with Icons -->
    <div class="row">
      <!-- Basic Layout -->
        <div class="col-xxl">
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center justify-content-between"></div>
                <div class="card-body">
                    {{-- import option --}}
                    <form action="{{ route('import.option') }}" method="post" enctype="multipart/form-data">
                    @csrf
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-name">Option</label>
                            <div class="col-sm-10 d-flex">
                                <input type="file" class="form-control" name="option"  accept=".csv" />
                                <button type="submit" class="btn btn-primary ms-2 ">Valider</button>
                            </div>
                        </div>
                    </form>

                    {{-- import espace --}}
                    <form action="{{ route('import.espace') }}" method="post" enctype="multipart/form-data" >
                        @csrf
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-name">Espace</label>
                            <div class="col-sm-10 d-flex">
                                <input type="file" class="form-control" name="espace"  accept=".csv"/>
                                <button type="submit" class="btn btn-primary ms-2 ">Valider</button>
                            </div>
                        </div>
                    </form>

                    {{-- import reservation --}}

                    <form action="{{ route('import.reservation') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-name">Reservation</label>
                            <div class="col-sm-10 d-flex">
                                <input type="file" class="form-control" name="reservation"  accept=".csv"/>
                                <button type="submit" class="btn btn-primary ms-2 ">Valider</button>
                            </div>
                        </div>
                    </form>

                    {{-- import payement --}}

                    <form action="{{ route('import.payement') }}" method="post" enctype="multipart/form-data" >
                        @csrf
                        <div class="row mb-3">
                            <label class="col-sm-2 col-form-label" for="basic-default-name">Payement</label>
                            <div class="col-sm-10 d-flex">
                                <input type="file" class="form-control" name="payement" accept=".csv" />
                                <button type="submit" class="btn btn-primary ms-2 ">Valider</button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

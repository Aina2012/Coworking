@extends('layout.client')
@section('content')
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
      <h4 class="py-3 mb-4"><span class="text-muted fw-light"></span>Insertion Payement</h4>

      <!-- Basic Layout & Basic with Icons -->
      <div class="row">
        <!-- Basic Layout -->
        <div class="col-xxl">
          <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
            </div>
            <div class="card-body">

              <form action="{{ route('insert.payement',['id_reservation'=>$id_reservation])  }}" action="get">
                @csrf
                <g> <h5 style="text-align:center"></h5></g>
                @foreach ($reservation as $res )
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Refence reservation </label>
                    <div class="col-sm-10">{{ $res->reference_reservation  }}</div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Date :</label>
                    <div class="col-sm-10">{{ $res->date_reservation   }}</div>
                </div>

                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">heure debut :</label>
                    <div class="col-sm-10">{{ $res->heure_debut   }}</div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">duree :</label>
                    <div class="col-sm-10">{{ $res->duree   }}</div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">espace</label>
                    <div class="col-sm-10">{{ $res->espace   }}</div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">option :</label>
                    <div class="col-sm-10">{{ $res->options   }}</div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">montant :</label>
                    <div class="col-sm-10">{{ $res->montant   }} Ar</div>
                </div>
                @endforeach



                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label" for="basic-default-company">Reference</label>
                  <div class="col-sm-10">
                    <input type="text" name="reference" class="form-control" placeholder="Entrer la reference de payement">
                  </div>
                </div>


                <div class="row justify-content-center"> <!-- Change justify-content-start en justify-content-center -->
                    <div class="col-sm-10 text-center"> <!-- Ajoute text-center pour assurer l'alignement -->
                        <button type="submit" class="btn btn-primary col-12 mt-2" data-bs-toggle="modal">Valider</button>
                    </div>
                </div>
              </form>
            </div>
          </div>
        </div>

@endsection

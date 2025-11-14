@extends('layout.client')
@section('content')
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
      <h4 class="py-3 mb-4"><span class="text-muted fw-light"></span>Insertion Reservation</h4>

      <!-- Basic Layout & Basic with Icons -->
      <div class="row">
        <!-- Basic Layout -->
        <div class="col-xxl">
          <div class="card mb-4">
            <div class="card-header d-flex align-items-center justify-content-between">
            </div>
            <div class="card-body">

              <form action="{{ route('insert_reservation',['id_espace'=>$id_espace, 'date'=>$date] ) }} " method="post">
                @csrf

                <g> <h5 style="text-align:center">{{ $espace->nom ?? 'Espace inconnu' }}</h5></g>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-name">Date</label>
                    <div class="col-sm-10">{{ $date }}</div>
                  </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label" for="basic-default-name">Heure</label>
                  <div class="col-sm-10">
                    <select name="heure_debut" class="form-select  @error('heure_debut') is-invalid @enderror"  value="{{ old('heure_debut') }}">
                        <option value="0">Entrer l'heure de reservation</option>
                            @for ($i=8;$i<=18;$i++)
                            <option value="{{$i}}">{{$i}}heure</option>
                            @endfor

                    </select>
                    @error('heure_debut')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>

                <div class="row mb-3">
                  <label class="col-sm-2 col-form-label" for="basic-default-company">Duree</label>
                  <div class="col-sm-10">
                    <select name="duree" class="form-select">
                        <option value="0">Entrer votre duree de reservation</option>
                            @for ($i=1;$i<=4;$i++)
                            <option value="{{$i}}">{{$i}}heure</option>
                            @endfor
                    </select>
                  </div>
                </div>
                <div class="row mb-3">
                    <label class="col-sm-2 col-form-label" for="basic-default-company">Client</label>
                    <div class="col-sm-10">

                      <select name="client" class="form-select">
                          <option value="{{ $id_client->id_client }}" >{{ $id_client->numero}}</option>
                          @foreach ($client as $cli)
                          <option value="{{ $cli->id_client }}">{{ $cli->numero }}</option>
                          @endforeach

                      </select>
                    </div>
                  </div>
                <div class="form-check">
                    @foreach ($options as $op)
                    <div class="checkbox">
                        <label for="checkbox1" class="form-check-label ">
                            <input type="checkbox" name="options[]" value="{{ $op->id_options}}" class="form-check-input">{{$op->option}}
                        </label>
                    </div>
                    @endforeach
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

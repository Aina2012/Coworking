@extends('layout.client')
@section('content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <!-- Bootstrap Table with Header - Dark -->
            <div class="card">
                <h4 class="col-sm-10 text-center">Liste mes reservation  </h4>
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Heure debut</th>
                                <th>Heure fin</th>
                                <th>Espace</th>
                                <th>Options</th>
                                <th>Duree</th>
                                <th>montant</th>
                                <th>status</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach($mes_re as $res)
                            <tr >
                                <td>{{ $res->date_reservation ?? 'N/A' }}</td>
                                <td>{{ $res->heure_debut }}:00</td>
                                <td>{{ $res->heure_fin }}:00</td>
                                <td>{{ $res->espace }}</td>
                                <td>{{ $res->options }}</td>
                                <td>{{ $res->duree }}</td>
                                <td>{{ $res->montant }} Ar</td>
                                <td>{{ $res->statut }}</td>
                                <td>
                                    @if($res->statut=='a payer')
                                    <a href="{{ route('payement', ['id_reservation'=>$res->id_reservation]) }}">
                                        <button id="showToastPlacement" class="btn btn-primary d-block">paye</button>
                                    </a>

                                    @else

                                    @endif
                                </td>
                                <td>
                                    @if($res->statut=='a payer')
                                    <a href="{{ route('annul.reservation',['id_reservation'=>$res->id_reservation]) }}">
                                        <button id="showToastPlacement" class="btn btn-danger d-block">Annuler</button>
                                    </a>
                                    @else

                                    @endif
                                </td>
                            </tr>

                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
</div>
@endsection

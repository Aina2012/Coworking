@extends('layout.admin')
@section( 'content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">
            <!-- Bootstrap Table with Header - Dark -->
            <div class="card">
                <br>
                <h4 class="col-sm-10 text-center">Liste payement   </h4>
                <br>
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead class="table-dark">
                            <tr>
                                <th>reference</th>
                                <th>date </th>
                                <th>heure debut</th>
                                <th>duree</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            @foreach($payement as $pay)

                            <tr >
                                <td>{{ $pay->reference_reservation}}</td>
                                <td>{{ $pay->date_reservation }}</td>
                                <td>{{ $pay->heure_debut }}:00</td>
                                <td>{{ $pay->duree }}H</td>

                                <td>

                                    <a href="{{ route('valide.payement',['id_reservation'=>$pay->id_reservation ]) }}">
                                        <button id="showToastPlacement" class="btn btn-primary d-block">Valider</button>
                                    </a>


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

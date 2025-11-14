@extends('layout.admin')
@section('content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">

            <!-- Bootstrap Toasts with Placement -->
            <div class="card mb-4">
                <h5 class="card-header">Entrer la date</h5>
                <div class="card-body">
                    <form action="{{ route('staty') }}" action="get">
                        @csrf
                        <div class="row gx-3 gy-2 align-items-center d-flex justify-content-center">
                            <div class="col-md-3">
                                <label class="col-sm-2 col-form-label" for="basic-default-name">date </label>
                                <input type="date" name="date"  class="form-control" value="<?php echo date('Y-m-d'); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label" for="showToastPlacement">&nbsp;</label>
                                <button id="showToastPlacement" class="btn btn-primary d-block">valider</button>
                            </div>
                        </div>
                    </form>
                    <br>
                    <br>
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-dark">
                                <tr>
                                    <th>date</th>
                                    <th>chiffre d' affaire</th>

                                </tr>
                            </thead>

                            <tbody class="table-border-bottom-0">
                               
                                <tr >
                                   <td> {{ $date }}</td>
                                   <td> {{ $chiffre_a_faire ?? 0}} Ar</td>
                                </tr>
                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
            <!-- Bootstrap Table with Header - Dark -->
            <div class="card">
                <br>
                <i><h4 class="col-sm-10 text-center">Histogramme  </h4></i>

                @foreach ($histograme as $his)

                 @endforeach
                <div class="table-responsive text-nowrap">
                    <div style="width: 70%; margin: auto;">
                        <canvas id="myChart"></canvas>
                    </div>
                </div>
            </div>

            <script>
                // Extraire les données PHP dans JavaScript
                var espaces = @json($histograme).map(function(item) { return item.espace; });
                var dates = @json($histograme).map(function(item) { return item.date_reservation; });
                var montants = @json($histograme).map(function(item) { return parseFloat(item.total_montant_paye); });

                // Récupérer le contexte du canvas
                var ctx = document.getElementById('myChart').getContext('2d');

                // Créer le graphique
                var myChart = new Chart(ctx, {
                    type: 'bar',  // Type de graphique (barres)
                    data: {
                        labels: espaces,  // Utiliser les espaces comme étiquettes sur l'axe X
                        datasets: [{
                            label: 'Montant payé (Ar)',
                            data: montants,  // Utiliser les montants payés comme données sur l'axe Y
                            backgroundColor: 'rgba(54, 162, 235, 0.6)',  // Couleur des barres
                            borderColor: 'rgba(54, 162, 235, 1)',  // Couleur des bordures des barres
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,  // Commencer l'axe Y à zéro
                                title: {
                                    display: true,
                                    text: 'Montant payé (Ar)'  // Titre de l'axe Y
                                }
                            }
                        }
                    }
                });
            </script>

        </div>
</div>

@endsection

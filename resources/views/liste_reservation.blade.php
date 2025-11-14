@extends('layout.client')
    @section('content')

        <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
                <div class="card mb-4">

                    <!-- Bootstrap Toasts with Placement -->
                    <div class="card mb-4">
                        <h5 class="card-header">Entrer la date</h5>
                        <div class="card-body">
                            <form action="{{ route('reservation') }}" method="get">
                                @csrf
                                <div class="d-flex align-items-center justify-content-center">

                                    <div class="col-md-3">
                                        <label class="form-label" for="date">date</label>
                                        <input type="date" id="date" name="date" class="form-control" value="<?php echo $date ? $date : date('Y-m-d'); ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="showToastPlacement">&nbsp;</label>
                                        <button id="showToastPlacement" class="btn btn-primary d-block">valider</button>
                                    </div>
                                </div>
                            </form>
                            <div style="col-md-3">
                                <a href="{{ route('reservation', ['date' => date('Y-m-d', strtotime($date . ' -1 day'))]) }}" class="btn btn-secondary"><b><</b></a>
                                <a href="{{ route('reservation', ['date' => date('Y-m-d', strtotime($date . ' +1 day'))]) }}" class="btn btn-primary"><b>></b></a>
                            </div>
                        </div>
                    </div>
                    <!-- Bootstrap Table with Header - Dark -->
                    <div class="card">
                        <br>
                        <h4 class="col-sm-10 text-center">Liste espace de travaille  </h4>
                        <div class="table-responsive text-nowrap">
                            <table class="table">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Nom</th>
                                        @for ($i=8; $i<=18;$i++)
                                        <th>{{ $i }} H</th>
                                        @endfor
                                        <th></th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody class="table-border-bottom-0">
                                    @foreach($reserve as $res)
                                    <tr>
                                        <td>{{ $res['espace'] }}</td>
                                        @foreach($res['horaire'] as $horaire)
                                            <td style="border: 2px solid {{ $horaire['border'] ?? '#000' }}; background-color: {{ $horaire['color'] ?? '#fff' }}">
                                                @if(isset($horaire['text']) && $horaire['text'] != "")
                                                    {{ $horaire['text'] }}
                                                @endif
                                            </td>
                                        @endforeach
                                        <td>
                                            <a href="{{ route('seReserver', ['id_espace' => $res['id_espace'], 'date' => $date]) }}">
                                                <button id="showToastPlacement" class="btn btn-primary d-block">Réserver</button>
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


    {{-- <div class="d-flex justify-content-center mt-3">
        <form method="GET" action="{{ route('espaceliste') }}" class="d-flex align-items-center">
            <input type="hidden" id="date" name="date" value="{{ $date ?? date('Y-m-d') }}">

            <button type="button" class="btn btn-secondary me-2" onclick="changeDate(-1)">Précédent</button>
            <button type="submit" class="btn btn-primary">Valider</button>
            <button type="button" class="btn btn-secondary ms-2" onclick="changeDate(1)">Suivant</button>
        </form>
    </div>
    <script>
        function changeDate(days) {
            let dateInput = document.getElementById('date');
            let currentDate = new Date(dateInput.value || new Date());

            // Ajouter ou soustraire un jour
            currentDate.setDate(currentDate.getDate() + days);

            // Mettre à jour le champ input
            dateInput.value = currentDate.toISOString().split('T')[0];

            // Soumettre automatiquement le formulaire
            dateInput.form.submit();
        }
    </script> --}}

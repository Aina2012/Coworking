@extends('layout.admin')
@section('content')
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card mb-4">

            <!-- Bootstrap Toasts with Placement -->
            <div class="card mb-4">
                <h5 class="card-header"> tops 3 des créneaux horaires</h5>
                <div class="card-body">
                    <br>
                    <br>
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-dark">
                                <tr>
                                    <th></th>
                                    <th>heure </th>
                                    <th></th>
                                    <th></th>

                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <tr >

                                    @foreach ($top as $top )
                                    <td></td>
                                    <td> {{ $top->heure }} :00</td>
                                     <td></td>
                                    <td></td>
                                    @endforeach


                                </tr>
                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
@endsection

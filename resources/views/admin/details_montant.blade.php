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
                    <br>
                    <br>
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead class="table-dark">
                                <tr>
                                    <th></th>
                                    <th>total a paye</th>
                                    <th></th>
                                    <th>total paye</th>

                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <tr >
                                    <td></td>
                                   <td> {{ $total_a_paye }} Ar</td>
                                    <td></td>
                                   <td> {{ $total_paye }} Ar</td>

                                </tr>
                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
@endsection

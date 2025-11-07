@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <h5> Company's Devices</h5>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Company_Name</th>
                                    <th scope="col">Country</th>
                                    <th scope="col">Model_Name</th>
                                    <th scope="col">Lunch_date</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- {{$devices}} --}}
                                @foreach ($devices as $device)
                                    <tr>
                                        <td>{{ $device->id }}</td>
                                        <td>{{ $device->Company->company }}</td>
                                        <td>{{ $device->country }}</td>
                                        <td>{{ $device->model_name }}</td>
                                        <td>{{ $device->lunch_date }}</td>
                                        <td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

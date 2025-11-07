@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                          <h5>Item Lists</h5>
                            <a href="{{route('item.create')}}" class="btn btn-warning">New Item</a>
                            <a href="{{route('category.index')}}" class="btn btn-info"> Category List</a>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Size</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- {{$items}} --}}
                                {{-- {{$categories}} --}}
                                @foreach ($items as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->price }}</td>
                                        <td>{{ $item->size }}</td>
                                        <td>{{ $item->category->name}} </td>
                                        <td>
                                            <a href="{{route('item.edit',$item->id)}}" class="btn btn-warning d-inline">E</a>
                                            <form class="d-inline" action="{{ route('item.destroy', $item->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger">D</button>
                                            </form>
                                        </td>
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

@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('item.update',$item->id)}}" method="POST">
                        @csrf
                        @method('put')
                        {{-- {{$item}}
                        {{$categories}} --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class='form-control' name="name" id="name" value="{{$item->name}}">
                        </div>
                         <div class="mb-3">
                            <label for="name" class="form-label">Price</label>
                            <input type="text" class='form-control' name="price" id="price" value="{{$item->price}}">
                        </div>
                         <div class="mb-3">
                            <label for="name" class="form-label">Size</label>
                            <input type="text" class='form-control' name="size" id="size" value="{{$item->size}}">
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Select Category</label>
                            <select name="category_id" class="form-select" id="category_id">
                                @foreach ($categories as $category )
                                <option value="{{$category->id}}" {{$item->category_id == $category->id ? 'selected' : ''}} >{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <button class="btn btn-success">Update</button>
                    </form>
                </div>


            </div>
        </div>
    </div>
</div>
@endsection


@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('item.store')}}" method="POST">
                        @csrf
                        @method('post')
                        {{-- {{$categories}} --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class='form-control' name="name" id="name">
                        </div>
                         <div class="mb-3">
                            <label for="name" class="form-label">Price</label>
                            <input type="text" class='form-control' name="price" id="price">
                        </div>
                         <div class="mb-3">
                            <label for="name" class="form-label">Size</label>
                            <input type="text" class='form-control' name="size" id="size">
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Select Category</label>
                            <select name="category_id" class="form-select" id="category_id">
                                @foreach ($categories as $category )
                                <option value="{{$category->id}}">{{$category->name}}</option>
                                @endforeach
                            </select>
                        </div>


                        <button class="btn btn-success">Create</button>
                    </form>
                </div>


            </div>
        </div>
    </div>
</div>
@endsection


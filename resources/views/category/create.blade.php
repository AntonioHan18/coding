@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('category.store')}}" method="POST">
                        @csrf
                        @method('post')
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class='form-control' name="name" id="name">
                        </div>
                              <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" name="description" ></textarea>
                        </div>
                        <button class="btn btn-success">Create</button>
                    </form>
                </div>


            </div>
        </div>
    </div>
</div>
@endsection


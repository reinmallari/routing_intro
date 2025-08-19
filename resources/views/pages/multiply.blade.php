@extends('app/layout')

@section('content')
    <h1>Multiply</h1>

    <form id="contactForm">
        @csrf
        <div class="mb-3">
            <label class="form-label">First Num</label>
            <input type="text" name="first_num" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Second Num</label>
            <input type="text" name="second_num" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>

    <div id="result" class="mt-3 alert alert-info d-none"></div>
@endsection
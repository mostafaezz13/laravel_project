@extends('layouts.admin-layout')
@section('title', 'Create Category')
@section('content')
    <h2>Add Category</h2>
    <form method="POST" action="{{ route('categories.store') }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Description (optional)</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>
        <button class="btn btn-success" type="submit">Save</button>
    </form>
@endsection
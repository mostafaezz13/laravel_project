@extends('layouts.admin-layout')
@section('title', 'Edit Category')
@section('content')
    <h2>Edit Category</h2>
    <form method="POST" action="{{ route('categories.update', $category) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}">
            @error('name') <div class="text-danger mt-1">{{ $message }}</div> @enderror
        </div>
        <div class="mb-3">
            <label>Description (optional)</label>
            <textarea name="description" class="form-control">{{ old('description', $category->description) }}</textarea>
        </div>
        <button class="btn btn-success" type="submit">Update</button>
    </form>
@endsection
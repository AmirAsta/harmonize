@extends('radio.layouts.app')

@section('content')
    <div class="container mt-5">
        <h2 class="mb-4 text-center">آپلود آهنگ</h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }} <br>
                <strong>لینک فایل:</strong> <a href="{{ session('url') }}" target="_blank">{{ session('url') }}</a>
            </div>
        @endif

        <form action="{{ route('radio.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="title" class="form-label">عنوان آهنگ</label>
                <input type="text" name="title" id="title" class="form-control" required>
                @error('title')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label for="song" class="form-label">انتخاب آهنگ</label>
                <input type="file" name="song" id="song" class="form-control" required>
                @error('song')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">آپلود</button>
        </form>
    </div>
@endsection

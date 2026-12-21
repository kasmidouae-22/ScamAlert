@extends('layouts.app')

@section('title', 'Edit Report - ScamAlert')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="fa-solid fa-pen-to-square"></i>
            Edit Report
        </h2>

        <a href="{{ route('reports.show', $report) }}"
           class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card p-4">

        <form action="{{ route('reports.update', $report) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Report Title *</label>

                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $report->title) }}"
                       required>

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Category *</label>

                <select name="category_id"
                        class="form-select @error('category_id') is-invalid @enderror"
                        required>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $report->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                @error('category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Description *</label>

                <textarea name="description"
                          rows="6"
                          class="form-control @error('description') is-invalid @enderror"
                          required>{{ old('description', $report->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Suspicious URL</label>

                <input type="url"
                       name="suspicious_url"
                       class="form-control"
                       value="{{ old('suspicious_url', $report->suspicious_url) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Suspicious Phone</label>

                <input type="text"
                       name="suspicious_phone"
                       class="form-control"
                       value="{{ old('suspicious_phone', $report->suspicious_phone) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Suspicious Email</label>

                <input type="email"
                       name="suspicious_email"
                       class="form-control"
                       value="{{ old('suspicious_email', $report->suspicious_email) }}">
            </div>

            <hr>

            <h5 class="mb-3">Existing Screenshots</h5>

            <div class="row mb-3">

                @forelse($report->screenshots as $screenshot)

                    <div class="col-md-3 mb-3">
                        <a href="{{ asset('storage/' . $screenshot->image_path) }}"
                           target="_blank">
                            <img src="{{ asset('storage/' . $screenshot->image_path) }}"
                                 class="img-fluid rounded"
                                 alt="Evidence">
                        </a>
                    </div>

                @empty

                    <p>No screenshots available.</p>

                @endforelse

            </div>

            <div class="mb-3">
                <label class="form-label">Add New Screenshots</label>

                <input type="file"
                       name="screenshots[]"
                       class="form-control"
                       accept="image/jpeg,image/png,image/webp"
                       multiple>

                <small class="text-muted">
                    Maximum 5 new images, 5 MB each.
                </small>

                @error('screenshots')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                @error('screenshots.*')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Changes
                </button>

                <a href="{{ route('reports.show', $report) }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

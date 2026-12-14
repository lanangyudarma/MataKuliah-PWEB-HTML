@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="card-title">Edit Task</h5>

        <form action="/tasks/{{ $task->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Task</label>
                <input type="text" id="name" name="name" value="{{ old('name', $task->name) }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" rows="3"
                          class="form-control">{{ old('description', $task->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="pending" @selected(old('status', $task->status) === 'pending')>Pending</option>
                    <option value="completed" @selected(old('status', $task->status) === 'completed')>Completed</option>
                </select>
            </div>
            <a href="/" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection
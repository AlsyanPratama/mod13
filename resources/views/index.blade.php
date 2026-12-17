<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>To Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 800px;">
    <h2 class="mb-3">To Do List</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h6 class="card-title">Tambah Tugas</h6>
            <form action="/tasks" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Tugas</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Tambah</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h6 class="card-title">Daftar Tugas</h6>
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Nama Tugas</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td class="fw-bold">{{ $task->name }}</td>
                        <td>{{ $task->description }}</td>
                        <td>
                            <span class="badge {{ $task->status == 'completed' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $task->status }}
                            </span>
                        </td>
                        <td>
                            <a href="/tasks/{{ $task->id }}/edit" class="btn btn-outline-primary btn-sm">Edit</a>
                            <form action="/tasks/{{ $task->id }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada tugas.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
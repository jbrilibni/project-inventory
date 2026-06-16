@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')
@section('breadcrumb', 'User')

@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="card-title"><i class="bi bi-people-fill" style="color:#1a56db"></i> Daftar User</h2>
        <a href="{{ route('user.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus-fill"></i> Tambah User
        </a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Tanggal Dibuat</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $u)
                <tr>
                    <td>{{ $users->firstItem() + $i }}</td>
                    <td style="font-weight:600">{{ $u->username }}</td>
                    <td>
                        @if($u->role === 'admin')
                            <span class="badge badge-primary"><i class="bi bi-shield-lock-fill"></i> Admin</span>
                        @else
                            <span class="badge badge-secondary"><i class="bi bi-person-fill"></i> User</span>
                        @endif
                    </td>
                    <td>{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('user.edit', $u) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($u->id !== session('user_id'))
                            <form action="{{ route('user.destroy', $u) }}" method="POST"
                                onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @else
                            <button class="btn btn-secondary btn-sm" disabled title="Anda tidak bisa menghapus akun sendiri">
                                <i class="bi bi-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <p>Belum ada user. <a href="{{ route('user.create') }}">Tambah sekarang</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="pagination-wrap">{{ $users->links() }}</div>
    @endif
</div>
@endsection

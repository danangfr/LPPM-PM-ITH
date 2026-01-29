<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin - Permintaan Reset Password') }}
        </h2>
    </x-slot>

    <!-- Custom CSS for this page -->
    <style>
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        .table-custom th {
            background-color: #4f46e5;
            color: white;
            font-weight: 600;
            border: none;
        }
        .table-custom td {
            vertical-align: middle;
        }
        .btn-action {
            border-radius: 8px;
            padding: 5px 10px;
            transition: all 0.2s;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .badge-status {
            padding: 8px 12px;
            border-radius: 30px;
            font-weight: 500;
        }
    </style>

    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-key me-2"></i> Daftar Permintaan Reset Password
                    </h6>
                    <span class="badge bg-primary rounded-pill">{{ $requests->total() }} Request</span>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover table-custom" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th class="rounded-start">No</th>
                                    <th>Email Pengguna</th>
                                    <th>Waktu Request</th>
                                    <th>Status</th>
                                    <th class="rounded-end text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($requests as $req)
                                    <tr>
                                        <td>{{ $loop->iteration + $requests->firstItem() - 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-light rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                                    <i class="fas fa-user text-primary"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-bold text-dark">{{ $req->email }}</span>
                                                    <a href="mailto:{{ $req->email }}" class="text-muted ms-2" title="Kirim Email Manual">
                                                        <i class="fas fa-external-link-alt small"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <i class="far fa-clock text-muted me-1"></i>
                                            {{ $req->created_at->format('d M Y, H:i') }}
                                            <small class="text-muted d-block">({{ $req->created_at->diffForHumans() }})</small>
                                        </td>
                                        <td>
                                            @if($req->status == 'pending')
                                                <span class="badge badge-status bg-warning text-dark">
                                                    <i class="fas fa-hourglass-half me-1"></i> Pending
                                                </span>
                                            @else
                                                <span class="badge badge-status bg-success">
                                                    <i class="fas fa-check-double me-1"></i> Selesai
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if($req->status == 'pending')
                                                <button type="button" 
                                                        class="btn btn-primary btn-sm btn-action bg-gradient me-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#processModal{{ $req->id }}">
                                                    <i class="fas fa-lock-open me-1"></i> Proses
                                                </button>
                                            @endif
                                            
                                            <form action="{{ route('admin.password-reset.destroy', $req->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm btn-action bg-gradient" onclick="return confirm('Yakin ingin menghapus permintaan ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>

                                            <!-- Modal Process -->
                                            <div class="modal fade" id="processModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 shadow-lg">
                                                        <div class="modal-header bg-primary text-white">
                                                            <h5 class="modal-title">
                                                                <i class="fas fa-user-shield me-2"></i> Reset Password User
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <form action="{{ route('admin.password-reset.update', $req->id) }}" method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="modal-body text-start p-4">
                                                                <div class="alert alert-info border-0 bg-soft-info">
                                                                    <i class="fas fa-info-circle me-1"></i> Anda akan mereset password untuk user: <strong>{{ $req->email }}</strong>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label for="new_password" class="form-label fw-bold">Password Baru</label>
                                                                    <div class="input-group">
                                                                        <span class="input-group-text bg-white"><i class="fas fa-key text-muted"></i></span>
                                                                        <input type="text" class="form-control" name="new_password" placeholder="Masukkan password baru..." required minlength="8">
                                                                    </div>
                                                                    <div class="form-text">Password harus minimal 8 karakter.</div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer bg-light">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-primary bg-gradient shadow-sm">
                                                                    <i class="fas fa-save me-1"></i> Simpan & Tandai Selesai
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <img src="{{ asset('img/undraw_empty.svg') }}" alt="No Data" style="width: 150px; opacity: 0.5;">
                                            <p class="text-muted mt-3">Belum ada permintaan reset password saat ini.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-end mt-3">
                        {{ $requests->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

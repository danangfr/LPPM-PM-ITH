<x-admin-layout>
    <x-slot name="header">
        {{ __('Penelitian & Pengabdian/Pengaturan/Bidang Penelitian') }}
    </x-slot>

    <x-admin.heading name="Penelitian & Pengabdian/Pengaturan/Bidang Penelitian">
        <button class="modern-btn modern-btn-primary" data-bs-toggle="modal" data-bs-target="#addBidangModal">
            <i class="fa fa-plus me-1"></i> Tambah Bidang
        </button>
    </x-admin.heading>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa fa-exclamation-circle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12">
            <div class="modern-table-container mb-4 fade-in-up">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Nama Bidang</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bidangPenelitian as $key => $value)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>
                                    @if($value->kode)
                                        <span class="status-badge kode">{{ $value->kode }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold mb-1">{{ $value->nama }}</div>
                                </td>
                                
                                <td>
                                    @if($value->is_active)
                                        <span class="status-badge selesai">
                                            <i class="fa fa-eye me-1"></i>Aktif
                                        </span>
                                    @else
                                        <span class="status-badge pending">
                                            <i class="fa fa-eye-slash me-1"></i>Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="modern-btn modern-btn-warning modern-btn-sm"
                                            onclick="editBidang({{ $value->id }})" title="Edit">
                                            <i class="fa fa-edit me-1"></i> Ubah
                                        </button>
                                        <button type="button" class="modern-btn modern-btn-danger modern-btn-sm"
                                            onclick="deleteBidang({{ $value->id }})" title="Hapus">
                                            <i class="fa fa-trash me-1"></i> Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fa fa-inbox fa-2x mb-2"></i>
                                        <p>Belum ada bidang penelitian yang ditambahkan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal fade" id="addBidangModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content modern-card">
                <div class="modal-header modern-card-header">
                    <h5 class="modal-title mb-0">
                        <i class="fa fa-plus-circle me-2"></i>Form Tambah Bidang
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('bidang-penelitian.store') }}">
                    @csrf
                    <div class="modal-body modern-card-body">
                        <div class="modern-form-group">
                            <label for="kode" class="modern-form-label">
                                <i class="fa fa-code me-2"></i>Kode Bidang <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="kode" id="kode" class="modern-form-input"
                                placeholder="Masukkan kode bidang" required>
                        </div>

                        <div class="modern-form-group">
                            <label for="nama" class="modern-form-label">
                                <i class="fa fa-list me-2"></i>Nama Bidang <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama" id="nama" class="modern-form-input"
                                placeholder="Masukkan nama bidang" required>
                        </div>

                        <div class="modern-form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">
                                    <i class="fa fa-check-circle me-2"></i>Status Aktif
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modern-card-footer">
                        <button type="button" class="modern-btn modern-btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" class="modern-btn modern-btn-primary">
                            <i class="fa fa-save me-1"></i> Simpan Bidang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editBidangModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content modern-card">
                <div class="modal-header modern-card-header">
                    <h5 class="modal-title mb-0">
                        <i class="fa fa-edit me-2"></i>Form Edit Bidang
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editBidangForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body modern-card-body">
                        <div class="modern-form-group">
                            <label for="edit_kode" class="modern-form-label">
                                <i class="fa fa-code me-2"></i>Kode Bidang <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="kode" id="edit_kode" class="modern-form-input"
                                placeholder="Masukkan kode bidang" required>
                        </div>

                        <div class="modern-form-group">
                            <label for="edit_nama" class="modern-form-label">
                                <i class="fa fa-list me-2"></i>Nama Bidang <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama" id="edit_nama" class="modern-form-input"
                                placeholder="Masukkan nama bidang" required>
                        </div>

                        <div class="modern-form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active" value="1">
                                <label class="form-check-label" for="edit_is_active">
                                    <i class="fa fa-check-circle me-2"></i>Status Aktif
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer modern-card-footer">
                        <button type="button" class="modern-btn modern-btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" class="modern-btn modern-btn-primary">
                            <i class="fa fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteBidangModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content modern-card">
                <div class="modal-header modern-card-header">
                    <h5 class="modal-title mb-0">
                        <i class="fa fa-exclamation-triangle me-2 text-warning"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body modern-card-body">
                    <div class="text-center">
                        <i class="fa fa-trash fa-3x text-danger mb-3"></i>
                        <h6>Apakah Anda yakin ingin menghapus bidang ini?</h6>
                        <p class="text-muted">Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                </div>
                <div class="modal-footer modern-card-footer">
                    <button type="button" class="modern-btn modern-btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times me-1"></i> Batal
                    </button>
                    <form id="deleteBidangForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" id="deleteBidangBtn" class="modern-btn modern-btn-danger"
                            onclick="confirmDeleteBidang()">
                            <i class="fa fa-trash me-1"></i> Hapus Bidang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <x-slot name="scripts">
        <script>
            function editBidang(id) {
                // Show loading state
                const editBtn = event.target;
                const originalText = editBtn.innerHTML;
                editBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Loading...';
                editBtn.disabled = true;

                // Adjust the route URL if necessary
                const baseUrl = "{{ route('bidang-penelitian.index') }}";
                fetch(`${baseUrl}/${id}/edit`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.error) {
                            throw new Error(data.error);
                        }

                        // Populate form fields
                        const bidang = data.bidangPenelitian;
                        document.getElementById('edit_kode').value = bidang.kode || '';
                        document.getElementById('edit_nama').value = bidang.nama;
                        document.getElementById('edit_is_active').checked = bidang.is_active == 1;

                        // Set form action
                        document.getElementById('editBidangForm').action = `${baseUrl}/${id}`;

                        // Show modal
                        new bootstrap.Modal(document.getElementById('editBidangModal')).show();
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat mengambil data bidang. Silakan coba lagi.');
                    })
                    .finally(() => {
                        // Restore button state
                        editBtn.innerHTML = originalText;
                        editBtn.disabled = false;
                    });
            }

            function deleteBidang(id) {
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteBidangModal'));
                const baseUrl = "{{ route('bidang-penelitian.index') }}";
                document.getElementById('deleteBidangForm').action = `${baseUrl}/${id}`;
                deleteModal.show();
            }

            function confirmDeleteBidang() {
                const form = document.getElementById('deleteBidangForm');
                const submitBtn = document.getElementById('deleteBidangBtn');

                // Show loading state
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Menghapus...';
                submitBtn.disabled = true;

                // Submit form
                form.submit();
            }
        </script>
    </x-slot>
</x-admin-layout>

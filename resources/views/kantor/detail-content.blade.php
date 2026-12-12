                    <div class="row">
                        <!-- Left Column: Info -->
                        <div class="col-md-5">
                            <div class="card card-primary card-outline">
                                <div class="card-body box-profile">
                                    <h3 class="profile-username text-center">{{ $kantor->nama_kantor }}</h3>
                                    <p class="text-muted text-center">{{ $kantor->tipe_kantor }}</p>

                                    <ul class="list-group list-group-unbordered mb-3">
                                        <li class="list-group-item">
                                            <b>Status</b>
                                            <a class="float-right">
                                                @if ($kantor->status)
                                                    <span class="badge badge-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-danger">Nonaktif</span>
                                                @endif
                                            </a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Kota/Area</b> <a class="float-right">{{ $kantor->kota->kota ?? '-' }}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Telepon</b> <a class="float-right">{{ $kantor->no_telp ?? '-' }}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Email</b> <a class="float-right">{{ $kantor->email ?? '-' }}</a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Kode Kantor</b> <a class="float-right">{{ $kantor->kode_kantor }}</a>
                                        </li>
                                    </ul>

                                    <button type="button" class="btn btn-primary btn-block kantor-modal-trigger" data-template-id="kantor-edit-template-{{ $kantor->id }}" data-url="{{ route('kantor.edit', $kantor->id) }}" data-title="Edit Kantor"><b>Edit Kantor</b></button>
                                    <button type="button" class="btn btn-default btn-block" data-dismiss="modal"><b>Tutup</b></button>
                                </div>
                            </div>

                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">Alamat</h3>
                                </div>
                                <div class="card-body">
                                    <strong><i class="fas fa-map-marker-alt mr-1"></i> Lokasi</strong>
                                    <p class="text-muted">{{ $kantor->alamat }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Map -->
                        <div class="col-md-7">
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Lokasi Peta (Titik Absensi)</h3>
                                </div>
                                <div class="card-body p-0">
                                    @if ($kantor->latitude && $kantor->longitude)
                                        <div id="kantorDetailMap" data-latitude="{{ $kantor->latitude }}" data-longitude="{{ $kantor->longitude }}" data-radius="{{ $kantor->radius }}" data-name="{{ $kantor->nama_kantor }}" style="height: 400px; width: 100%;"></div>
                                    @else
                                        <div class="p-5 text-center text-muted">
                                            <i class="fas fa-map-marked-alt fa-3x mb-3"></i>
                                            <p>Koordinat belum diatur.</p>
                                        </div>
                                    @endif
                                </div>
                                @if ($kantor->latitude && $kantor->longitude)
                                    <div class="card-footer">
                                        <small class="text-muted">Radius Absensi: <strong>{{ $kantor->radius }}
                                                Meter</strong></small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
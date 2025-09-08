@extends('layouts.admin')
@section('content-header')
  <div class="container-fluid">
    <!--begin::Row-->
    <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Detail Setting</h3></div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.setting.index') }}">Setting</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail Setting</li>
            </ol>
        </div>
    </div>
    <!--end::Row-->
  </div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <h3 class="card-title m-0">Informasi Setting</h3>
                        <div>
                            <a href="{{ route('dashboard.setting.edit', $data->id) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('dashboard.setting.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th style="width: 200px">Nama</th>
                                    <td>{{ $data->name }}</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $data->address ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Telepon</th>
                                    <td>{{ $data->phone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td>{{ $data->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Facebook</th>
                                    <td>
                                        @if($data->facebook)
                                            <a href="{{ $data->facebook }}" target="_blank">{{ $data->facebook }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Instagram</th>
                                    <td>
                                        @if($data->instagram)
                                            <a href="{{ $data->instagram }}" target="_blank">{{ $data->instagram }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Twitter</th>
                                    <td>
                                        @if($data->twitter)
                                            <a href="{{ $data->twitter }}" target="_blank">{{ $data->twitter }}</a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Jam Operasional</th>
                                    <td>{{ $data->open_hours ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $data->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Dibuat Pada</th>
                                    <td>{{ $data->created_at->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Diperbarui Pada</th>
                                    <td>{{ $data->updated_at->format('d F Y H:i') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title m-0"><i class="fas fa-chart-bar"></i> Statistik</h5>
                </div>
                <div class="card-body">
                    <div class="small text-muted mb-3">Informasi penggunaan setting pada website</div>
                    
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>Terakhir diperbarui</div>
                        <div class="text-primary">{{ $data->updated_at->diffForHumans() }}</div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>Dibuat oleh</div>
                        <div class="text-primary">Admin</div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <div>Status</div>
                        <div><span class="badge bg-success">Aktif</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
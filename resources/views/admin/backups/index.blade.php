@extends('admin.layouts.app')
@section('title', 'Backup CSDL')
@section('page_title', 'Backup cơ sở dữ liệu')
@section('page_subtitle', 'Sao lưu MySQL vào storage/app/backups (chỉ quản trị viên)')
@section('page_actions')
  <form method="post" action="{{ route('admin.backups.store') }}" class="d-inline" onsubmit="return confirm('Tạo bản sao lưu CSDL ngay bây giờ?');">
    @csrf
    <button type="submit" class="btn btn-sm btn-primary">+ Tạo backup</button>
  </form>
@endsection

@section('content')
<div class="alert alert-info">
  File backup lưu trên máy chủ (<code>storage/app/backups</code>), không public. Giữ tối đa 15 bản gần nhất.
  CLI: <code>php artisan tthtcd:backup-db</code>
</div>

<div class="card card-panel">
  <div class="card-header">Danh sách backup</div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-sm table-data mb-0">
        <thead class="thead-light">
          <tr>
            <th>File</th>
            <th>Kích thước</th>
            <th>Thời gian</th>
            <th style="width:160px"></th>
          </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
          <tr>
            <td><code>{{ $item['name'] }}</code></td>
            <td>{{ \App\Support\DatabaseBackup::humanSize($item['size']) }}</td>
            <td>{{ date('d/m/Y H:i:s', $item['modified']) }}</td>
            <td class="text-right">
              <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.backups.download', $item['name']) }}">Tải về</a>
              <form method="post" action="{{ route('admin.backups.destroy', $item['name']) }}" class="d-inline" onsubmit="return confirm('Xóa backup này?');">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" class="text-center text-muted py-4">Chưa có bản backup.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

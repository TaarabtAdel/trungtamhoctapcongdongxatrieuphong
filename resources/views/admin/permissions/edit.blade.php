@extends('admin.layouts.app')
@section('title', 'Phân quyền')
@section('page_title', 'Ma trận phân quyền')
@section('page_subtitle', 'Gán quyền menu /quan-tri theo vai trò (không gồm Giáo viên & Học viên)')
@section('page_actions')
  <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">← Người dùng</a>
@endsection

@section('content')
@php
  $roleLabels = config('tthtcd.role_labels', []);
@endphp
<form method="post" action="{{ route('admin.permissions.update') }}">
  @csrf @method('PUT')

  <div class="card card-panel">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-sm table-bordered mb-0 admin-perm-matrix">
          <thead class="thead-light">
            <tr>
              <th style="min-width:240px">Chức năng</th>
              @foreach($roles as $role)
                <th class="text-center" style="min-width:120px">
                  {{ $roleLabels[$role] ?? $role }}
                  @if($role === 'admin')
                    <div class="small text-muted font-weight-normal">toàn quyền</div>
                  @endif
                </th>
              @endforeach
            </tr>
          </thead>
          <tbody>
            @foreach($catalog as $key => $label)
              <tr>
                <td>
                  <div class="font-weight-600">{{ $label }}</div>
                  <div class="small text-muted"><code>{{ $key }}</code></div>
                </td>
                @foreach($roles as $role)
                  @php $checked = in_array($key, $matrix[$role] ?? [], true); @endphp
                  <td class="text-center align-middle">
                    @if($role === 'admin')
                      <input type="checkbox" checked disabled>
                    @else
                      <input type="checkbox"
                             name="permissions[{{ $role }}][]"
                             value="{{ $key }}"
                             @checked($checked)>
                    @endif
                  </td>
                @endforeach
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    <div class="card-footer d-flex justify-content-between align-items-center">
      <span class="small text-muted">Vai trò Giáo viên / Học viên không vào `/quan-tri` nên không có trong ma trận.</span>
      <button type="submit" class="btn btn-primary">Lưu phân quyền</button>
    </div>
  </div>
</form>
@endsection

@push('styles')
<style>
  .admin-perm-matrix td, .admin-perm-matrix th { vertical-align: middle; }
  .admin-perm-matrix input[type=checkbox] { width: 1.1rem; height: 1.1rem; }
</style>
@endpush

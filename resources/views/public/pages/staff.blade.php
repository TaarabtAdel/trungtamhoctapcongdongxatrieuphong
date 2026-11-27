@extends('public.layouts.site')
@section('title', 'Tổ chức – nhân sự')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Con người',
  'title' => 'Tổ chức – nhân sự',
  'description' => 'Ban Giám đốc, cán bộ và đội ngũ cán bộ của Trung tâm.',
  'crumbs' => [
    ['label' => 'Giới thiệu', 'href' => route('about')],
    ['label' => 'Tổ chức – nhân sự'],
  ],
])
<div class="container-site page-body">
@php $hasStaff = collect($groups)->flatten()->isNotEmpty(); @endphp
@if(! $hasStaff)
  <p class="empty">Đang cập nhật</p>
@else
@foreach(\App\Support\PublicSiteMap::staffGroups() as $k => $label)
  @if(($groups[$k] ?? collect())->count())
    <h2 style="font-size:1.35rem;color:var(--forest-900);margin:{{ $loop->first ? '0' : '2rem' }} 0 1rem">{{ $label }}</h2>
    <div class="grid-3">
      @foreach($groups[$k] as $m)
        <div class="card-soft" style="padding:1.25rem">
          <strong style="font-size:1.05rem">{{ $m->name }}</strong>
          <div class="mt-2" style="font-weight:600;color:var(--forest-700)">{{ $m->position }}</div>
          @if($m->duty)<div class="text-muted mt-2" style="font-size:.875rem">{{ $m->duty }}</div>@endif
          @if($m->phone)<div class="text-muted mt-2" style="font-size:.8rem">{{ $m->phone }}</div>@endif
        </div>
      @endforeach
    </div>
  @endif
@endforeach
@endif
</div>
@endsection

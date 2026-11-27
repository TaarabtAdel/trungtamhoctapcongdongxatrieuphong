@extends('admin.layouts.app')
@section('title', $title)
@section('content')
<div class="card card-panel"><div class="card-body">
    <h2 class="h5">{{ $title }}</h2>
    <p class="text-muted mb-0">Module đã có trong menu và database. Bạn có thể mở rộng CRUD theo mẫu <code>PostController</code> / <code>HeritageController</code>.</p>
</div></div>
@endsection
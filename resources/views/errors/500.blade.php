@extends('public.layouts.site')
@section('title', 'Lỗi hệ thống')
@section('content')
@include('public.partials.page-hero', [
  'eyebrow' => 'Lỗi 500',
  'title' => 'Máy chủ đang gặp sự cố',
  'description' => 'Yêu cầu của bạn chưa xử lý được. Vui lòng thử lại sau ít phút.',
  'crumbs' => [['label' => '500']],
])
<div class="container-site page-body">
  <div class="error-page card-soft">
    <div class="error-page__code" aria-hidden="true">500</div>
    <h2 class="error-page__title">Có lỗi xảy ra</h2>
    <p class="error-page__desc">
      Hệ thống tạm thời không phản hồi đúng. Bạn có thể quay lại trang chủ
      hoặc liên hệ Trung tâm nếu sự cố kéo dài.
    </p>
    <div class="error-page__actions">
      <a class="btn btn-primary btn-md" href="{{ route('home') }}">Về trang chủ</a>
      <a class="btn btn-outline btn-md" href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}">Thử lại trang trước</a>
      <a class="btn btn-outline btn-md" href="{{ route('contact') }}">Liên hệ</a>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
  .error-page {
    max-width: 40rem;
    margin: 0 auto;
    padding: 2rem 1.5rem 2.25rem;
    text-align: center;
  }
  .error-page__code {
    font-size: clamp(3.5rem, 12vw, 5.5rem);
    font-weight: 800;
    line-height: 1;
    color: var(--forest-100);
    letter-spacing: -.04em;
  }
  .error-page__title {
    margin: .35rem 0 0;
    font-size: 1.35rem;
    color: var(--forest-900);
  }
  .error-page__desc {
    margin: .85rem auto 0;
    max-width: 32rem;
    font-size: .95rem;
    color: var(--muted);
    line-height: 1.55;
  }
  .error-page__actions {
    margin-top: 1.5rem;
    display: flex;
    flex-wrap: wrap;
    gap: .65rem;
    justify-content: center;
  }
</style>
@endpush

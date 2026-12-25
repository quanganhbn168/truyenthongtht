{{-- Địa chỉ /admin* không được GlobalSettingsProvider nạp thông tin công ty nên không dựng được khung web: dùng khung lỗi có sẵn của Laravel. --}}
@extends(isset($business) ? 'layouts.master' : 'errors::minimal', [
    'seoTitle' => 'Không tìm thấy trang',
    'seoDescription' => 'Đường dẫn này không còn dùng hoặc đã bị gõ sai.',
])

@section('title', 'Không tìm thấy trang')
@section('code', '404')
@section('message', 'Không tìm thấy trang')

@push('styles')
    <style>
        .not-found { padding: 5rem 1.25rem 6rem; text-align: center; }
        .not-found__code { margin: 0; color: var(--color-brand-primary, #f47b20); font-size: clamp(6rem, 20vw, 11rem); font-weight: 800; line-height: 1; letter-spacing: -.04em; }
        .not-found h1 { margin: 1rem 0 0; font-size: clamp(1.6rem, 4vw, 2.4rem); font-weight: 800; line-height: 1.3; }
        .not-found__text { max-width: 36rem; margin: 1rem auto 0; line-height: 1.75; opacity: .8; }
        .not-found__links { display: flex; flex-wrap: wrap; justify-content: center; gap: .75rem; margin-top: 2rem; }
        .not-found__links a { padding: .8rem 1.5rem; border: 1px solid #d4d4d4; border-radius: 999px; font-weight: 700; transition: border-color .2s, background-color .2s; }
        .not-found__links a:hover { border-color: var(--color-brand-primary, #f47b20); }
        .not-found__links a:first-child { border-color: var(--color-brand-primary, #f47b20); background: var(--color-brand-primary, #f47b20); color: #fff; }
        .not-found__links a:first-child:hover { border-color: var(--color-brand-600, #e46316); background: var(--color-brand-600, #e46316); }
    </style>
@endpush

@section('content')
    <section class="not-found">
        <p class="not-found__code" aria-hidden="true">404</p>
        <h1>Không tìm thấy trang</h1>
        <p class="not-found__text">Đường dẫn này không còn dùng hoặc đã bị gõ sai. Bạn có thể về trang chủ, xem dịch vụ hoặc liên hệ để được hỗ trợ.</p>
        <div class="not-found__links">
            <a href="{{ route('home') }}">Về trang chủ</a>
            <a href="{{ route('services.index') }}">Xem dịch vụ</a>
            <a href="{{ route('contact.index') }}">Liên hệ</a>
        </div>
    </section>
@endsection

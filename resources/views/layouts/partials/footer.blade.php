@php
    $contactPhones = collect($business->phones ?? [])
        ->filter(fn ($phone) => is_array($phone) && filled($phone['number'] ?? null))
        ->values();

    if ($contactPhones->isEmpty()) {
        $contactPhones = collect([
            ['number' => $business->main_phone],
            ['number' => $business->main_phone_2],
        ])->filter(fn ($phone) => filled($phone['number'] ?? null))->values();
    }

    if ($contactPhones->isEmpty()) {
        $contactPhones = collect($branches ?? [])
            ->filter(fn ($branch) => filled($branch->phone ?? null))
            ->map(fn ($branch) => ['number' => $branch->phone])
            ->values();
    }

    // Số đã có trong danh sách điện thoại thì không ghi lại dưới địa chỉ.
    $listedPhones = $contactPhones->map(fn ($phone) => preg_replace('/[^0-9]/', '', $phone['number']));

    $contactBranches = \App\Models\Branch::withHeadOffice($branches ?? [], $business->main_address);

    $footerColumns = collect($footerMenu?->menuItems)
        ->filter(fn ($item) => $item->children->isNotEmpty())
        ->take(2);

    $policyLinks = ['chinh-sach-bao-mat' => 'Chính sách bảo mật', 'dieu-khoan-su-dung' => 'Điều khoản sử dụng'];
    $policyLinks = array_intersect_key(
        $policyLinks,
        \App\Models\Slug::whereIn('slug', array_keys($policyLinks))->pluck('slug', 'slug')->all(),
    );
@endphp
<footer id="site-footer" class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t-4 border-orange-600 relative overflow-hidden" role="contentinfo">
    {{-- Background elements --}}
    <div class="absolute top-0 right-0 w-64 h-64 bg-orange-500/5 rounded-full blur-[80px] pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-orange-500/5 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="container mx-auto px-4 max-w-7xl relative z-10">
        {{-- Main 4-Column Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-8 xl:gap-12 mb-12">
            
            {{-- Cột 1: Thông tin thương hiệu --}}
            <div class="col-span-1 sm:col-span-2 lg:col-span-1">
                {{-- Chưa có logo riêng cho nền tối thì dùng logo chính, đổi sang trắng --}}
                <a href="{{ url('/') }}" title="{{ $siteName }}" class="inline-block mb-6">
                    <img src="{{ $web->site_logo_white ? $logoWhiteUrl : $logoUrl }}" alt="{{ $siteName }}" class="h-24 w-auto object-contain {{ $web->site_logo_white ? '' : 'brightness-0 invert' }}" loading="lazy">
                </a>
                <p class="text-sm text-gray-400 mb-6 leading-relaxed">
                    {{ config('site.description', 'THT Media - Cung cấp giải pháp truyền thông toàn diện, sáng tạo và chuyên nghiệp cho doanh nghiệp.') }}
                </p>
                <div class="space-y-3 text-sm">
                    @foreach($contactBranches as $branch)
                    <p class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot mt-1 text-orange-500 w-4 text-center"></i>
                        <span class="flex-1">
                            {{ $branch->name ?: 'Địa chỉ' }}: {{ $branch->address }}
                            @if($branch->phone && ! $listedPhones->contains(preg_replace('/[^0-9]/', '', $branch->phone)))
                                <br><a class="hover:text-white" href="tel:{{ preg_replace('/[^0-9+]/', '', $branch->phone) }}">{{ $branch->phone }}</a>
                            @endif
                        </span>
                    </p>
                    @endforeach
                    @foreach($contactPhones as $phone)
                    <p class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-orange-500 w-4 text-center"></i>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone['number']) }}" class="hover:text-white transition-colors">{{ $phone['number'] }}</a>
                    </p>
                    @endforeach
                    @if($business->main_email)
                    <p class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-orange-500 w-4 text-center"></i>
                        <a href="mailto:{{ $business->main_email }}" class="hover:text-white transition-colors">{{ $business->main_email }}</a>
                    </p>
                    @endif
                </div>
            </div>

            {{-- Phân phối menu tự động vào Cột 2 & Cột 3 --}}
            @if($footerColumns->isNotEmpty())
                @foreach($footerColumns as $col)
                <div class="col-span-1">
                    <h3 class="text-white font-bold text-base uppercase tracking-wider mb-5">{{ $col->title }}</h3>
                    @if($col->children->isNotEmpty())
                    <ul class="space-y-3">
                        @foreach($col->children as $child)
                        <li>
                            <a href="{{ $child->url ?: '#' }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm" @if($child->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>
                                {{ $child->title }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endforeach
            @else
                {{-- Menu footer chưa có mục con nào thì dùng danh sách mặc định, không để cột trống --}}
                <div class="col-span-1">
                    <h3 class="text-white font-bold text-base uppercase tracking-wider mb-5">Về chúng tôi</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm">Giới thiệu về THT</a></li>
                        <li><a href="{{ route('projects.index') }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm">Dự án tiêu biểu</a></li>
                        <li><a href="{{ route('posts.index') }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm">Tin tức sự kiện</a></li>
                        <li><a href="{{ route('contact.index') }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm">Liên hệ hợp tác</a></li>
                    </ul>
                </div>
                <div class="col-span-1">
                    <h3 class="text-white font-bold text-base uppercase tracking-wider mb-5">Dịch vụ chính</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('services.index') }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm">Sản xuất TVC Video</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm">Chụp ảnh doanh nghiệp</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm">Booking Media & PR</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-gray-400 hover:text-white hover:translate-x-1 inline-block transition-all text-sm">Cung cấp nhân sự sự kiện</a></li>
                    </ul>
                </div>
            @endif

            {{-- Cột 4: Kết nối mạng xã hội & Chứng nhận --}}
            <div class="col-span-1 sm:col-span-2 lg:col-span-1">
                <h3 class="text-white font-bold text-base uppercase tracking-wider mb-5">Kết nối với THT</h3>
                <div class="flex flex-wrap gap-3 mb-8">
                    @if($web->facebook_url)
                    <a href="{{ $web->facebook_url }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-[var(--color-social-facebook)] hover:text-white transition-colors" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f text-lg" aria-hidden="true"></i>
                    </a>
                    @endif
                    @if($web->youtube_url)
                    <a href="{{ $web->youtube_url }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-[var(--color-social-youtube)] hover:text-white transition-colors" aria-label="YouTube">
                        <i class="fa-brands fa-youtube text-lg" aria-hidden="true"></i>
                    </a>
                    @endif
                    @if($web->zalo_number)
                    <a href="https://zalo.me/{{ preg_replace('/[^0-9]/', '', $web->zalo_number) }}" target="_blank" rel="noopener noreferrer" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:bg-[var(--color-social-zalo)] hover:text-white transition-colors" aria-label="Zalo">
                        <i class="fa-solid fa-comment-dots text-lg" aria-hidden="true"></i>
                    </a>
                    @endif
                </div>
                
                {{-- Giả lập tem BCT --}}
                <h3 class="text-white font-bold text-base uppercase tracking-wider mb-4">Chứng nhận</h3>
                <img src="https://images.dmca.com/Badges/dmca_protected_sml_120m.png?ID=2848520d-886f-427f-94a2-14eb02fc92cc" alt="DMCA" class="h-6 object-contain opacity-70 hover:opacity-100 transition-opacity">
            </div>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="border-t border-gray-800/80">
        {{-- Chừa hai bên và phía dưới cho nút Zalo, gọi điện, về đầu trang --}}
        <div class="container mx-auto px-24 max-w-7xl py-10">
            <div class="flex flex-col items-center justify-center gap-4 text-center text-xs text-gray-500">
                <p>© {{ date('Y') }} <span class="text-gray-300 font-semibold">{{ config('app.name') }}</span>. Bảo lưu mọi quyền.</p>
                {{-- Trang nào đã viết thì mới hiện link, tránh dẫn khách tới trang 404 --}}
                @if($policyLinks !== [])
                <div class="flex items-center gap-4">
                    @foreach($policyLinks as $slug => $label)
                    @unless($loop->first)<span class="w-1 h-1 rounded-full bg-gray-700"></span>@endunless
                    <a href="{{ url($slug.'.html') }}" class="hover:text-white transition-colors">{{ $label }}</a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</footer>

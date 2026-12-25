<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

/** Chỉ mở trang, không ghi CSDL. */
class NotFoundPageTest extends TestCase
{
    /** GlobalSettingsProvider bỏ qua khi chạy console, nên phải khởi động ứng dụng như một lượt mở web thật. */
    protected function setUp(): void
    {
        $_SERVER['APP_RUNNING_IN_CONSOLE'] = 'false';

        try {
            parent::setUp();
        } finally {
            unset($_SERVER['APP_RUNNING_IN_CONSOLE']);
        }
    }

    /** Địa chỉ một đoạn đi qua route, địa chỉ nhiều đoạn không khớp route nào: cả hai đều phải ra trang của web. */
    #[TestWith(['/khong-co-trang-nay'])]
    #[TestWith(['/a/b/c/d'])]
    public function test_missing_url_shows_the_site_page(string $url): void
    {
        $this->get($url)
            ->assertNotFound()
            ->assertSee('<title>Không tìm thấy trang', false)
            ->assertSee('<h1>Không tìm thấy trang</h1>', false)
            ->assertSee('<a href="'.route('home').'">Về trang chủ</a>', false);
    }

    /** Địa chỉ quản trị sai không có thông tin công ty để dựng khung web: vẫn phải là 404, không được thành lỗi 500. */
    public function test_missing_url_without_site_settings_is_still_a_404(): void
    {
        $this->app['view']->share('business', null);

        $this->get('/admin-khong-co/a/b')
            ->assertNotFound()
            ->assertSee('Không tìm thấy trang')
            ->assertDontSee('not-found__links', false);
    }
}

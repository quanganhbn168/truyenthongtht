<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

/** Lịch đêm trên máy chủ gọi lệnh này với --path: tên và tham số không được đổi. */
class SitemapCommandTest extends TestCase
{
    use RefreshDatabase;

    /** RefreshDatabase xoá sạch CSDL: chỉ cho chạy trên SQLite trong bộ nhớ. */
    protected function beforeRefreshingDatabase(): void
    {
        $connection = config('database.default');

        if ($connection !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:') {
            $this->fail('Test này chỉ được chạy trên SQLite trong bộ nhớ.');
        }
    }

    /** Chỉ dựng bảng nội dung: migration cài đặt trong database/settings không chạy được trên CSDL trắng. */
    protected function migrateFreshUsing(): array
    {
        return ['--path' => 'database/migrations'];
    }

    #[TestWith(['sitemap:generate'])]
    #[TestWith(['seo:sitemap:generate'])]
    public function test_writes_active_content_to_the_given_path(string $command): void
    {
        Post::create(['title' => 'Bài hiện', 'slug' => 'bai-hien', 'is_active' => true]);
        Post::create(['title' => 'Bài ẩn', 'slug' => 'bai-an', 'is_active' => false]);
        $path = tempnam(sys_get_temp_dir(), 'sitemap');

        try {
            $this->artisan($command, ['--path' => $path])->assertSuccessful();
            $xml = (string) file_get_contents($path);
        } finally {
            unlink($path);
        }

        $this->assertStringContainsString('/bai-hien.html</loc>', $xml);
        $this->assertStringNotContainsString('/bai-an.html', $xml);
    }
}

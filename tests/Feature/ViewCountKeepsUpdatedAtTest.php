<?php

namespace Tests\Feature;

use App\Http\Controllers\SlugController;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

/** Có người xem thì lượt xem tăng, còn ngày sửa nội dung phải giữ nguyên. */
class ViewCountKeepsUpdatedAtTest extends TestCase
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

    public function test_viewing_a_post_keeps_its_updated_at(): void
    {
        $this->assertViewKeepsUpdatedAt(Post::create(['title' => 'Bài thử', 'slug' => 'bai-thu', 'is_active' => true]));
    }

    public function test_viewing_a_service_keeps_its_updated_at(): void
    {
        $this->assertViewKeepsUpdatedAt(Service::create(['name' => 'Dịch vụ thử', 'slug' => 'dich-vu-thu', 'is_active' => true]));
    }

    /** Cùng một khách mở lại bài thì không đếm thêm; khách khác mở thì đếm. */
    public function test_each_visitor_counts_once_per_post(): void
    {
        $post = Post::create(['title' => 'Bài thử', 'slug' => 'bai-thu', 'is_active' => true]);
        $session = $this->app['session.store'];

        $this->openPage($post);
        $this->assertSame(1, (int) $post->refresh()->view_count);

        $this->openPage($post);
        $this->assertSame(1, (int) $post->refresh()->view_count);

        $session->flush();
        $this->openPage($post);
        $this->assertSame(2, (int) $post->refresh()->view_count);
    }

    private function openPage(Post|Service $record): void
    {
        $request = Request::create('/'.$record->slug.'.html');
        $request->setLaravelSession($this->app['session.store']);
        $this->app->make(SlugController::class)->show($record->slug.'.html', $request);
    }

    private function assertViewKeepsUpdatedAt(Post|Service $record): void
    {
        $record->newQuery()->whereKey($record->getKey())->toBase()->update(['updated_at' => '2026-03-10 11:34:16']);

        $this->openPage($record);

        $record->refresh();
        $this->assertSame(1, (int) $record->view_count);
        $this->assertSame('2026-03-10 11:34:16', $record->getRawOriginal('updated_at'));
    }
}

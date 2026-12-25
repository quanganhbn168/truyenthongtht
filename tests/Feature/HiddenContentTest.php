<?php

namespace Tests\Feature;

use App\Http\Controllers\SlugController;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

/** Nội dung đã tắt trong quản trị thì có link cũ cũng không mở được. */
class HiddenContentTest extends TestCase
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

    #[TestWith([Post::class, 'title'])]
    #[TestWith([Service::class, 'name'])]
    public function test_only_active_content_opens(string $model, string $label): void
    {
        $record = $model::create([$label => 'Nội dung thử', 'slug' => 'noi-dung-thu', 'is_active' => true]);
        $this->assertTrue($this->opens('noi-dung-thu.html'));

        $record->update(['is_active' => false]);
        $this->assertFalse($this->opens('noi-dung-thu.html'));
        $this->assertFalse($this->opens('noi-dung-thu'));
    }

    private function opens(string $address): bool
    {
        $request = Request::create('/'.$address);
        $request->setLaravelSession($this->app['session.store']);

        try {
            $this->app->make(SlugController::class)->show($address, $request);
        } catch (NotFoundHttpException) {
            return false;
        }

        return true;
    }
}

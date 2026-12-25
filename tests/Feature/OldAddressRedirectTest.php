<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

/** Địa chỉ của web cũ phải tới bài đang có, không rơi xuống trang 404. */
class OldAddressRedirectTest extends TestCase
{
    #[TestWith(['bao-gia-dich-vu-thiet-ke-va-seo-web', 'bao-gia-dich-vu-thiet-ke-va-seo-web-chuyen-nghiep-bac-ninh-tht-media'])]
    #[TestWith(['bao-gia-khoa-hoc-chup-anh', 'bao-gia-khoa-hoc-chup-anh-bac-ninh-tron-goi-'])]
    #[TestWith(['khoa-hoc-chup-anh-bang-dien-thoai-58', 'khoa-hoc-chup-anh-bang-dien-thoai'])]
    #[TestWith(['bao-gia-khoa-hoc-chup-anh-1', 'bao-gia-khoa-hoc-chup-anh-bac-ninh-tron-goi-'])]
    #[TestWith(['khoa-hoc-chup-anh-bang-dien-thoai-58-1', 'khoa-hoc-chup-anh-bang-dien-thoai'])]
    public function test_old_address_moves_to_the_current_article(string $old, string $new): void
    {
        $this->get("/{$old}.html")->assertStatus(301)->assertRedirect("/{$new}.html");
        $this->get("/{$old}")->assertStatus(301)->assertRedirect("/{$new}.html");
    }
}

<?php

namespace Tests\Unit;

use App\Models\Branch;
use PHPUnit\Framework\TestCase;

class BranchHeadOfficeTest extends TestCase
{
    public function test_head_office_from_settings_is_listed_before_other_branches(): void
    {
        $list = Branch::withHeadOffice([new Branch(['name' => 'VP Từ Sơn', 'address' => 'Số 68', 'is_main' => 0])], 'Số 263');

        $this->assertSame(['Trụ sở chính: Số 263', 'VP Từ Sơn: Số 68'], $list->map(fn (object $item): string => $item->name.': '.$item->address)->all());
    }

    public function test_head_office_is_not_repeated_when_a_branch_is_already_the_main_one(): void
    {
        $list = Branch::withHeadOffice([new Branch(['name' => 'Trụ sở', 'address' => 'Số 263', 'is_main' => 1])], 'Số 263');

        $this->assertCount(1, $list);
    }

    public function test_head_office_is_shown_alone_when_there_is_no_branch(): void
    {
        $this->assertSame('Số 263', Branch::withHeadOffice([], 'Số 263')->first()->address);
        $this->assertTrue(Branch::withHeadOffice([], '')->isEmpty());
    }
}

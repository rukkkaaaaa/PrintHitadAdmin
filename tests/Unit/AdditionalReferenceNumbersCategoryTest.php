<?php

namespace Tests\Unit;

use App\Http\Controllers\GeneralController;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class AdditionalReferenceNumbersCategoryTest extends TestCase
{
    public function test_matrimonial_category_supports_additional_references(): void
    {
        $this->assertCategorySupportsAdditionalReferences([
            'category_name_en' => 'Matrimonial',
            'category_name_si' => '',
        ], true);
    }

    public function test_mangala_kinkini_category_supports_additional_references(): void
    {
        $this->assertCategorySupportsAdditionalReferences([
            'category_name_en' => 'Mangala Kinkini',
            'category_name_si' => '',
        ], true);
    }

    public function test_sinhala_matrimonial_category_supports_additional_references(): void
    {
        $this->assertCategorySupportsAdditionalReferences([
            'category_name_en' => '',
            'category_name_si' => 'මංගල යෝජනා',
        ], true);
    }

    public function test_other_categories_do_not_support_additional_references(): void
    {
        $this->assertCategorySupportsAdditionalReferences([
            'category_name_en' => 'Classified',
            'category_name_si' => '',
        ], false);
    }

    private function assertCategorySupportsAdditionalReferences(array $category, bool $expected): void
    {
        $query = Mockery::mock();
        $query->shouldReceive('select')
            ->once()
            ->with('category_name_en', 'category_name_si')
            ->andReturnSelf();
        $query->shouldReceive('where')
            ->once()
            ->with('id', 1)
            ->andReturnSelf();
        $query->shouldReceive('first')
            ->once()
            ->andReturn((object) $category);

        DB::shouldReceive('table')
            ->once()
            ->with('categories')
            ->andReturn($query);

        $this->assertSame(
            $expected,
            (new GeneralController())->shouldShowAdditionalReferenceNumbers(1)
        );
    }
}

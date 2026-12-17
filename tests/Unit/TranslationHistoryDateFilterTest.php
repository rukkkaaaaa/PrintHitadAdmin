<?php

namespace Tests\Unit;

use App\Http\Controllers\TranslationController;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Mockery;
use Tests\TestCase;

class TranslationHistoryDateFilterTest extends TestCase
{
    public function test_completed_translations_filters_by_translated_date_range(): void
    {
        Session::put('user', ['id' => 12, 'role' => 'team nalaka']);

        $paginator = (new LengthAwarePaginator([], 0, 20))->withQueryString();

        $query = Mockery::mock();
        $query->shouldReceive('leftJoin')->once()->andReturnSelf();
        $query->shouldReceive('where')->with('advertisements.publication', 'lahipita')->once()->andReturnSelf();
        $query->shouldReceive('whereNotNull')->with('advertisements.translation_requested_at')->once()->andReturnSelf();
        $query->shouldReceive('where')->with('advertisements.translated_advertisement_description_done', true)->once()->andReturnSelf();
        $query->shouldReceive('where')->with('advertisements.approved_by_admin_id', 12)->once()->andReturnSelf();
        $query->shouldReceive('where')
            ->with('advertisements.approved_at', '>=', '2026-12-10 00:00:00')
            ->once()
            ->andReturnSelf();
        $query->shouldReceive('where')
            ->with('advertisements.approved_at', '<', '2026-12-18 00:00:00')
            ->once()
            ->andReturnSelf();
        $query->shouldReceive('orderByDesc')->with('advertisements.approved_at')->once()->andReturnSelf();
        $query->shouldReceive('select')->once()->andReturnSelf();
        $query->shouldReceive('paginate')->with(20)->once()->andReturn($paginator);

        DB::shouldReceive('table')
            ->once()
            ->with('advertisements')
            ->andReturn($query);

        $request = Request::create('/advertisements/lahipita/translate/history', 'GET', [
            'translated_date_from' => '2026-12-10',
            'translated_date_to' => '2026-12-17',
        ]);

        $view = (new TranslationController())->completedByCurrentUser($request);

        $this->assertSame('translations.completed', $view->name());
        $this->assertSame('2026-12-10', $view->getData()['translatedDateFrom']);
        $this->assertSame('2026-12-17', $view->getData()['translatedDateTo']);
    }

    public function test_completed_translations_swaps_reversed_date_range(): void
    {
        Session::put('user', ['id' => 12, 'role' => 'team nalaka']);

        $paginator = (new LengthAwarePaginator([], 0, 20))->withQueryString();

        $query = Mockery::mock();
        $query->shouldReceive('leftJoin')->once()->andReturnSelf();
        $query->shouldReceive('where')->with('advertisements.publication', 'lahipita')->once()->andReturnSelf();
        $query->shouldReceive('whereNotNull')->with('advertisements.translation_requested_at')->once()->andReturnSelf();
        $query->shouldReceive('where')->with('advertisements.translated_advertisement_description_done', true)->once()->andReturnSelf();
        $query->shouldReceive('where')->with('advertisements.approved_by_admin_id', 12)->once()->andReturnSelf();
        $query->shouldReceive('where')
            ->with('advertisements.approved_at', '>=', '2026-12-01 00:00:00')
            ->once()
            ->andReturnSelf();
        $query->shouldReceive('where')
            ->with('advertisements.approved_at', '<', '2026-12-18 00:00:00')
            ->once()
            ->andReturnSelf();
        $query->shouldReceive('orderByDesc')->with('advertisements.approved_at')->once()->andReturnSelf();
        $query->shouldReceive('select')->once()->andReturnSelf();
        $query->shouldReceive('paginate')->with(20)->once()->andReturn($paginator);

        DB::shouldReceive('table')
            ->once()
            ->with('advertisements')
            ->andReturn($query);

        $request = Request::create('/advertisements/lahipita/translate/history', 'GET', [
            'translated_date_from' => '2026-12-17',
            'translated_date_to' => '2026-12-01',
        ]);

        $view = (new TranslationController())->completedByCurrentUser($request);

        $this->assertSame('2026-12-01', $view->getData()['translatedDateFrom']);
        $this->assertSame('2026-12-17', $view->getData()['translatedDateTo']);
    }
}

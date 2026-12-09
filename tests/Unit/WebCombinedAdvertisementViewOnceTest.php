<?php

namespace Tests\Unit;

use App\Http\Controllers\GeneralController;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Mockery;
use Tests\TestCase;

class WebCombinedAdvertisementViewOnceTest extends TestCase
{
    public function test_team_users_only_see_unviewed_web_combined_ads(): void
    {
        Session::put('user', ['id' => 8, 'role' => 'team nalaka']);

        $query = Mockery::mock();
        $query->shouldReceive('join')->times(2)->andReturnSelf();
        $query->shouldReceive('leftJoin')->once()->andReturnSelf();
        $query->shouldReceive('where')->times(2)->andReturnSelf();
        $query->shouldReceive('whereNotNull')->times(2)->andReturnSelf();
        $query->shouldReceive('select')->once()->andReturnSelf();
        $query->shouldReceive('whereNull')
            ->once()
            ->with('advertisements.viewed_by_admin_id')
            ->andReturnSelf();
        $query->shouldReceive('orderByDesc')->once()->andReturnSelf();
        $query->shouldReceive('paginate')
            ->once()
            ->with(30)
            ->andReturn(new LengthAwarePaginator([], 0, 30));

        DB::shouldReceive('table')
            ->once()
            ->with('advertisements')
            ->andReturn($query);
        DB::shouldReceive('raw')
            ->once()
            ->andReturn('category expression');

        $view = (new GeneralController())->getWebCombinedAdvertisements(Request::create('/web-combined-ads'));

        $this->assertSame('advertisements.web_combined', $view->name());
    }

    public function test_previously_viewed_web_combined_ad_cannot_be_retrieved_again(): void
    {
        Session::put('user', ['id' => 8]);

        $query = Mockery::mock();
        $query->shouldReceive('where')
            ->once()
            ->with('id', 15)
            ->andReturnSelf();
        $query->shouldReceive('where')
            ->once()
            ->with('publication', 'hitad_print')
            ->andReturnSelf();
        $query->shouldReceive('first')
            ->once()
            ->andReturn((object) [
                'id' => 15,
                'approved_by_admin_id' => 2,
                'approved_at' => '2026-01-01 10:00:00',
                'viewed_by_admin_id' => 5,
                'web_combined_ad_hitadlk' => 1,
            ]);

        DB::shouldReceive('table')
            ->once()
            ->with('advertisements')
            ->andReturn($query);

        $response = (new GeneralController())->viewHitadWebCombinedAdvertisementOnce(15);

        $this->assertSame(302, $response->getStatusCode());
        $this->assertSame(
            'This advertisement has already been viewed and cannot be retrieved again.',
            session('error')
        );
    }
}

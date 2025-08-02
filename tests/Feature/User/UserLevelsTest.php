<?php

namespace Tests\Feature\User;

use App\Helpers\UserActionHelper;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\DB;
use Modules\User\Models\User;
use Modules\User\Tests\Seeders\UserSeeder;
use Tests\Feature\Publication\PublicationTrait;
use Tests\TestCase;

class UserLevelsTest extends TestCase
{
    use DatabaseTruncation;
    use PublicationTrait;

    protected function migrateFreshUsing(): array
    {
        return parent::migrateFreshUsing();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(UserSeeder::class);

        $this->user1 = 401;
        $this->user2 = 402;
        $this->user3 = 403;
        $this->user4 = 404;
        $this->user5 = 405;
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function test_post_global_life(): void
    {
        /*  1-st level */
        DB::table('users')
            ->where('id', $this->user1)
            ->update(['created_at' => now()->subMonths(3)]);

        $userOneLvl = User::find($this->user1);
        $countMonth = self::chechCountMonth($userOneLvl->created_at);

        UserActionHelper::handleLevel($userOneLvl, 'global.life', $countMonth);

        $user_1_lvl = $this->getUserLevels($this->user1);
        $this->assertEquals(1, $user_1_lvl['global']['life']);

        /*  2-st level */
        DB::table('users')
            ->where('id', $this->user2)
            ->update(['created_at' => now()->subMonths(7)]);

        $userTwoLvl = User::find($this->user2);
        $countMonth = self::chechCountMonth($userTwoLvl->created_at);

        UserActionHelper::handleLevel($userTwoLvl, 'global.life', $countMonth);

        $user_2_lvl = $this->getUserLevels($this->user2);
        $this->assertEquals(2, $user_2_lvl['global']['life']);

        /*  No level */
        $userNoLvl = User::find($this->user3);
        $countMonth = self::chechCountMonth($userNoLvl->created_at);

        UserActionHelper::handleLevel($userNoLvl, 'global.life', $countMonth);

        $user_no_lvl = $this->getUserLevels($this->user3);
        $this->assertNull($user_no_lvl);
    }

    public static function chechCountMonth($createdAt): ?int
    {
        $now = Carbon::now();
        $someDate = Carbon::parse($createdAt);

        return $now->diffInMonths($someDate);
    }
}

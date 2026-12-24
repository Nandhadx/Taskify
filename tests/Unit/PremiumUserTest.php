<?php

namespace Tests\Unit;

use App\Models\PremiumUser;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PremiumUserTest extends TestCase
{
    public function test_active_scope_uses_expiration_instead_of_a_status_column(): void
    {
        Carbon::setTestNow('2026-12-22 12:00:00');

        try {
            $sql = PremiumUser::query()
                ->where('user_id', 109)
                ->active()
                ->toSql();

            $this->assertStringNotContainsString('status', $sql);
            $this->assertSame(2, substr_count($sql, 'expires_at'));
        } finally {
            Carbon::setTestNow();
        }
    }
}

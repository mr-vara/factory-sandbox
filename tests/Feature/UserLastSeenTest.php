<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserLastSeenTest extends TestCase
{
    use RefreshDatabase;

    public function test_last_seen_at_persists_and_casts_to_carbon_when_created_with_a_timestamp(): void
    {
        $lastSeenAt = '2026-11-30 12:34:56';

        $user = User::create([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'password',
            'last_seen_at' => $lastSeenAt,
        ]);

        $this->assertSame(
            $lastSeenAt,
            DB::table('users')->where('email', 'ada@example.com')->value('last_seen_at'),
            'users.last_seen_at must persist the given timestamp in the database.',
        );

        $this->assertInstanceOf(CarbonInterface::class, $user->last_seen_at);
        $this->assertSame($lastSeenAt, $user->last_seen_at->format('Y-m-d H:i:s'));

        $fresh = User::query()->where('email', 'ada@example.com')->firstOrFail();

        $this->assertInstanceOf(CarbonInterface::class, $fresh->last_seen_at);
        $this->assertSame($lastSeenAt, $fresh->last_seen_at->format('Y-m-d H:i:s'));
    }

    public function test_last_seen_at_persists_as_null_when_created_without_a_timestamp(): void
    {
        $user = User::create([
            'name' => 'Grace Hopper',
            'email' => 'grace@example.com',
            'password' => 'password',
            'last_seen_at' => null,
        ]);

        $this->assertNull(DB::table('users')->where('email', 'grace@example.com')->value('last_seen_at'));
        $this->assertNull($user->last_seen_at);

        $fresh = User::query()->where('email', 'grace@example.com')->firstOrFail();

        $this->assertNull($fresh->last_seen_at);
    }

    public function test_existing_users_columns_are_untouched(): void
    {
        foreach ([
            'id',
            'name',
            'email',
            'email_verified_at',
            'password',
            'remember_token',
            'created_at',
            'updated_at',
        ] as $column) {
            $this->assertTrue(
                Schema::hasColumn('users', $column),
                "Column {$column} must still exist on the users table.",
            );
        }
    }
}

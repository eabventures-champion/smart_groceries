<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\User;
use App\Rules\ValidPersonName;
use Illuminate\Console\Command;

class PruneUnverifiedUsers extends Command
{
    protected $signature = 'users:prune-unverified
        {--hours= : Hours before an unverified inactive account is pruned (default from config)}
        {--spam : Also prune recent inactive unverified accounts whose name fails human-name validation}
        {--dry-run : Preview matching accounts without deleting}';

    protected $description = 'Remove stale or bot-created unverified inactive user accounts safely.';

    public function handle(): int
    {
        $hoursOption = $this->option('hours');
        $hours = $hoursOption !== null && $hoursOption !== ''
            ? max(0, (int) $hoursOption)
            : max(1, (int) config('registration_protection.unverified_prune_hours', 48));

        $cutoff = now()->subHours($hours);
        $includeSpam = (bool) $this->option('spam');
        $dryRun = (bool) $this->option('dry-run');

        $candidates = User::query()
            ->where('role', 'user')
            ->where('status', 'inactive')
            ->whereNull('email_verified_at')
            ->whereNotIn('id', Order::query()->select('user_id')->whereNotNull('user_id'))
            ->orderBy('id')
            ->get(['id', 'name', 'email', 'created_at']);

        $toDelete = $candidates->filter(function (User $user) use ($cutoff, $includeSpam): bool {
            $isExpired = $user->created_at !== null && $user->created_at->lessThanOrEqualTo($cutoff);
            if ($isExpired) {
                return true;
            }

            return $includeSpam && !ValidPersonName::isValid($user->name);
        })->values();

        if ($toDelete->isEmpty()) {
            $this->info('No unverified inactive accounts matched the pruning criteria.');

            return self::SUCCESS;
        }

        if ($dryRun) {
            $this->warn(sprintf('Dry run: %d unverified account(s) would be deleted.', $toDelete->count()));
            $this->table(
                ['ID', 'Name', 'Email', 'Created At'],
                $toDelete->take(25)->map(fn (User $user) => [
                    $user->id,
                    mb_strimwidth((string) $user->name, 0, 50, '...'),
                    $user->email,
                    $user->created_at ? $user->created_at->toDateTimeString() : 'N/A',
                ])->all()
            );

            return self::SUCCESS;
        }

        $deleted = User::query()
            ->whereIn('id', $toDelete->pluck('id'))
            ->delete();

        $this->info(sprintf('Pruned %d unverified inactive account(s).', $deleted));

        return self::SUCCESS;
    }
}

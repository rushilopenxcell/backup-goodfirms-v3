<?php

namespace App\Console\Commands;

use Exception;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Command\Command as SymfonyCommand;

class ClearLogs extends Command
{
    protected $signature = 'log:clear';

    public function handle(): int
    {
        $timestamp = Carbon::now()->subDays(548)->timestamp;
        $this->clearVisitWebsiteLogs($timestamp);
        $this->clearProfileViewLogs($timestamp);

        return SymfonyCommand::SUCCESS;
    }

    private function clearVisitWebsiteLogs(int $timestamp): void
    {
        $connection = DB::connection('mongodb');
        $connection
            ->table('visit-website-event')
            ->where('created', '<', $timestamp)
            ->orderBy('id')
            ->chunk(500, function($logs) use($connection) {

                if (is_collection($logs)) {
                    $logs = $logs->toArray();
                }

                if(!empty($logs)) {
                    try {
                        $insertedLogs = $connection->table('visit-website-event-backup')->raw(static function ($collection) use ($logs) {
                            return $collection->insertMany(array_values($logs));
                        });

                        if ($insertedLogs->getInsertedCount()) {
                            $connection->table('visit-website-event')
                                ->whereIn('id', $insertedLogs->getInsertedIds())
                                ->delete();
                        }
                    } catch (Exception) {
                    }
                }
            });
    }

    private function clearProfileViewLogs(int $timestamp): void
    {
        $connection = DB::connection('mongodb');
        $connection
            ->table('sessions')
            ->where('request_time', '<', $timestamp)
            ->orderBy('id')
            ->chunk(500, function($logs) use($connection) {

                if (is_collection($logs)) {
                    $logs = $logs->toArray();
                }

                if(!empty($logs)) {
                    try {
                        $insertedLogs = $connection->table('sessions-backup')->raw(static function ($collection) use ($logs) {
                            return $collection->insertMany(array_values($logs));
                        });

                        if ($insertedLogs->getInsertedCount()) {
                            $connection->table('sessions')
                                ->whereIn('id', $insertedLogs->getInsertedIds())
                                ->delete();
                        }
                    } catch (Exception) {
                    }
                }
            });
    }
}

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
            ->collection('visit-website-event')
            ->where('created', '<', $timestamp)
            ->orderBy('_id')
            ->chunk(500, function($logs) use($connection) {

                if (is_collection($logs)) {
                    $logs = $logs->toArray();
                }

                if(!empty($logs)) {
                    try {
                        $insertedLogs = $connection->collection('visit-website-event-backup')->raw(static function ($collection) use ($logs) {
                            return $collection->insertMany(array_values($logs));
                        });

                        if ($insertedLogs->getInsertedCount()) {
                            $connection->collection('visit-website-event')
                                ->whereIn('_id', $insertedLogs->getInsertedIds())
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
            ->collection('sessions')
            ->where('request_time', '<', $timestamp)
            ->orderBy('_id')
            ->chunk(500, function($logs) use($connection) {

                if (is_collection($logs)) {
                    $logs = $logs->toArray();
                }

                if(!empty($logs)) {
                    try {
                        $insertedLogs = $connection->collection('sessions-backup')->raw(static function ($collection) use ($logs) {
                            return $collection->insertMany(array_values($logs));
                        });

                        if ($insertedLogs->getInsertedCount()) {
                            $connection->collection('sessions')
                                ->whereIn('_id', $insertedLogs->getInsertedIds())
                                ->delete();
                        }
                    } catch (Exception) {
                    }
                }
            });
    }
}

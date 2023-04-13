<?php

namespace App\Console\Commands;

use App\Models\Review;
use App\Models\ReviewReminderLog;
use App\Models\SoftwareReview;
use App\Notifications\User\ReviewReminder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;


class SendReviewReminderEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'review:remind';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send an automated reminder to reviewers at certain intervals to remind them to finish their review.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $serviceReviews = Review::where('step', '<', 2 )->where('publish_status', 0)->where('is_abandoned', 0)->get();
        $softwareReviews = SoftwareReview::where('step', '<', 2 )->where('is_active', 0)->where(function ($query){
            $query->where('is_abandoned', 'exists', false)->orWhere('is_abandoned', false);
        })->get();
        foreach ($serviceReviews as $review)
        {
            /** @var Review $review */
            $log = $review->reviewReminderLog();
            if(is_null($log))
            {
                $data = [
                    'review_id' => $review->id ?? null,
                    'reviewer_id' => $review->reviewer_id ?? null,
                    'reminder_count' => 0,
                ];
                $log = ReviewReminderLog::create($data);

            }
            $log->manageReminders($review);


        }

        foreach ($softwareReviews as $review)
        {
            /** @var SoftwareReview $review */
            $log = $review->reviewReminderLog();
            if(is_null($log))
            {
                $data = [
                    'review_id' => $review->_id ?? null,
                    'reviewer_id' => (int)$review->reviewer_id ?? null,
                    'reminder_count' => 0,
                ];
                $log = ReviewReminderLog::create($data);

            }

                $log->manageReminders($review);


        }
        return Command::SUCCESS;
    }
}

<?php

namespace App\Models;

use App\Notifications\Admin\ReviewAbandoned;
use App\Notifications\User\ReviewReminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

/**
 * Class ReviewReminderLog
 * @package App\Models
 *
 * @property string|int review_id
 * @property string|int reviewer_id
 * @property int reminder_count
 */
class ReviewReminderLog extends MongoApp
{

    protected $fillable = [
        'review_id',
        'reviewer_id',
        'reminder_count',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->created = strtotime(date("Y-m-d H:i:s"));
            $model->updated = strtotime(date("Y-m-d H:i:s"));
        });

    }

    public function manageReminders(Review|SoftwareReview $review)
    {
        if ($this->reminder_count == 0 || Carbon::parse($this->updated)->diffInWeeks(now()) == 1)
        {
            $log = ['review_id' => $this->review_id, 'reviewer_id' => $this->reviewer_id, 'reminder_count' => $this->reminder_count+1];
            $adminEmail = $review instanceof Review? config('global.mail_addresses.ReviewAbandoned.service', 'info@goodfirms.co') : config('global.mail_addresses.ReviewAbandoned.software', 'info@goodfirms.co');
            if ($this->reminder_count < config('global.REVIEW_REMINDER_COUNT'))
            {
                Log::build([
                    'driver' => 'daily',
                    'path' => storage_path('logs/reminder.log'),
                ])->info('Reviewer Reminder Notification', $log);
                Notification::route('mail', $review->client_email)
                    ->notify(new ReviewReminder($review, $adminEmail));
                $this->increment('reminder_count');
            }
            else
            {
                Log::build([
                    'driver' => 'daily',
                    'path' => storage_path('logs/reminder.log'),
                ])->info('Admin Notification', $log);
                Notification::route('mail', $adminEmail)
                    ->notify(new ReviewAbandoned($review));
                $review->is_abandoned = true;
                $review->save();
            }
        }

    }
}

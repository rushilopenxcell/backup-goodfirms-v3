<?php

namespace App\Models;

use App\Notifications\Admin\ReviewAbandoned;
use App\Notifications\User\ReviewReminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Console\Output\ConsoleOutput;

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
            $adminEmail = $review instanceof Review? config('global.mail_addresses.ReviewAbandoned.service', 'info@goodfirms.co') : config('global.mail_addresses.ReviewAbandoned.software', 'info@goodfirms.co');
            if ($this->reminder_count < config('global.REVIEW_REMINDER_COUNT'))
            {
                Notification::route('mail', $review->client_email)
                    ->notify(new ReviewReminder($review, $adminEmail));
                $this->increment('reminder_count');
            }
            else
            {
                Notification::route('mail', $adminEmail)
                    ->notify(new ReviewAbandoned($review));
                $review->is_abandoned = true;
                $review->save();
            }
        }

    }
}

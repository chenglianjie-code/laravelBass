<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reply;
use App\Models\Topic;
use App\Models\User;

class RepliesTableSeeder extends Seeder
{
    public function run()
    {
        $topicIds = Topic::query()->pluck('id');
        $userIds = User::query()->pluck('id');

        if ($topicIds->isEmpty() || $userIds->isEmpty()) {
            throw new \RuntimeException('创建回复数据前，需要先创建用户和话题。');
        }

        Reply::factory()
            ->count(10)
            ->state(fn () => [
                'topic_id' => $topicIds->random(),
                'user_id' => $userIds->random(),
            ])
            ->create();

        Topic::with('replies')->get()->each(function (Topic $topic) {
            $latestReply = $topic->replies->sortByDesc('id')->first();
            $topic->reply_count = $topic->replies->count();
            $topic->last_reply_user_id = $latestReply?->user_id ?? 0;
            $topic->save();
        });
    }
}


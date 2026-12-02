<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use App\Models\Topic;
use App\Http\Requests\ReplyRequest;
use Illuminate\Support\Facades\DB;

class RepliesController extends Controller
{
    public function store(ReplyRequest $request)
    {
        $validated = $request->validated();
        $user = $request->user();

        $topic = Topic::findOrFail($validated['topic_id']);

        $reply = DB::transaction(function () use ($topic, $validated, $user) {
            $reply = new Reply(['content' => $validated['content']]);
            $reply->user()->associate($user);
            $topic->replies()->save($reply);

            $topic->increment('reply_count');
            $topic->last_reply_user_id = $user->id;
            $topic->save();

            return $reply;
        });

        return redirect()
            ->route('topics.show', $topic)
            ->with('message', '回复发表成功！')
            ->withFragment('reply' . $reply->id);
    }
}

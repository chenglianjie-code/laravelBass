<?php

namespace App\Http\Requests;

class ReplyRequest extends Request
{
    public function rules()
    {
        return [
            'topic_id' => ['required', 'integer', 'exists:topics,id'],
            'content' => ['required', 'string', 'min:3', 'max:20000'],
        ];
    }

    public function messages()
    {
        return [
            'topic_id.required' => '回复对应的话题不存在。',
            'topic_id.exists' => '这个话题已经不存在了，请刷新页面后重试。',
            'content.required' => '请填写回复内容。',
            'content.min' => '回复内容至少需要 3 个字符。',
            'content.max' => '回复内容不能超过 20000 个字符。',
        ];
    }
}

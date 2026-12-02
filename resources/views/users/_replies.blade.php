@if ($replies->isNotEmpty())
  <ul class="profile-reply-list">
    @foreach ($replies as $reply)
      <li class="profile-reply-row">
        @if ($reply->topic)
          <a
            class="profile-reply-topic"
            href="{{ route('topics.show', $reply->topic_id) }}#reply{{ $reply->id }}"
          >{{ $reply->topic->title }}</a>
        @else
          <span class="profile-reply-topic profile-reply-topic-unavailable">原话题已不存在</span>
        @endif

        <p class="profile-reply-content">{!! nl2br(e($reply->content)) !!}</p>
        <time class="profile-reply-meta" datetime="{{ $reply->created_at->toIso8601String() }}">
          回复于 {{ $reply->created_at->diffForHumans() }}
        </time>
      </li>
    @endforeach
  </ul>

  @if ($replies->hasPages())
    <div class="profile-activity-pagination">
      {{ $replies->onEachSide(1)->links('pagination::default') }}
    </div>
  @endif
@else
  <p class="profile-activity-empty">暂时还没有回复。</p>
@endif

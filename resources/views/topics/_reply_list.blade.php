<div class="topic-reply-list" aria-labelledby="topic-reply-list-title">
  <div class="topic-reply-list-heading">
    <h2 id="topic-reply-list-title">全部回复</h2>
    <span>{{ $replies->total() }} 条</span>
  </div>

  @forelse ($replies as $reply)
    <article class="topic-reply-item" id="reply{{ $reply->id }}">
      <a class="topic-reply-avatar" href="{{ route('users.show', $reply->user_id) }}" aria-label="查看 {{ $reply->user->name }} 的主页">
        <span aria-hidden="true">{{ mb_substr($reply->user->name, 0, 1) }}</span>
        @if ($reply->user->avatar_url)
          <img src="{{ $reply->user->avatar_url }}" alt="" onerror="this.remove()">
        @endif
      </a>

      <div class="topic-reply-main">
        <div class="topic-reply-meta">
          <a href="{{ route('users.show', $reply->user_id) }}">{{ $reply->user->name }}</a>
          <time datetime="{{ $reply->created_at->toIso8601String() }}" title="{{ $reply->created_at }}">
            {{ $reply->created_at->diffForHumans() }}
          </time>
          @can('destroy', $reply)
            <form
              class="topic-reply-delete-form"
              action="{{ route('replies.destroy', $reply) }}"
              method="POST"
              onsubmit="return confirm('确定删除这条回复吗？');"
            >
              @csrf
              @method('DELETE')
              <button type="submit" aria-label="删除这条回复">删除</button>
            </form>
          @endcan
        </div>
        <div class="topic-reply-content">{!! nl2br(e($reply->content)) !!}</div>
      </div>
    </article>
  @empty
    <p class="topic-reply-empty">还没有回复，来发表第一条吧。</p>
  @endforelse

  @if ($replies->hasPages())
    <div class="topic-reply-pagination">
      {{ $replies->onEachSide(1)->links('pagination::default') }}
    </div>
  @endif
</div>

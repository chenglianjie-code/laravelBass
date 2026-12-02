<div class="topic-reply-form" id="reply-form">
  <div class="topic-reply-heading">
    <div>
      <p class="topic-reply-eyebrow">JOIN THE DISCUSSION</p>
      <h2>发表回复</h2>
    </div>
  </div>

  @auth
    <form action="{{ route('replies.store') }}" method="POST">
      @csrf
      <input type="hidden" name="topic_id" value="{{ $topic->id }}">

      <label class="sr-only" for="reply-content">回复内容</label>
      <textarea
        class="form-control topic-reply-input @error('content') is-invalid @enderror"
        id="reply-content"
        name="content"
        rows="5"
        maxlength="20000"
        placeholder="写下你的想法，友善交流更有收获……"
        required
      >{{ old('content') }}</textarea>
      @error('content')
        <p class="invalid-feedback d-block" role="alert">{{ $message }}</p>
      @enderror

      <div class="topic-reply-form-footer">
        <span>回复至少 3 个字符，最多 20000 个字符</span>
        <button class="topic-button topic-button-primary" type="submit">发表回复</button>
      </div>
    </form>
  @else
    <p class="topic-reply-login">
      <a href="{{ route('login') }}">登录</a>后即可发表回复。
    </p>
  @endauth
</div>

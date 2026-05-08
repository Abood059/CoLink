<!DOCTYPE html>
<html>
<head><title>صندوق الوارد</title></head>
<body>
    <h1>صندوق الوارد</h1>
    <p>مسجل الدخول: {{ auth()->user()->name }}</p>
    <ul>
    @forelse($inboxes as $thread)
        <li>
            <a href="{{ url('/chat/'.$thread->withUser->id) }}">
                محادثة مع {{ $thread->withUser->name }}
            </a>
            <br>
            <small>{{ $thread->thread->message }}</small>
        </li>
    @empty
        <li>لا توجد محادثات بعد.</li>
    @endforelse
    </ul>
</body>
</html>
@extends('layouts.app')

@section('content')

<div id="app">

    @include('component.navigation')

    @include('component.serve.message')

    @include('component.logoutbanner')

    @include('component.toolbar')

    <div class="container animate__animated animate__fadeInUp animate__delay-1s">
        <div class="section">
            <h4 class="center-align">通知中心</h4>
            <div class="divider"></div>
        </div>

        <div class="card z-depth-1">
            <div class="card-content">
                <span class="card-title"><i class="material-icons left">tune</i>通知偏好與篩選</span>
                <form action="{{ route('notifications.preferences.update') }}" method="POST" class="row">
                    @csrf
                    @method('PUT')
                    <div class="col s12 m4">
                        <label>
                            <input type="checkbox" name="email_enabled" value="1" @checked($preferences['email_enabled'])>
                            <span>郵件通知</span>
                        </label>
                    </div>
                    <div class="col s12 m4">
                        <label>
                            <input type="checkbox" name="browser_enabled" value="1" @checked($preferences['browser_enabled'])>
                            <span>瀏覽器即時通知</span>
                        </label>
                        <button type="button" id="enable-browser-notifications" class="btn-flat">允許瀏覽器通知</button>
                    </div>
                    <div class="col s12">
                        @foreach (['bulletin' => '公告', 'comment' => '留言', 'activity' => '活動', 'file' => '檔案', 'post' => '貼文', 'article' => '文章', 'opinion' => '議題', 'work' => '作品', 'video' => '影片'] as $value => $label)
                            <label style="margin-right: 18px;">
                                <input type="checkbox" name="types[]" value="{{ $value }}" @checked(in_array($value, $preferences['types'], true))>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <div class="col s12" style="margin-top: 12px;">
                        <button class="btn brown" type="submit">儲存偏好</button>
                    </div>
                </form>

                <form action="{{ route('notifications.index') }}" method="GET" class="row">
                    <div class="input-field col s12 m6">
                        <select name="type">
                            @foreach (['all' => '全部類型', 'bulletin' => '公告', 'comment' => '留言', 'activity' => '活動', 'file' => '檔案', 'post' => '貼文', 'article' => '文章', 'opinion' => '議題', 'work' => '作品', 'video' => '影片'] as $value => $label)
                                <option value="{{ $value }}" @selected(($type ?: 'all') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <label>通知類型</label>
                    </div>
                    <div class="input-field col s12 m6">
                        <select name="read">
                            @foreach (['all' => '全部狀態', 'unread' => '未讀', 'read' => '已讀'] as $value => $label)
                                <option value="{{ $value }}" @selected(($read ?: 'all') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <label>閱讀狀態</label>
                    </div>
                    <div class="col s12">
                        <button class="btn waves-effect waves-light" type="submit">套用篩選</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="right-align mb-3">
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                <button class="btn waves-effect waves-light red lighten-1 z-depth-1" type="submit">
                    <i class="material-icons left">done_all</i> 標記全部為已讀
                </button>
            </form>
        </div>
        <div class="center-align">
            {{ $notifications->links('vendor.pagination.materialize') }}
        </div>
        @forelse ($notifications as $notification)
            <div class="card z-depth-1 @if($notification->read_at === null) red lighten-5 @else white @endif">
                <div class="card-content">
                    <span class="card-title">
                        <b>
                            <i class="material-icons left">{{ $notification->read_at === null ? 'notifications_active' : 'notifications_none' }}</i>
                            {{ $notification->data['title'] }}
                        </b>
                    </span>
                    <h5>
                        <strong>資源類型：</strong> {{ $notification->data['resource_type'] }}
                    </h5>
                    <h5>
                        <strong>原因：</strong> {{ $notification->data['reason'] }}
                    </h5>
                    @if (! empty($notification->data['category']))
                        <h5><strong>分類：</strong> {{ $notification->data['category'] }}</h5>
                    @endif
                    <h5 class="grey-text text-darken-1 right" style="margin-top: 10px;">
                        <i class="material-icons tiny">access_time</i> 發送時間：{{ $notification->created_at->diffForHumans() }}
                    </h5>
                    <br><br>
                    @if ($notification->read_at === null)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                            @csrf
                            <button class="btn-small waves-effect waves-light brown" type="submit">
                                標記已讀並查看
                            </button>
                        </form>
                    @elseif (! empty($notification->data['url']))
                        <a class="btn-small waves-effect waves-light brown" href="{{ $notification->data['url'] }}">查看內容</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="card-panel grey lighten-4 center-align">
                <i class="material-icons large grey-text">notifications_off</i>
                <h6 class="grey-text">沒有任何通知</h6>
            </div>
        @endforelse
        <div class="center-align">
            {{ $notifications->links('vendor.pagination.materialize') }}
        </div>
    </div>

    <br>

    @include('component.contact')

    <br>

    @include('component.footer')

</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof M !== 'undefined') {
            M.FormSelect.init(document.querySelectorAll('select'));
        }

        var button = document.getElementById('enable-browser-notifications');
        if (button) {
            button.addEventListener('click', function () {
                if (!('Notification' in window)) {
                    M.toast({html: '此瀏覽器不支援桌面通知'});
                    return;
                }

                Notification.requestPermission().then(function (permission) {
                    M.toast({html: permission === 'granted' ? '瀏覽器通知已允許' : '瀏覽器通知未允許'});
                });
            });
        }
    });
</script>
@endsection

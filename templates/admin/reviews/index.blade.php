@extends('admin.layout')
@section('title', 'رضایت مشتریان')
@section('content')
  <div class="page-head fly-item">
    <div>
      <h1>نظرهای مشتریان</h1>
      <p>نظرهای تازه بعد از تایید شما در صفحه اصلی نمایش داده می‌شوند.</p>
    </div>
    <div class="page-head-actions">
      <a class="btn {{ $published ? 'btn-ghost' : 'btn-primary' }}" href="{{ route('admin.reviews.index') }}">در انتظار بررسی</a>
      <a class="btn {{ $published ? 'btn-primary' : 'btn-ghost' }}" href="{{ route('admin.reviews.index', ['status' => 'published']) }}">منتشرشده</a>
    </div>
  </div>
  @if(session('error'))
    <p role="alert">{{ session('error') }}</p>
  @endif
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>مشتری</th><th>پروژه</th><th>امتیاز</th><th>نظر</th><th>عملیات</th></tr></thead>
      <tbody>
        @forelse($items as $item)
          <tr>
            <td><strong>{{ $item['first_name'].' '.$item['last_name'] }}</strong><small>{{ \Illuminate\Support\Carbon::parse($item['submitted_at'])->timezone('Asia/Tehran')->format('Y/m/d H:i') }}</small></td>
            <td>{{ $item['project'] }}</td>
            <td>{{ $item['rating'] }} از ۵</td>
            <td><p dir="auto" style="white-space:pre-wrap;overflow-wrap:anywhere;min-width:16ch">{{ $item['review'] }}</p></td>
            <td>
              <form method="post" action="{{ route('admin.reviews.update', ['review' => $item['id']]) }}">
                @csrf
                <button class="btn btn-ghost btn-sm" type="submit" name="status" value="{{ $published ? 'pending' : 'published' }}">
                  {{ $published ? 'برداشتن از سایت' : 'تایید و انتشار' }}
                </button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5"><div class="empty empty-soft">هنوز نظری در این بخش نیست.</div></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  {{ $items->links() }}
@endsection

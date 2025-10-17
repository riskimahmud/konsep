<div class="wow zoomIn container text-center">
    @foreach ($data as $item)
    <a href="{{ route('member.category.index', $item->slug) }}" class="btn bg-{{ ApplicationHelper::color() }} border-{{ ApplicationHelper::color() }}">
        <img class="img-fluid rounded-lg" src="{{ $item->photo_url == '-' ? asset('/storage/website/alfaicon.svg') : asset('/storage/thumbnail/' . $item->photo_url) }}" alt="{{ ApplicationHelper::company_name() }}" height="40" width="auto"><br><b>{{$item->title}}</b>
      </a>
      &nbsp;
    @endforeach
</div>

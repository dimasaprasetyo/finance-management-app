@props(['items'])

@if (!empty($items))
<nav aria-label="breadcrumb">
  <ol class="breadcrumb breadcrumb-style1">
    
    @foreach ($items as $item)
      
      @if (isset($item['link']))
        <li class="breadcrumb-item">
          <a href="{{ $item['link'] }}">{{ $item['name'] }}</a>
        </li>
      @else
        <li class="breadcrumb-item active">{{ $item['name'] }}</li>
      @endif

    @endforeach
  </ol>
</nav>
@endif
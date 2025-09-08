@props(['items' => [], 'bg_image' => 'bg_image.jpg'])

<style>
    .breadcrumb-section{
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        color: white !important;
        height: 120px;
        font-size: 30px;
    }
</style>
<section class="breadcrumb-section" style="background-image:url('{{ asset('assets/images/' . $bg_image) }}');">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                @foreach($items as $item)
                    @if(!$loop->last)
                        <li class="breadcrumb-item">
                            <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
                        </li>
                    @else
                        <li class="breadcrumb-item active" aria-current="page">
                            {{ $item['title'] }}
                        </li>
                    @endif
                @endforeach
            </ol>
        </nav>
    </div>
</section>

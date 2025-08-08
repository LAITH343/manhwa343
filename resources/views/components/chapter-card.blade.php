@props(['manhwa_id', 'number', 'title' => null, 'date', 'read' => false])

<div class="chapter-item {{ $read ? 'read' : '' }}" onclick="readChapter('{{ $manhwa_id }}', {{ $number }})">
    <div class="chapter-info">
        <div class="chapter-number">{{ $number }}</div>
        <div class="chapter-details">
            <h5>{{ $title ?? 'Chapter ' . $number }}</h5>
            <p class="chapter-date">{{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</p>
        </div>
    </div>
    <div class="chapter-actions">
        <div class="read-status"></div>
    </div>
</div>

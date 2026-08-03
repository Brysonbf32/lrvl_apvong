@props([
    'columns' => [],   // [['label' => ..., 'field' => ..., 'class' => ...], ...]
    'rows' => [],
    'empty' => 'Aucune donnée',
])
<table class="data">
    <thead>
        <tr>
            @foreach ($columns as $col)
                <th @if(!empty($col['align'])) style="text-align:{{ $col['align'] }}" @endif>{{ $col['label'] }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse ($rows as $row)
            <tr>
                @foreach ($columns as $col)
                    <td @if(!empty($col['align'])) style="text-align:{{ $col['align'] }}" @endif class="{{ $col['class'] ?? '' }}">
                        {{ data_get($row, $col['field']) ?? '—' }}
                    </td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ count($columns) }}" style="text-align:center;color:#9ca3af;padding:18px;">{{ $empty }}</td></tr>
        @endforelse
    </tbody>
</table>
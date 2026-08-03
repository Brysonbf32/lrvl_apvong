@props([
    'label' => '',
    'rows' => [],   // [['label' => ..., 'value' => ...], ...]
    'grandLabel' => 'Total',
    'grandValue' => null,
])
<div class="totals">
    <table>
        @foreach ($rows as $row)
            <tr>
                <td class="label">{{ $row['label'] }}</td>
                <td class="num">{{ $row['value'] }}</td>
            </tr>
        @endforeach
        @if($grandValue !== null)
            <tr>
                <td class="label">{{ $grandLabel }}</td>
                <td class="num grand">{{ $grandValue }}</td>
            </tr>
        @endif
    </table>
</div>
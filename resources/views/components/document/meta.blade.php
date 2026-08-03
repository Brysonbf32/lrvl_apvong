@props(['items' => []])
<table class="meta-table">
    @foreach ($items as $label => $value)
        <tr>
            <td class="meta-label">{{ $label }}</td>
            <td><b>{{ $value ?? '—' }}</b></td>
        </tr>
    @endforeach
</table>

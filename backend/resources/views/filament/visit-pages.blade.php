<table style="width: 100%; font-size: 0.875rem; border-collapse: collapse;">
    <thead>
        <tr style="opacity: 0.6; text-align: left;">
            <th style="padding: 0.25rem 1rem 0.25rem 0; font-weight: 500;">Time</th>
            <th style="padding: 0.25rem 0; font-weight: 500;">Page</th>
            <th style="padding: 0.25rem 0 0.25rem 1rem; font-weight: 500; text-align: right;">On screen</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($getRecord()->pageViews as $view)
            <tr style="border-top: 1px solid rgba(127, 127, 127, 0.2);">
                <td style="padding: 0.4rem 1rem 0.4rem 0; font-variant-numeric: tabular-nums;">{{ $view->created_at->timezone(\App\Support\Traffic::TIMEZONE)->format('H:i:s') }}</td>
                <td style="padding: 0.4rem 0; word-break: break-all;">{{ $view->path }}</td>
                <td style="padding: 0.4rem 0 0.4rem 1rem; text-align: right; opacity: 0.7;">{{ $view->seconds ? \App\Support\Traffic::duration($view->seconds) : '-' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

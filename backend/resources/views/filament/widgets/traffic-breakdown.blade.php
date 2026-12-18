<x-filament-widgets::widget>
    <div style="display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">
        @foreach ([
            'Top pages, 30 days' => [$pages, 'path'],
            'Where visitors come from' => [$sources, 'source'],
            'Site language' => [$locales, 'locale'],
            'Device' => [$devices, 'device'],
        ] as $title => [$rows, $kind])
            <x-filament::section :heading="$title">
                @if ($rows->isEmpty())
                    <p style="font-size: 0.875rem; opacity: 0.6;">No visits yet.</p>
                @else
                    <table style="width: 100%; font-size: 0.875rem; border-collapse: collapse;">
                        <thead>
                            <tr style="opacity: 0.6; text-align: left;">
                                <th style="padding: 0.25rem 0; font-weight: 500;"></th>
                                <th style="padding: 0.25rem 0 0.25rem 1rem; font-weight: 500; text-align: right;">Visitors</th>
                                <th style="padding: 0.25rem 0 0.25rem 1rem; font-weight: 500; text-align: right;">Views</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr style="border-top: 1px solid rgba(127, 127, 127, 0.2);">
                                    <td style="padding: 0.4rem 0; word-break: break-all;">
                                        @if ($row->label === '')
                                            <span style="opacity: 0.6;">{{ $kind === 'source' ? 'Direct / unknown' : 'Unknown' }}</span>
                                        @else
                                            {{ $row->label }}
                                        @endif
                                    </td>
                                    <td style="padding: 0.4rem 0 0.4rem 1rem; text-align: right; font-variant-numeric: tabular-nums;">{{ $row->visitors }}</td>
                                    <td style="padding: 0.4rem 0 0.4rem 1rem; text-align: right; font-variant-numeric: tabular-nums; opacity: 0.6;">{{ $row->views }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </x-filament::section>
        @endforeach
    </div>
</x-filament-widgets::widget>

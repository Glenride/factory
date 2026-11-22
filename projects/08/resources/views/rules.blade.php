@extends('layouts.app')

@section('title', 'Rules')

@section('content')
    <div class="card">
        <h2>How a bruise is matched</h2>
        <p class="muted">
            The server checks the input against the rule rows in table order. The first keyword hit
            wins. If nothing matches, the default row is used.
        </p>
    </div>

    <div class="card">
        <h2>Rule rows</h2>
        <table style="width:100%; border-collapse: collapse; font-size: 14px;">
            <thead>
                <tr>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Keyword match</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Pattern-matching part</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Human part</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Next moves</th>
                    <th style="text-align:left; border-bottom:1px solid #d1d5db;">Experiment this week</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rules as $rule)
                    <tr>
                        <td style="border-bottom:1px solid #e5e7eb;">
                            {{ $rule->keyword_match === '' ? 'no match (default)' : $rule->keyword_match }}
                        </td>
                        <td style="border-bottom:1px solid #e5e7eb;">{{ $rule->pattern_part }}</td>
                        <td style="border-bottom:1px solid #e5e7eb;">{{ $rule->human_part }}</td>
                        <td style="border-bottom:1px solid #e5e7eb;">
                            {{ implode('; ', $rule->next_moves_json ?? []) }}
                        </td>
                        <td style="border-bottom:1px solid #e5e7eb;">{{ $rule->experiment }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

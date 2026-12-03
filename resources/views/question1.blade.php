@extends('layout')

@section('content')
    <h2>Question 1: Polling Unit Results</h2>

    <form method="GET" action="{{ route('question1') }}" class="mb-4">
        <div class="row">
            <div class="col-md-8">
                <select name="polling_unit_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Select Polling Unit --</option>

                    {{-- Group polling units by their LGA for better UX --}}
                    @php
                        $currentLga = null;
                    @endphp

                    @foreach($pollingUnits as $pu)
                        {{-- Check if we moved to a new LGA --}}
                        @if($currentLga != $pu->lga_id)
                            @if($currentLga !== null)
                                </optgroup>
                            @endif

                            <optgroup label="{{ $pu->lga ? $pu->lga->lga_name : 'Unknown LGA' }}">
                            @php $currentLga = $pu->lga_id; @endphp
                        @endif

                        <option value="{{ $pu->uniqueid }}" {{ request('polling_unit_id') == $pu->uniqueid ? 'selected' : '' }}>
                            {{ $pu->polling_unit_name }}
                            @if($pu->polling_unit_number)
                                ({{ $pu->polling_unit_number }})
                            @endif
                        </option>
                    @endforeach

                    @if($currentLga !== null)
                        </optgroup>
                    @endif
                </select>
            </div>
        </div>
    </form>

    @if($selectedPu)
        <div class="card">
            <div class="card-header">
                Results for: <strong>{{ $selectedPu->polling_unit_name }}</strong>
                @if($selectedPu->lga)
                    <span class="text-muted">({{ $selectedPu->lga->lga_name }})</span>
                @endif
            </div>
            <div class="card-body">
                @if(count($results) > 0)
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Party</th>
                                <th>Score</th>
                                <th>Entered By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($results as $result)
                                <tr>
                                    <td>{{ $result->party_abbreviation }}</td>
                                    <td>{{ number_format($result->party_score) }}</td>
                                    <td>{{ $result->entered_by_user }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-info">No results found for this polling unit.</div>
                @endif
            </div>
        </div>
    @endif
@endsection

@extends('layout')

@section('content')
    <h2>Question 2: LGA Summed Total</h2>

    <form method="GET" action="{{ route('question2') }}" class="mb-4">
        <div class="row">
            <div class="col-md-6">
                <select name="lga_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Select Local Government --</option>
                    @foreach($lgas as $lga)
                        <option value="{{ $lga->uniqueid }}" {{ request('lga_id') == $lga->uniqueid ? 'selected' : '' }}>
                            {{ $lga->lga_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    @if($selectedLga)
        <div class="card">
            <div class="card-header">
                Summed Results for: <strong>{{ $selectedLga->lga_name }}</strong>
            </div>
            <div class="card-body">
                @if(count($summedResults) > 0)
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Party</th>
                                <th>Total Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($summedResults as $result)
                                <tr>
                                    <td>{{ $result->party_abbreviation }}</td>
                                    <td>{{ number_format($result->total_score) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>No results found for polling units in this LGA.</p>
                @endif
            </div>
        </div>
    @endif
@endsection

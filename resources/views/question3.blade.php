@extends('layout')

@section('content')
    <h2>Question 3: Add New Polling Unit Result</h2>

    <form action="{{ route('question3.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col-md-4">
                <label>LGA</label>
                <select name="lga_id" class="form-select" required>
                    <option value="">Select LGA</option>
                    @foreach($lgas as $lga)
                        <option value="{{ $lga->lga_id }}">{{ $lga->lga_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label>Ward ID</label>
                <input type="number" name="ward_id" class="form-control" placeholder="e.g. 1" required>
            </div>
            <div class="col-md-4">
                <label>Polling Unit Number</label>
                <input type="text" name="polling_unit_number" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label>Polling Unit Name</label>
            <input type="text" name="polling_unit_name" class="form-control" required>
        </div>

        <h4>Party Results</h4>
        <div class="row">
            @foreach($parties as $party)
                <div class="col-md-3 mb-2">
                    <label>{{ $party->partyname }}</label>
                    <input type="number" name="party_scores[{{ $party->partyid }}]" class="form-control" placeholder="Score">
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary mt-3">Save Results</button>
    </form>
@endsection

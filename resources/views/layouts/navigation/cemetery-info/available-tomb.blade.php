<!-- resources/views/layouts/navigation/cemetery-info/available-tomb.blade.php -->
@extends('layouts.landing-page') @section('title', 'Available Tomb Spaces') @section('content')
<style>
    .custom-padding {
        padding-left: 0;
    }

    @media (min-width: 768px) {
        .custom-padding {
            padding-left: 40px;
        }
    }

    .phase-space {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 10px;
        background-color: #f9f9f9;
    }

    .toggle-button {
        background-color: transparent;
        border: none;
        font-size: 1.5rem;
        cursor: pointer;
    }

    .table {
        width: 100%;
        min-width: 900px;
        background-color: #f0f0f0;
    }

    .table th, .table td {
        width: 150px;
        text-align: center;
        vertical-align: middle;
        background-color: #e0e0e0;
        padding: 10px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .table-bordered th, .table-bordered td {
        border: 1px solid #ccc;
    }
</style>

<hr class="m-0">
<!-- Header Section -->
<div>
    <h2 class="fw-bold font-header text-center m-3">Available Tomb Spaces</h2>
    <hr>
    <div class="mx-5 my-4 d-flex flex-column flex-md-row align-items-center justify-content-between">
        <div class="col-md-6 order-md-1">
            <img src="/images/available-tomb.jpg" alt="Cemetery Image" class="img-fluid shadow">
        </div>
        <div class="col-md-6 order-md-2 custom-padding">
            <p class="lead fs-5 font-body" style="text-align: justify">
                This space is divided into two color-coded sections: RED and GREEN. RED represents occupied areas that have already been purchased. GREEN indicates available areas that are still open for purchase. This color-coded system is exclusively applied to renovated areas, including the phase and twin grave sections. It clearly shows which spaces are occupied and which are available for purchase.
            </p>
        </div>
    </div>
</div>

<!-- Space Layout Section -->
<section>
    @php
        $phases = [
            'Phase 1' => [
                'description' => 'This phase is located near the right corner of the Christ statue',
                'tombspace' => 'P1'
            ],
            'Phase 2' => [
                'description' => 'This phase is near the left side of Christ statue',
                'tombspace' => 'P2'
            ],
            'Phase 3' => [
                'description' => 'This phase is next to phase 2',
                'tombspace' => 'P3'
            ],
            'Phase 4' => [
                'description' => 'This phase is next to phase 3',
                'tombspace' => 'P4'
            ],
            'Phase 5' => [
                'description' => 'This phase is next to phase 4 and near to phase 6',
                'tombspace' => 'P5'
            ]
        ];
    @endphp

    @foreach($phases as $phase => $data)
        <div class="phase-space mb-4 mx-5" style="border-radius: 0%">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="text-left px-4 py-0 m-0 font-header fw-bold">{{ $phase }} Space</h3>
                <button class="toggle-button fs-2 m-0 py-0 px-4 fw-bold" id="toggle-{{ strtolower(str_replace(' ', '', $phase)) }}">+</button>
            </div>
            <div id="phase{{ substr($phase, -1) }}-description" class="phase-description px-4 font-header fs-6" style="text-align: justify; display:none;">
                <p>{{ $data['description'] }}</p>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <tbody>
                        @php
                            $rowMapping = [
                                4 => 'Top',
                                3 => 'Middle',
                                2 => 'Middle',
                                1 => 'Bottom',
                            ];
                        @endphp

                        @foreach($rowMapping as $rowNumber => $rowName)
                            <tr>
                                <td class="py-3 px-4 fs-6 fw-bold font-body">{{ $rowName }}</td>
                                @for($column = 1; $column <= 20; $column++)
                                    @php
                                        $tombSpace = isset($tombSpaces) ? $tombSpaces->firstWhere(function($tomb) use ($rowNumber, $column, $data) {
                                            return $tomb->tomb_space == $data['tombspace'] && $tomb->row_number == $rowNumber && $tomb->col_number == $column;
                                        }) : null;
                                        
                                        // Get the status of the tomb space
                                        $status = $tombSpace ? $tombSpace->status : null;
                                    @endphp

                                    <td class="py-3 px-4 fs-6 font-body {{ $status == 'Occupied' ? 'bg-danger text-white' : 'bg-success text-white' }}">
                                        {{ $status ?? 'Available' }}
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

    @php
        $twins = [
            'Twin Grave 1' => [
                'description' => 'Twin grave 1 is located in right next to the tree of the chapel',
                'tombspace' => 'T1'
            ],
            'Twin Grave 2' => [
                'description' => 'Twin grave 2 is located to the ongoing mausoleum',
                'tombspace' => 'T2'
            ],
            'Twin Grave 3' => [
                'description' => 'Twin grave 3 beside the Lomibao mausoleum, between the Old Tomb Space on
the right side',
                'tombspace' => 'T3'
            ],
            'Twin Grave 4' => [
                'description' => '- Twin grave 4 behind the second tree, near the Old Tomb Space on the right side',
                'tombspace' => 'T4'
            ],
            'Twin Grave 5' => [
                'description' => 'Directly behind twin grave 4, near the Old Tomb Space on the right side.',
                'tombspace' => 'T5'
            ],
            'Twin Grave 6' => [
                'description' => 'Directly behind twin grave 5, near the Old Tomb Space on the right side.',
                'tombspace' => 'T6'
            ],
            'Twin Grave 7' => [
                'description' => 'Directly behind twin grave 6, near the Old Tomb Space on the right side.',
                'tombspace' => 'T7'
            ],
            'Twin Grave 8' => [
                'description' => 'Directly behind twin grave 7, near the Old Tomb Space on the right side.',
                'tombspace' => 'T8'
            ],
            'Twin Grave 9' => [
                'description' => 'Directly behind twin grave 8, near the Old Tomb Space on the right side.',
                'tombspace' => 'T9'
            ]
        ];
    @endphp

    @foreach($twins as $twin => $data)
        <div class="phase-space mb-4 mx-5" style="border-radius: 0%">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="text-left px-4 py-0 m-0 font-header fw-bold">{{ $twin }} Space</h3>
                <button class="toggle-button fs-2 m-0 py-0 px-4 fw-bold" id="toggle-{{ strtolower(str_replace(' ', '', $twin)) }}">+</button>
            </div>
            <div id="twingrave{{ substr($twin, -1) }}-description" class="phase-description px-4 font-header fs-6" style="text-align: justify; display:none;">
                <p>{{ $data['description'] }}</p>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <tbody>
                        @php
                            $rowMapping = [
                                2 => 'Top',
                                1 => 'Bottom',
                            ];
                        @endphp

                        @foreach($rowMapping as $rowNumber => $rowName)
                            <tr>
                                <td class="py-3 px-4 fs-6 fw-bold font-body">{{ $rowName }}</td>
                                @for($column = 1; $column <= 5; $column++)
                                    @php
                                        $tombSpace = isset($tombSpaces) ? $tombSpaces->firstWhere(function($tomb) use ($rowNumber, $column, $data) {
                                            return $tomb->tomb_space == $data['tombspace'] && $tomb->row_number == $rowNumber && $tomb->col_number == $column;
                                        }) : null;
                                        
                                        // Get the status of the tomb space
                                        $status = $tombSpace ? $tombSpace->status : null;
                                    @endphp

                                    <td class="py-3 px-4 fs-6 font-body {{ $status == 'Occupied' ? 'bg-danger text-white' : 'bg-success text-white' }}">
                                        {{ $status ?? 'Available' }}
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</section>

<script src="{{ asset('js/space-layout.js') }}"></script>
@endsection
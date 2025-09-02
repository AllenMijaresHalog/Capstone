<!-- resources/views/admin/side-bar/dashboard.blade.php -->
@extends('admin.admin-layout') @section('title', 'Dashboard') @section('content')
<!-- Header Section -->
<div>
    <h2 class="fw-bold font-header text-left p-0 m-0 fs-3">Dashboard</h2>
    <hr />
</div>
<div class="row">
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body btn btn-light d-flex align-items-center justify-content-between" data-bs-toggle="modal" data-bs-target="#basicModal">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">This Month | {{date("F")}}</p>
                    <h2 class="font-header fw-bold fs-1">{{$basic ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size: 19px;">Basic Subscribers</p>
                </div>
                <div>
                    <i class="fa-solid fa-user-friends text-muted me-4" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Completed Orders Card -->
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body btn btn-light d-flex align-items-center justify-content-between" data-bs-toggle="modal" data-bs-target="#activeModal">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">Today | {{date("m-d-Y")}}</p>
                    <h2 class="font-header fw-bold fs-1">{{$active ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size: 19px;">Active Subscribers</p>
                </div>
                <div>
                    <i class="fa-solid fa-sync text-warning me-4" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Canceled Orders Card -->
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body btn btn-light d-flex align-items-center justify-content-between" data-bs-toggle="modal" data-bs-target="#totalModal">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">This Month | {{date("F")}}</p>
                    <h2 class="font-header fw-bold fs-1">{{$subscription ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size: 19px;">Total Subscribers</p>
                </div>
                <div>
                    <i class="fa-solid fa-users text-primary me-4" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Completed Orders Card -->
    <div class="col-md-12 col-lg-6 mb-4">
        <div class="card shadow-sm text-center h-100 bg-light">
            <div class="card-body btn btn-light d-flex align-items-center justify-content-between" data-bs-toggle="modal" data-bs-target="#cleaningModal">
                <div>
                    <p class="text-muted font-header fs-5 fw-bold">This Month | {{date("F")}}</p>
                    <h2 class="font-header fw-bold fs-1">{{$completeMonth ?? '0'}}</h2>
                    <p class="card-text font-header text-center" style="font-size: 19px;">Completed Tomb Cleaning</p>
                </div>
                <div>
                    <i class="fa-solid fa-clipboard-check text-success me-4" style="font-size: 4.5rem;"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
<div class="modal fade" id="basicModal" tabindex="-1" aria-labelledby="basicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5" id="basicModalLabel">Basic Subscribers Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body reportContent">
                <h5 class="font-header fw-bold text-center">Total Basic Subscribers for the month of {{date("F")}}</h5>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <tr>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Number</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Basic Suscribers</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Suscribed Date</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">End Date</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Amount</th>
                        </tr>
                        @php $grandTotal = 0.0; @endphp
                        <tr>
                            @forelse($basicReport as $basic) @php $rowTotal = floatval($basic->amount ?? 0); $grandTotal += $rowTotal; @endphp
                            <td class="text-center font-body">{{ $loop->iteration }}</td>
                            <td class="text-center font-body">{{ $basic->funeral_name ?? 'N/A'}}</td>
                            <td class="text-center font-body">
                                {{ date('M d, Y', strtotime($basic->start_date)) ?? 'N/A'}}
                            </td>
                            <td class="text-center font-body">
                                {{ date('M d, Y', strtotime($basic->end_date)) ?? 'N/A'}}
                            </td>
                            <td class="text-center font-body">₱{{ number_format($basic->amount ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center font-body fw-bold">No reports to show.</td>
                        </tr>
                        @endforelse
                        <tr>
                            <td class="text-center font-body fw-bold" colspan="4">Total Amount</td>
                            <td class="text-center font-body fw-bold" colspan="4">₱{{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn font-header btn-success" style="width: 100px;" onclick="printReport()">Print</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="activeModal" tabindex="-1" aria-labelledby="activeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5" id="activeModalLabel">Active Subscribers Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body reportContent">
                <h5 class="font-header fw-bold text-center">Total Active Subscribers for Today {{date("m-d-Y")}}</h5>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <tr>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Number</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Active Suscribers</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Suscribed Date</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">End Date</th>
                        </tr>
                        <tr>
                            @forelse($activeReport as $active)
                            <td class="text-center font-body">{{ $loop->iteration }}</td>
                            <td class="text-center font-body">{{ $active->funeral_name ?? $active->user->username ?? 'N/A'}}</td>
                            <td class="text-center font-body">
                                {{ date('M d, Y', strtotime($active->start_date)) ?? 'N/A'}}
                            </td>
                            <td class="text-center font-body">
                                {{ date('M d, Y', strtotime($active->end_date)) ?? 'N/A'}}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center font-body fw-bold">No reports to show.</td>
                        </tr>
                        @endforelse
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn font-header btn-success" style="width: 100px;" onclick="printReport()">Print</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="totalModal" tabindex="-1" aria-labelledby="totalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5" id="totalModalLabel">Total Subscribers Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body reportContent">
                <h5 class="font-header fw-bold text-center">Total Subscribers for the month of {{date("F")}}</h5>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <tr>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Number</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Suscribers</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Suscribed Date</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">End Date</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Amount</th>
                        </tr>
                        @php $grandTotal = 0.0; @endphp
                        <tr>
                            @forelse($totalReport as $total) @php $rowTotal = floatval($total->amount ?? 0); $grandTotal += $rowTotal; @endphp
                            <td class="text-center font-body">{{ $loop->iteration }}</td>
                            <td class="text-center font-body">{{ $total->funeral_name ?? $total->user->username ?? 'N/A'}}</td>
                            <td class="text-center font-body">
                                {{ date('M d, Y', strtotime($total->start_date)) ?? 'N/A'}}
                            </td>
                            <td class="text-center font-body">
                                {{ date('M d, Y', strtotime($total->end_date)) ?? 'N/A'}}
                            </td>
                            <td class="text-center font-body">₱{{ number_format($total->amount ?? 0, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center font-body fw-bold">No reports to show.</td>
                        </tr>
                        @endforelse
                        <tr>
                            <td class="text-center font-body fw-bold" colspan="4">Total Amount</td>
                            <td class="text-center font-body fw-bold" colspan="4">₱{{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn font-header btn-success" style="width: 100px;" onclick="printReport()">Print</button>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="cleaningModal" tabindex="-1" aria-labelledby="cleaningModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-header fw-bold fs-5" id="cleaningModalLabel">Tomb Cleaning Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body reportContent">
                <h5 class="font-header fw-bold text-center">Total Completed Tomb Cleaning for the month of {{date("F")}}</h5>
                <div class="table-responsive mt-3">
                    <table class="table table-bordered">
                        <tr>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Number</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Customer</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Completed Date</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Amount</th>
                        </tr>
                        @php $grandTotal = 0.0; @endphp
                        <tr>
                            @forelse($cleaningReport as $cleaning) @php $rowTotal = floatval($cleaning->total_fee ?? 0); $grandTotal += $rowTotal; @endphp
                            <td class="text-center font-body">{{ $loop->iteration }}</td>
                            <td class="text-center font-body">{{ $cleaning->user->username ?? 'N/A'}}</td>
                            <td class="text-center font-body">
                                {{ date('M d, Y', strtotime($cleaning->updated_at)) ?? 'N/A'}}
                            </td>
                            <td class="text-center font-body">
                                ₱{{ number_format($cleaning->total_fee ?? 0, 2) }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center font-body fw-bold">No reports to show.</td>
                        </tr>
                        @endforelse
                        <tr>
                            <td class="text-center font-body fw-bold" colspan="3">Total Amount</td>
                            <td class="text-center font-body fw-bold" colspan="3">₱{{ number_format($grandTotal, 2) }}</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn font-header btn-success" style="width: 100px;" onclick="printReport()">Print</button>
            </div>
        </div>
    </div>
</div>
<script>
    function printReport() {
        let activeModal = document.querySelector(".modal.show");
        if (activeModal) {
            let printContent = activeModal.querySelector(".reportContent").innerHTML;
            let printIframe = document.createElement("iframe");
            printIframe.style.position = "absolute";
            printIframe.style.top = "-10000px";
            document.body.appendChild(printIframe);

            let doc = printIframe.contentDocument || printIframe.contentWindow.document;
            doc.open();
            doc.write(`
                <html>
                    <head>
                        <title>Print Report</title>
                        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
                    </head>
                    <body>${printContent}</body>
                </html>
            `);
            doc.close();

            printIframe.contentWindow.focus();
            printIframe.contentWindow.print();

            setTimeout(() => {
                document.body.removeChild(printIframe);
            }, 1000);
        }
    }
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
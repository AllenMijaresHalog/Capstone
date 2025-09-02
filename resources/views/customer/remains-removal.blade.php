<!-- resources/views/layouts/navigation/remains-removal.blade.php -->
@extends('layouts.landing-page')
@section('title', 'Remains Removed List')
@section('content')
<link rel="stylesheet" href="{{ asset('css/remains-removal.css') }}">
<!-- Links to the custom CSS file 'remains-removal.css' to style the remains removed list page. -->
<hr class="m-0">
    <!-- Header Section -->
    <div>
        <h2 class="fw-bold font-header text-center m-3">Remains Removal</h2>
        <hr>
    </div>
<section>
    <div class="phase-space mb-4 mx-5" style="border-radius: 0%">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="text-left px-4 py-0 m-0 font-header fw-bold">List of Removed Remains</h3>
            <button class="toggle-button fs-2 m-0 py-0 px-4 fw-bold" id="toggle-phase1">+</button>
        </div>
        <div id="phase1-description" class="phase-description px-4 font-header fs-6" style="text-align: justify; display:none;">
            <p>
                View and search records of removed remains with ease. Simply search the deceased's name to access detailed information, including their birth date, death date, and removal date. The list of removed remains is maintained for several important reasons. Remains may be removed due to the expiration of rent for the burial space. Natural causes, such as flooding or other environmental conditions in the tomb's location, may also require the relocation of remains. Additionally, if the condition of a tomb deteriorates to the point where it can no longer be safely maintained, the remains may need to be moved to preserve their dignity. This record provides transparency and ensures that families have the necessary information regarding their loved ones' remains. Search Format: Enter the deceased's full name as "First Name Middle Name Last Name."
            </p>
        </div>
        <hr>
        <div class="table-space" style="border-radius: 0">
            <!-- The search form and pagination controls -->
            <form method="GET" action="{{ route('remains-removal') }}" class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-3">
                <div class="order-2 order-md-1 mt-2 mt-md-0">
                    <label class="font-header fw-bold" style="font-size:19px">
                        Search Deceased Full Name
                    </label>
                </div>
            
                <div class="order-1 order-md-2 mb-2 mb-md-0">
                    <input type="text" id="search" name="search" value="{{ request('search') }}" class="form-control font-body" style="font-size: 18px;" placeholder="Enter deceased full name">
                </div>
            </form>
            

            <!-- Table to display the search results -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Deceased Name</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Birth Date</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Death Date</th>
                            <th class="py-3 text-center font-body fs-5 fw-bold">Date of Removal</th>
                        </tr>
                    </thead>
                    <tbody id="remains-results">
                        <tr>
                            <td colspan="4" class="text-center text-center font-body" style="font-size: 19px">No deceased record is shown initially until a search is performed.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4 mb-0 mx-3">
            <p class="font-body" style="text-align: justify; word-spacing:5px; font-size:18px;">For more information about the removal of your loved ones' remains, please visit the Roman Catholic Cemetery in person.</p>
        </div>
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function() {
        $('#search').on('keyup', function() {
            var search = $(this).val();
            
            // Check if the input has at least 5 characters
            if (search.length >= 3) {
                $.ajax({
                    url: "{{ route('remains-removal') }}", 
                    type: "GET", 
                    data: {
                        search: search 
                    },
                    success: function(data) {
                        var remainsResults = $('#remains-results');
                        remainsResults.empty(); 

                        if (data.length > 0) {
                            $.each(data, function(index, remains) {
                                remainsResults.append(
                                    '<tr>' +
                                        '<td class="text-center font-body">' + remains.first_dname + ' ' + remains.middle_dname + ' ' + remains.last_dname + '</td>' +
                                        '<td class="text-center font-body" style="font-size: 19px">' + new Date(remains.birth_date).toLocaleDateString() + '</td>' +
                                        '<td class="text-center font-body" style="font-size: 19px">' + new Date(remains.deceased_date).toLocaleDateString() + '</td>' +
                                        '<td class="text-center font-body" style="font-size: 19px">' + new Date(remains.date_removed).toLocaleDateString() + '</td>' +
                                    '</tr>'
                                );
                            });
                        } else {
                            remainsResults.append('<tr><td colspan="4" class="text-center font-body fw-bold" style="font-size: 19px">No deceased record found.</td></tr>');
                        }
                    }
                });
            } else {
                // Clear results if input has fewer than 5 characters
                $('#remains-results').empty();
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    // Toggle Phase 1
    const togglePhase1 = document.getElementById('toggle-phase1');
    const phase1Description = document.getElementById('phase1-description');
    
    togglePhase1.addEventListener('click', function () {
        if (phase1Description.style.display === "none") {
            phase1Description.style.display = "block";
            togglePhase1.textContent = "-";
        } else {
            phase1Description.style.display = "none";
            togglePhase1.textContent = "+";
        }
    });
});
</script>
@endsection
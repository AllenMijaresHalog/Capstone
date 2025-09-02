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

    // Toggle Phase 2
    const togglePhase2 = document.getElementById('toggle-phase2');
    const phase2Description = document.getElementById('phase2-description');
    
    togglePhase2.addEventListener('click', function () {
        if (phase2Description.style.display === "none") {
            phase2Description.style.display = "block";
            togglePhase2.textContent = "-";
        } else {
            phase2Description.style.display = "none";
            togglePhase2.textContent = "+";
        }
    });
});
<?php
session_start();
include("../includes/db.php");
include("../includes/header.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../auth/login.php");
    exit;
}

// Keep initial defaults for standard non-JS page fallbacks
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$search = $_GET['search'] ?? '';

// ── RESULTS RELEASE TIME GATE (Nepal Time, always 9:00 PM / 21:00) ──
// This locks TODAY's exam results until 9:00 PM Nepal time (Asia/Kathmandu),
// regardless of when the exam was actually submitted or when the page is
// loaded. Previous days' results are already published, so they are never
// gated by this timer — see the "Previous Results" tab below.
$nepaliTz   = new DateTimeZone('Asia/Kathmandu');
$nowNepal   = new DateTime('now', $nepaliTz);
$unlockTime = new DateTime('today 21:00:00', $nepaliTz);

$resultsUnlocked   = $nowNepal >= $unlockTime;
$unlockTimestampMs = $unlockTime->getTimestamp() * 1000; // for JS countdown
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Global hard barrier against window-level horizontal layout breaks */
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    min-height: calc(100vh - 60px);
    background-color: #f1f5f9;
    box-sizing: border-box;
    padding-left: 100px; /* Sidebar width offset */
    padding-right: 60px; /* Vertical breathing room for filter controls */
}

.content { 
    flex: 1;
    padding: 20px; 
    min-width: 0; /* Prevents flexible layout engines from expanding past the viewport */
    max-width: 100%;
    box-sizing: border-box;
}

/* ── RESULT TABS (Today / Previous) ── */
.result-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 18px;
    flex-wrap: wrap;
}

.tab-btn {
    background: white;
    border: 1px solid #cbd5e1;
    color: #334155;
    padding: 12px 22px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: 0.2s;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.05);
}

.tab-btn i { font-size: 14px; }

.tab-btn:hover {
    border-color: #94a3b8;
    background: #f8fafc;
}

.tab-btn.active {
    background: #2563eb;
    border-color: #2563eb;
    color: white;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
}

.tab-btn .tab-badge {
    background: rgba(255,255,255,0.25);
    border-radius: 999px;
    font-size: 10px;
    padding: 2px 7px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.tab-btn:not(.active) .tab-badge {
    background: #f1f5f9;
    color: #64748b;
}

/* ── SEARCH & FILTER CONTROLS BAR ── */
.filter-box {
    display: flex;
    gap: 12px;
    margin-bottom: 20px;
    align-items: flex-end; /* Aligns button systematically with the inputs */
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0px 2px 10px rgba(0,0,0,0.05);
    flex-wrap: wrap;
    width: 100%;
    box-sizing: border-box;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.filter-group label {
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
}

.filter-box input {
    padding: 10px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    outline: none;
    font-size: 14px;
    width: 100%;
    box-sizing: border-box;
    height: 41px; /* Matches height dimensions with the clear button */
}
.filter-box input:focus { border-color: #2563eb; }

/* ── CLEAR BUTTON SPECIFIC DESIGN ── */
.btn-clear-filters {
    background-color: #ef4444;
    color: white;
    border: none;
    padding: 0 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border-radius: 6px;
    transition: 0.2s;
    height: 41px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 4px rgba(239, 68, 68, 0.15);
}
.btn-clear-filters:hover { background-color: #dc2626; }

/* ── DATA PANEL & TABLE STRUCTURES ── */
.table-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    max-width: 100%;
    box-sizing: border-box;
}

/* Local horizontal overflow protection shield for tables */
.table-overflow-wrapper {
    width: 100%;
    overflow-x: auto; /* Allow localized element scrolling on mobile screens */
    -webkit-overflow-scrolling: touch; /* Butter-smooth scrolling on iOS */
    box-sizing: border-box;
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 500px; /* Ensures text columns retain readable proportions on mobile views */
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
    white-space: nowrap; /* Prevents text elements from breaking awkwardly into multi-line rows */
}

th { background: #f1f5f9; color: #334155; }

/* ── PAGINATION CONTROLS ── */
.pagination-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin-top: 25px;
    flex-wrap: wrap; /* Allows pagination tabs to wrap systematically on small devices */
}

.page-link {
    padding: 8px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    color: #334155;
    text-decoration: none;
    font-size: 14px;
    transition: 0.2s;
    background: white;
    cursor: pointer;
    user-select: none;
}
.page-link:hover { background: #f1f5f9; border-color: #94a3b8; }
.page-link.active { background: #2563eb; color: white; border-color: #2563eb; }
.page-link.disabled { color: #cbd5e1; pointer-events: none; background: #f8fafc; border-color: #e2e8f0; }

/* ── DEVICE BREAKPOINT RENDERING ADAPTATIONS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Stacks navigation sidebar elements cleanly under compact viewports */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 15px 10px;
    }
    .result-tabs {
        flex-direction: column;
    }
    .tab-btn {
        width: 100%;
        justify-content: center;
    }
    .filter-box {
        gap: 15px;
        padding: 12px;
        align-items: stretch;
    }
    .filter-group {
        width: 100% !important; /* Forces filter rows into sequential vertical blocks */
        min-width: 100% !important;
    }
    .btn-clear-filters {
        width: 100%;
        justify-content: center;
    }
    .table-box {
        padding: 12px;
    }
    th, td {
        padding: 10px 8px;
        font-size: 13px;
    }
}

/* ── RESULTS LOCKED / COUNTDOWN PANEL ── */
.locked-panel {
    background: white;
    padding: 50px 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    max-width: 100%;
    box-sizing: border-box;
    text-align: center;
}
.locked-panel .locked-icon {
    font-size: 42px;
    color: #2563eb;
    margin-bottom: 15px;
}
.locked-panel h2 {
    color: #334155;
    margin: 0 0 10px 0;
    font-size: 20px;
}
.locked-panel p {
    color: #64748b;
    margin: 0 0 20px 0;
    font-size: 14px;
}
.countdown-timer {
    display: inline-flex;
    gap: 10px;
}
.countdown-unit {
    background: #f1f5f9;
    border-radius: 8px;
    padding: 12px 18px;
    min-width: 70px;
}
.countdown-unit .num {
    font-size: 24px;
    font-weight: 700;
    color: #2563eb;
    display: block;
}
.countdown-unit .label {
    font-size: 11px;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>

<div class="main-container">

<?php include("../includes/sidebar.php"); ?>

<div class="content">

    <h1>Results Ranking</h1>

    <!-- ── TODAY / PREVIOUS TOGGLE BUTTONS ── -->
    <div class="result-tabs">
        <button type="button" class="tab-btn active" id="btnTodayTab" data-mode="today">
            <i class="fa fa-star" aria-hidden="true"></i> Today's Result
            <?php if (!$resultsUnlocked): ?><span class="tab-badge">Locked</span><?php endif; ?>
        </button>
        <button type="button" class="tab-btn" id="btnPreviousTab" data-mode="previous">
            <i class="fa fa-history" aria-hidden="true"></i> Previous Results
        </button>
    </div>

    <!-- ── LOCKED / COUNTDOWN PANEL (shown only for Today's tab before 9 PM) ── -->
    <div class="locked-panel" id="lockedPanel" style="<?php echo $resultsUnlocked ? 'display:none;' : ''; ?>">
        <div class="locked-icon"><i class="fa fa-lock" aria-hidden="true"></i></div>
        <h2>Today's Results Not Published Yet</h2>
        <p>Results will be published today at <strong>9:00 PM</strong> (Nepal Time).</p>
        <div class="countdown-timer" id="countdownTimer">
            <div class="countdown-unit"><span class="num" id="cdHours">00</span><span class="label">Hours</span></div>
            <div class="countdown-unit"><span class="num" id="cdMinutes">00</span><span class="label">Minutes</span></div>
            <div class="countdown-unit"><span class="num" id="cdSeconds">00</span><span class="label">Seconds</span></div>
        </div>
    </div>

    <!-- ── RESULTS PANEL (shared by both tabs; content is swapped via AJAX) ── -->
    <div id="resultsPanel" style="<?php echo $resultsUnlocked ? '' : 'display:none;'; ?>">

        <div class="filter-box">
            <div class="filter-group" style="flex: 1; min-width: 200px;">
                <label><i class="fa fa-user" aria-hidden="true"></i> Search Candidate</label>
                <input type="text" id="searchInput" placeholder="Type candidate name to live filter..." value="<?php echo htmlspecialchars($search); ?>" autocomplete="off">
            </div>

            <div class="filter-group date-filter-group" id="fromGroup" style="min-width: 150px; display:none;">
                <label><i class="fa fa-calendar" aria-hidden="true"></i> From Date</label>
                <input type="date" id="fromDateInput" value="<?php echo htmlspecialchars($from); ?>">
            </div>

            <div class="filter-group date-filter-group" id="toGroup" style="min-width: 150px; display:none;">
                <label><i class="fa fa-calendar" aria-hidden="true"></i> To Date</label>
                <input type="date" id="toDateInput" value="<?php echo htmlspecialchars($to); ?>">
            </div>

            <button type="button" id="btnClearFilters" class="btn-clear-filters">
                <i class="fa fa-refresh" aria-hidden="true"></i> Clear All
            </button>
        </div>

        <div class="table-box">
            <div class="table-overflow-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Student Name</th>
                            <th>Score</th>
                            <th>Submitted At</th>
                        </tr>
                    </thead>
                    <tbody id="resultsTableBody">
                    </tbody>
                </table>
            </div>

            <div id="paginationWrapper">
            </div>
        </div>

    </div>

</div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("searchInput");
    const fromDateInput = document.getElementById("fromDateInput");
    const toDateInput = document.getElementById("toDateInput");
    const btnClearFilters = document.getElementById("btnClearFilters");
    const btnTodayTab = document.getElementById("btnTodayTab");
    const btnPreviousTab = document.getElementById("btnPreviousTab");
    const lockedPanel = document.getElementById("lockedPanel");
    const resultsPanel = document.getElementById("resultsPanel");
    const fromGroup = document.getElementById("fromGroup");
    const toGroup = document.getElementById("toGroup");

    // Server-rendered truth about whether TODAY's results are unlocked yet.
    // Previous results are never gated, so this only matters for the "today" tab.
    let todayUnlocked = <?php echo $resultsUnlocked ? 'true' : 'false'; ?>;
    const unlockTimestampMs = <?php echo $unlockTimestampMs; ?>;

    let currentMode = "today"; // "today" | "previous"
    let debounceTimer;
    let currentPage = 1;

    function pad(n) {
        return n.toString().padStart(2, "0");
    }

    // ── Countdown ticker for the locked ("today", pre-9PM) state ──
    function startCountdown() {
        function tick() {
            const nowMs = Date.now();
            const diff = unlockTimestampMs - nowMs;

            if (diff <= 0) {
                todayUnlocked = true;
                clearInterval(countdownInterval);
                // Re-sync with the server so nothing is served a second early
                window.location.reload();
                return;
            }

            const totalSeconds = Math.floor(diff / 1000);
            const hours = Math.floor(totalSeconds / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            document.getElementById("cdHours").textContent = pad(hours);
            document.getElementById("cdMinutes").textContent = pad(minutes);
            document.getElementById("cdSeconds").textContent = pad(seconds);
        }

        tick();
        var countdownInterval = setInterval(tick, 1000);
    }

    if (!todayUnlocked) {
        startCountdown();
    }

    // ── Panel switching between "Today's Result" and "Previous Results" ──
    function applyModeUI() {
        if (currentMode === "today") {
            btnTodayTab.classList.add("active");
            btnPreviousTab.classList.remove("active");
            fromGroup.style.display = "none";
            toGroup.style.display = "none";

            if (todayUnlocked) {
                lockedPanel.style.display = "none";
                resultsPanel.style.display = "";
            } else {
                lockedPanel.style.display = "";
                resultsPanel.style.display = "none";
            }
        } else {
            btnPreviousTab.classList.add("active");
            btnTodayTab.classList.remove("active");
            fromGroup.style.display = "";
            toGroup.style.display = "";
            lockedPanel.style.display = "none";
            resultsPanel.style.display = "";
        }
    }

    function switchMode(mode) {
        if (mode === currentMode) return;
        currentMode = mode;
        applyModeUI();

        if (currentMode === "previous" || (currentMode === "today" && todayUnlocked)) {
            fetchFilteredResults(1);
        }
    }

    btnTodayTab.addEventListener("click", () => switchMode("today"));
    btnPreviousTab.addEventListener("click", () => switchMode("previous"));

    // ── Data fetching ──
    function fetchFilteredResults(page = 1) {
        currentPage = page;
        const searchQuery = searchInput.value;
        const fromDate = currentMode === "previous" ? fromDateInput.value : "";
        const toDate = currentMode === "previous" ? toDateInput.value : "";

        const targetUrl = `get_ranked_results.php?mode=${encodeURIComponent(currentMode)}&search=${encodeURIComponent(searchQuery)}&from=${encodeURIComponent(fromDate)}&to=${encodeURIComponent(toDate)}&page=${currentPage}`;

        fetch(targetUrl)
            .then(response => response.json())
            .then(data => {
                if (data.error === "locked") {
                    // Defensive: today's window closed/changed between our page
                    // render and this request (e.g. clock rolled over 9 PM
                    // backwards is impossible, but guards against stale state).
                    todayUnlocked = false;
                    applyModeUI();
                    return;
                }
                renderTable(data.results, data.start_rank);
                renderPagination(data.total_pages, data.current_page);
            })
            .catch(error => console.error('Error execution matching filters:', error));
    }

    function renderTable(results, startRank) {
        const tbody = document.getElementById("resultsTableBody");
        tbody.innerHTML = "";

        if(results.length === 0) {
            const message = currentMode === "today"
                ? "No results found for today's exam matching the filter."
                : "No execution results found matching the filter matrix queries.";
            tbody.innerHTML = `<tr><td colspan='4' style='padding: 30px; color: #64748b;'>${message}</td></tr>`;
            return;
        }

        let currentRank = startRank;
        results.forEach(row => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td><strong>#${currentRank++}</strong></td>
                <td>${escapeHtml(row.full_name)}</td>
                <td><span style="color: #16a34a; font-weight: bold;">${escapeHtml(row.score)}</span></td>
                <td>${escapeHtml(row.submitted_at)}</td>
            `;
            tbody.appendChild(tr);
        });
    }

    function renderPagination(totalPages, activePage) {
        const wrapper = document.getElementById("paginationWrapper");
        wrapper.innerHTML = "";

        if (totalPages <= 1) return;

        const container = document.createElement("div");
        container.className = "pagination-container";

        // Previous button element
        const prevLink = document.createElement("a");
        prevLink.className = `page-link ${activePage <= 1 ? 'disabled' : ''}`;
        prevLink.innerHTML = `<i class="fa fa-chevron-left" aria-hidden="true"></i> Previous`;
        prevLink.addEventListener("click", () => activePage > 1 && fetchFilteredResults(activePage - 1));
        container.appendChild(prevLink);

        // Individual numerical loop
        for (let i = 1; i <= totalPages; i++) {
            if (i === 1 || i === totalPages || Math.abs(i - activePage) <= 2) {
                const pageLink = document.createElement("a");
                pageLink.className = `page-link ${activePage === i ? 'active' : ''}`;
                pageLink.innerText = i;
                pageLink.addEventListener("click", () => fetchFilteredResults(i));
                container.appendChild(pageLink);
            } else if (Math.abs(i - activePage) === 3) {
                const dots = document.createElement("span");
                dots.style.color = "#94a3b8";
                dots.innerText = "...";
                container.appendChild(dots);
            }
        }

        // Next button element
        const nextLink = document.createElement("a");
        nextLink.className = `page-link ${activePage >= totalPages ? 'disabled' : ''}`;
        nextLink.innerHTML = `Next <i class="fa fa-chevron-right" aria-hidden="true"></i>`;
        nextLink.addEventListener("click", () => activePage < totalPages && fetchFilteredResults(activePage + 1));
        container.appendChild(nextLink);

        wrapper.appendChild(container);
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    // Debounce processing ensures the database isn't hammered on every single character keystroke
    searchInput.addEventListener("input", function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            fetchFilteredResults(1); // Reset to page 1 on fresh search action
        }, 250); 
    });

    fromDateInput.addEventListener("change", () => fetchFilteredResults(1));
    toDateInput.addEventListener("change", () => fetchFilteredResults(1));

    // Clear All click event listener routine
    btnClearFilters.addEventListener("click", function() {
        searchInput.value = "";
        fromDateInput.value = "";
        toDateInput.value = "";
        fetchFilteredResults(1); // Fetch raw database state starting from page 1
    });

    // Bootstrapped run: default tab is "today"
    applyModeUI();
    if (todayUnlocked) {
        fetchFilteredResults(1);
    }
});
</script>

<?php include("../includes/footer.php"); ?>
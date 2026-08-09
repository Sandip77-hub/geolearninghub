<style>
/* ── FIXED STRUCTURAL FOOTER ── */
.main-footer {
    height: 50px; /* Explicit height allocation */
    background: #0f172a; /* Matching modern dashboard slate color */
    color: #94a3b8;
    display: flex;
    align-items: center;
    justify-content: center;
    border-top: 1px solid #1e293b;
    font-size: 14px;
    width: 100%;
    position: relative;
    z-index: 10; /* Ensures it stacks cleanly above scrolling components */
    padding: 0 15px; /* Added fluid lateral breathing space for small screens */
    box-sizing: border-box; /* Safely locks padding within the absolute width boundaries */
}

.main-footer p {
    margin: 0;
    text-align: center; /* Forces text to anchor perfectly in the screen center on wrap */
}

/* ── RESPONSIVE MEDIA OVERRIDES ── */
@media screen and (max-width: 480px) {
    .main-footer {
        font-size: 12px; /* Scales down text density for compact mobile viewports */
        height: auto; /* Relaxes hard constraints to support extreme text wrapping */
        min-height: 50px; /* Matches your structural design baseline minimum height */
        padding: 10px 15px; /* Expands context spacing when breaking into multi-line views */
    }
}
</style>

<footer class="main-footer">
    <p>© 2026 Loksewa Exam System | All Rights Reserved</p>
</footer>

</body>
</html>
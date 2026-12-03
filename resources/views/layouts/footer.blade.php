<footer class="app-footer">
    <div>&copy; {{ date('Y') }} {{ config('app.company_name') }}</div>
</footer>
<style>
    .app-footer {
        background: var(--asas-navy);
        color: var(--asas-gold-light);
        text-align: center;
        padding: 10px 16px;
        font-size: 12px;
        border-top: 1px solid rgba(212, 168, 86, .25);
    }
    @media (max-width: 991.98px) {
        .app-footer {
            padding: 6px 10px calc(6px + env(safe-area-inset-bottom, 0px));
            font-size: 10px;
            line-height: 1.3;
            letter-spacing: 0;
        }
    }
</style>

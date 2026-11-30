<footer class="app-footer">
    <div>
        جميع الحقوق محفوظة &copy; {{ date('Y') }}
        {{ config('app.company_name') }}
    </div>
</footer>
<style>
    .app-footer {
        background: var(--asas-navy);
        color: var(--asas-gold-light);
        text-align: center;
        padding: 12px 16px;
        font-size: 13px;
        border-top: 1px solid rgba(212, 168, 86, .25);
    }
</style>

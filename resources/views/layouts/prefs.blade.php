<script>
window.ASAS_SOUND_URLS = {
    classic: @json(asset('sounds/reminder-classic.wav') . '?v=2'),
    bell: @json(asset('sounds/reminder-bell.wav') . '?v=2'),
    urgent: @json(asset('sounds/reminder-urgent.wav') . '?v=2'),
    digital: @json(asset('sounds/reminder-digital.wav') . '?v=2'),
    calm: @json(asset('sounds/reminder-calm.wav') . '?v=3')
};
</script>
<script>
(function () {
    try {
        var t = localStorage.getItem('asas_theme') || 'gold';
        document.documentElement.setAttribute('data-theme', t);
    } catch (e) {}
})();
</script>
<script src="{{ asset('js/asas-prefs.js') }}"></script>

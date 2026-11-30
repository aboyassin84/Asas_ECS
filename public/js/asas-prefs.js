(function () {
    var THEMES = ['gold', 'ocean', 'forest', 'wine', 'graphite'];
    var SOUNDS = ['classic', 'bell', 'urgent', 'digital', 'calm'];

    function read(key, fallback) {
        try {
            return localStorage.getItem(key) || fallback;
        } catch (e) {
            return fallback;
        }
    }

    function write(key, value) {
        try {
            localStorage.setItem(key, value);
        } catch (e) {}
    }

    function soundKey() {
        var key = read('asas_sound', read('reminder_sound', 'classic'));
        return SOUNDS.indexOf(key) >= 0 ? key : 'classic';
    }

    function themeKey() {
        var key = read('asas_theme', 'gold');
        return THEMES.indexOf(key) >= 0 ? key : 'gold';
    }

    function urls() {
        return window.ASAS_SOUND_URLS || {};
    }

    function applyTheme(key) {
        var chosen = THEMES.indexOf(key) >= 0 ? key : 'gold';
        document.documentElement.setAttribute('data-theme', chosen);
        write('asas_theme', chosen);
    }

    function playSound(key) {
        var chosen = key || soundKey();
        if (SOUNDS.indexOf(chosen) < 0) chosen = 'classic';
        write('asas_sound', chosen);
        var src = urls()[chosen];
        if (!src) return;
        if (!window.__asasAudio) {
            window.__asasAudio = new Audio();
        }
        var audio = window.__asasAudio;
        audio.src = src;
        audio.volume = 1;
        audio.currentTime = 0;
        audio.play().catch(function () {});
    }

    applyTheme(themeKey());

    window.asasPrefs = {
        themes: THEMES,
        sounds: SOUNDS,
        theme: themeKey,
        sound: soundKey,
        applyTheme: applyTheme,
        playSound: playSound,
        setSound: function (key) {
            if (SOUNDS.indexOf(key) < 0) return;
            write('asas_sound', key);
        }
    };
    window.playAsasSound = playSound;
})();

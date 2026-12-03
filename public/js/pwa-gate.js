(function () {
    const config = window.EcsPwa || {};
    const gate = document.getElementById('pwaGate');
    if (!gate) {
        return;
    }
    if (window.ECS_IMPERSONATING) {
        gate.hidden = true;
        const dockEl = document.getElementById('pwaInstallDock');
        if (dockEl) dockEl.hidden = true;
        return;
    }

    const installBtn = document.getElementById('pwaInstallBtn');
    const dock = document.getElementById('pwaInstallDock');
    const dockBtn = document.getElementById('pwaInstallDockBtn');
    const dockLater = document.getElementById('pwaInstallDockLater');
    const notifyBtn = document.getElementById('pwaNotifyBtn');
    const installHint = document.getElementById('pwaInstallHint');
    const notifyHint = document.getElementById('pwaNotifyHint');
    const installStatus = document.getElementById('pwaInstallStatus');
    const notifyStatus = document.getElementById('pwaNotifyStatus');
    const installStep = document.getElementById('pwaStepInstall');
    const notifyStep = document.getElementById('pwaStepNotify');
    const errorBox = document.getElementById('pwaError');

    const ua = navigator.userAgent || '';
    const isIos = /iphone|ipad|ipod/i.test(ua)
        || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const isAndroid = /android/i.test(ua);
    const isFirefox = /firefox|fxios/i.test(ua);
    const isEdge = /edg/i.test(ua);
    const isIosChrome = isIos && /crios|chrome|fxios/i.test(ua);
    const firefoxDesktop = isFirefox && !isAndroid && !isIos;

    function deferredPrompt() {
        return window.__ecsDeferredPrompt || null;
    }

    function isStandalone() {
        return window.matchMedia('(display-mode: standalone)').matches
            || window.matchMedia('(display-mode: fullscreen)').matches
            || window.navigator.standalone === true
            || document.referrer.includes('android-app://');
    }

    let relatedInstalled = false;

    function markInstalled() {
        try { localStorage.setItem('ecsInstalled', '1'); } catch (e) {}
    }

    function clearInstalledFlag() {
        relatedInstalled = false;
        try { localStorage.removeItem('ecsInstalled'); } catch (e) {}
    }

    function notificationState() {
        if (!('Notification' in window)) {
            return 'unsupported';
        }
        return Notification.permission;
    }

    function showError(message) {
        if (!errorBox) {
            return;
        }
        if (!message) {
            errorBox.hidden = true;
            errorBox.textContent = '';
            return;
        }
        errorBox.hidden = false;
        errorBox.textContent = message;
    }

    function setStep(el, badge, done, label) {
        el.classList.toggle('is-done', done);
        badge.textContent = label;
    }

    function platformInstallCopy() {
        if (actuallyInstalled()) {
            return 'تم تثبيت التطبيق. أكمل الخطوة التالية: تشغيل الإشعارات.';
        }
        if (firefoxDesktop) {
            return 'فايرفوكس على الكمبيوتر لا يدعم التثبيت كبرنامج. انتقل لتفعيل الإشعارات مباشرة.';
        }
        if (isFirefox && isAndroid) {
            return 'فايرفوكس لا يدعم زر التثبيت داخل الصفحة. من القائمة ⋮ اختر «تثبيت» أو «إضافة إلى الشاشة الرئيسية».';
        }
        if (isIosChrome) {
            return 'على آيفون افتح الموقع من Safari ثم: مشاركة → إضافة إلى الشاشة الرئيسية.';
        }
        if (isIos) {
            return 'من Safari: اضغط زر المشاركة ثم «إضافة إلى الشاشة الرئيسية»، وبعدها افتح التطبيق من الأيقونة.';
        }
        if (deferredPrompt()) {
            return isEdge
                ? 'اضغط «تثبيت التطبيق» ثم أكّد من نافذة Edge.'
                : 'اضغط «تثبيت التطبيق» ثم أكّد من نافذة المتصفح.';
        }
        if (isAndroid) {
            return 'من Chrome: اضغط التثبيت، أو من القائمة ⋮ «تثبيت التطبيق» / «إضافة إلى الشاشة الرئيسية».';
        }
        return 'اضغط تثبيت التطبيق. إن لم تظهر النافذة: أيقونة التثبيت في شريط العنوان أو القائمة ⋮.';
    }

    function platformNotifyCopy() {
        const state = notificationState();
        if (state === 'unsupported') {
            return 'هذا المتصفح لا يدعم الإشعارات. استخدم Chrome على أندرويد، أو Safari بعد تثبيت التطبيق على آيفون.';
        }
        if (state === 'granted') {
            return 'الإشعارات مفعّلة على هذا الجهاز.';
        }
        if (state === 'denied') {
            return 'تم رفض الإذن. من إعدادات التطبيق فعّل الإشعارات ثم أعد فتحه.';
        }
        return 'اضغط «تشغيل الإشعارات» واسمح بالإذن حتى تصلك الوثائق والرسائل على هذا الجهاز.';
    }

    function actuallyInstalled() {
        return isStandalone() || relatedInstalled;
    }

    function installSatisfied() {
        if (actuallyInstalled()) {
            return true;
        }
        return firefoxDesktop;
    }

    function gateShouldShow() {
        if (config.relaxGate) {
            return false;
        }
        const granted = notificationState() === 'granted';
        if (isIos && !isStandalone()) {
            return true;
        }
        return !installSatisfied() || !granted;
    }

    function refreshUi() {
        const installed = actuallyInstalled();
        const granted = notificationState() === 'granted';
        const prompt = deferredPrompt();
        const installDone = installSatisfied();

        setStep(installStep, installStatus, installDone, installDone ? 'تم' : 'مطلوب');
        setStep(notifyStep, notifyStatus, granted, granted ? 'تم' : (notificationState() === 'denied' ? 'مرفوض' : 'مطلوب'));
        installHint.textContent = platformInstallCopy();
        notifyHint.textContent = platformNotifyCopy();

        installStep.hidden = installDone && !firefoxDesktop ? true : false;
        if (firefoxDesktop) {
            installStep.hidden = true;
        }
        notifyStep.hidden = !installDone;

        installBtn.hidden = installed;
        installBtn.disabled = installed;
        installBtn.textContent = prompt
            ? 'تثبيت التطبيق'
            : (isIos || isFirefox ? 'تعليمات التثبيت' : 'تثبيت التطبيق');

        notifyBtn.disabled = granted || notificationState() === 'unsupported' || (isIos && !isStandalone());
        if (notificationState() === 'denied') {
            notifyBtn.disabled = true;
        }

        if (gateShouldShow()) {
            gate.hidden = false;
            document.body.style.overflow = 'hidden';
        } else {
            gate.hidden = true;
            document.body.style.overflow = '';
        }

        refreshDock();
    }

    function dockDismissed() {
        try { return sessionStorage.getItem('ecsInstallDockOff') === '1'; } catch (e) { return false; }
    }

    function refreshDock() {
        if (!dock) {
            return;
        }
        const blockingGate = !gate.hidden;
        const show = !actuallyInstalled() && !dockDismissed() && !blockingGate;
        dock.hidden = !show;
        document.body.classList.toggle('pwa-dock-on', show);
        if (dockBtn) {
            dockBtn.textContent = deferredPrompt() ? 'تثبيت' : (isIos ? 'طريقة التثبيت' : 'تثبيت');
        }
    }

    async function promptInstall() {
        const prompt = deferredPrompt();
        if (prompt) {
            prompt.prompt();
            const choice = await prompt.userChoice;
            window.__ecsDeferredPrompt = null;
            if (choice && choice.outcome === 'accepted') {
                afterInstalled();
            } else {
                refreshUi();
            }
            return;
        }
        refreshUi();
        if (firefoxDesktop) {
            markInstalled();
            refreshUi();
            return;
        }
        if (isFirefox && isAndroid) {
            showError('من قائمة فايرفوكس ⋮ اختر «تثبيت» أو «إضافة إلى الشاشة الرئيسية».');
            return;
        }
        const hint = isIos
            ? 'استخدم Safari: مشاركة → إضافة إلى الشاشة الرئيسية.'
            : (isFirefox && isAndroid
                ? 'من قائمة فايرفوكس ⋮ اختر تثبيت أو إضافة إلى الشاشة الرئيسية.'
                : 'من Chrome أو Edge: أيقونة التثبيت في الشريط أو القائمة ⋮ ثم تثبيت التطبيق.');
        showError(hint);
        const dockHint = document.getElementById('pwaDockHint');
        if (dockHint) {
            dockHint.textContent = hint;
        }
        if (!config.relaxGate && gate.hidden) {
            gate.hidden = false;
            notifyStep.hidden = true;
            installStep.hidden = false;
            document.body.style.overflow = 'hidden';
            refreshDock();
        }
    }

    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const raw = atob(base64);
        const output = new Uint8Array(raw.length);
        for (let i = 0; i < raw.length; i += 1) {
            output[i] = raw.charCodeAt(i);
        }
        return output;
    }

    async function registerWorker() {
        if (!('serviceWorker' in navigator)) {
            throw new Error('المتصفح لا يدعم Service Worker');
        }
        const options = config.swScope ? { scope: config.swScope } : {};
        const registration = await navigator.serviceWorker.register(config.swUrl, options);
        if (registration.installing) {
            await new Promise(function (resolve) {
                const worker = registration.installing;
                worker.addEventListener('statechange', function () {
                    if (worker.state === 'installed' || worker.state === 'activated') {
                        resolve();
                    }
                });
            });
        }
        return navigator.serviceWorker.ready;
    }

    function stashSubscription(subscription) {
        try {
            localStorage.setItem('ecsPushSub', JSON.stringify(subscription.toJSON()));
        } catch (e) {}
    }

    async function persistSubscription(subscription) {
        if (!subscription) {
            return;
        }
        stashSubscription(subscription);
        if (!config.loggedIn || !config.subscribeUrl) {
            return;
        }
        const response = await fetch(config.subscribeUrl, {
            method: 'POST',
            credentials: 'include',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(subscription.toJSON()),
        });
        if (!response.ok) {
            throw new Error('تعذر حفظ الاشتراك على السيرفر. سجّل الدخول ثم أعد تشغيل الإشعارات من داخل التطبيق.');
        }
        try { localStorage.removeItem('ecsPushSub'); } catch (e) {}
    }

    async function enableNotifications() {
        showError('');
        try {
            if (!('Notification' in window)) {
                showError('المتصفح لا يدعم الإشعارات.');
                refreshUi();
                return;
            }
            if (isIos && !isStandalone()) {
                showError('على آيفون يجب تثبيت التطبيق من Safari أولاً ثم فتحه من الأيقونة.');
                refreshUi();
                return;
            }
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                showError('لم يتم السماح بالإشعارات. اضغط السماح عندما تظهر النافذة.');
                refreshUi();
                return;
            }

            const registration = await registerWorker();
            if (registration && config.vapidPublicKey && registration.pushManager) {
                const options = {
                    userVisibleOnly: true,
                    applicationServerKey: urlBase64ToUint8Array(config.vapidPublicKey),
                };
                let subscription = await registration.pushManager.getSubscription();
                try {
                    if (!subscription) {
                        subscription = await registration.pushManager.subscribe(options);
                    }
                } catch (subscribeError) {
                    const old = await registration.pushManager.getSubscription();
                    if (old) {
                        await old.unsubscribe();
                    }
                    subscription = await registration.pushManager.subscribe(options);
                }
                await persistSubscription(subscription);
            } else if (!config.vapidPublicKey) {
                showError('مفاتيح الإشعارات غير مضافة على السيرفر (VAPID).');
            }
        } catch (error) {
            showError(error && error.message ? error.message : 'فشل تفعيل الإشعارات');
        }
        refreshUi();
    }

    function afterInstalled() {
        markInstalled();
        window.__ecsDeferredPrompt = null;
        showError('');
        refreshUi();
        const startUrl = config.startUrl || window.location.href;
        let opened = null;
        try {
            opened = window.open(startUrl, '_blank');
        } catch (e) {}
        if (!opened) {
            showError('ثُبّت التطبيق. إن لم يفتح تلقائياً اضغط أيقونته على الشاشة الرئيسية ثم شغّل الإشعارات من داخله.');
        }
    }

    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        window.__ecsDeferredPrompt = event;
        clearInstalledFlag();
        refreshUi();
    });
    window.addEventListener('ecs-install-ready', refreshUi);
    window.addEventListener('appinstalled', afterInstalled);

    installBtn.addEventListener('click', promptInstall);
    if (dockBtn) {
        dockBtn.addEventListener('click', promptInstall);
    }
    if (dockLater) {
        dockLater.addEventListener('click', function () {
            try { sessionStorage.setItem('ecsInstallDockOff', '1'); } catch (e) {}
            refreshDock();
        });
    }

    notifyBtn.addEventListener('click', function () {
        enableNotifications();
    });

    document.addEventListener('visibilitychange', function () {
        if (document.visibilityState === 'visible') {
            if (isStandalone()) {
                markInstalled();
            }
            refreshUi();
        }
    });

    if (isStandalone()) {
        markInstalled();
    } else {
        clearInstalledFlag();
        if (navigator.getInstalledRelatedApps) {
            navigator.getInstalledRelatedApps().then(function (apps) {
                relatedInstalled = Array.isArray(apps) && apps.some(function (app) {
                    return app && app.platform === 'webapp';
                });
                if (relatedInstalled) {
                    markInstalled();
                }
                refreshUi();
            }).catch(function () {});
        }
    }

    registerWorker().then(refreshUi).catch(function (error) {
        showError(error && error.message ? error.message : 'تعذر تسجيل Service Worker');
        refreshUi();
    });

    if (config.loggedIn && installSatisfied() && notificationState() === 'granted') {
        enableNotifications();
    } else if (config.loggedIn) {
        try {
            const pending = localStorage.getItem('ecsPushSub');
            if (pending) {
                persistSubscription({ toJSON: function () { return JSON.parse(pending); } }).catch(function () {});
            }
        } catch (e) {}
    }

    const notificationId = new URLSearchParams(window.location.search).get('notification_id');
    if (config.loggedIn && notificationId && config.notificationStatusBase) {
        fetch(config.notificationStatusBase + '/' + notificationId + '/opened', {
            method: 'POST',
            credentials: 'include',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': config.csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).catch(function () {});
    }
})();

@auth
<div id="reminderNotification" class="position-fixed" style="top: 20px; left: 20px; z-index: 1028; display: none;">
    <div class="card shadow-lg border-0" style="width: 360px; border-radius: 15px;">
        <div class="card-header bg-warning text-dark border-0 d-flex justify-content-between align-items-center" style="border-radius: 15px 15px 0 0;">
            <div class="d-flex align-items-center">
                <i class="fas fa-bell me-2"></i>
                <strong>تذكير!</strong>
            </div>
            <button type="button" class="btn btn-sm btn-light" onclick="closeReminderNotification()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="card-body px-4">
            <div id="reminderNotificationContent"></div>
        </div>
        <div class="card-footer bg-light border-0 d-flex justify-content-between" style="border-radius: 0 0 15px 15px;">
            <button type="button" class="btn btn-success btn-sm" id="reminderDoneBtn">
                <i class="fas fa-check me-1"></i> تم
            </button>
            <button type="button" class="btn btn-secondary btn-sm" onclick="snoozeReminder()">
                <i class="fas fa-clock me-1"></i> تأجيل 10 دقائق
            </button>
        </div>
    </div>
</div>
<style>
    #reminderNotification { animation: reminderSlideIn 0.4s ease; }
    @keyframes reminderSlideIn {
        from { transform: translateX(-100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @media (max-width: 991.98px) {
        #reminderNotification {
            top: auto !important;
            bottom: max(72px, env(safe-area-inset-bottom, 0px)) !important;
            left: 50% !important;
            right: auto !important;
            transform: translateX(-50%);
            width: calc(100vw - 24px);
            max-width: 360px;
            z-index: 1055 !important;
        }
        #reminderNotification .card { width: 100% !important; }
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const notification = document.getElementById('reminderNotification');
    const notificationContent = document.getElementById('reminderNotificationContent');
    const doneBtn = document.getElementById('reminderDoneBtn');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const urgentUrl = @json(route('reminders.urgent'));
    const doneUrl = (id) => @json(url('reminders')) + '/' + id + '/done';
    let currentReminderId = null;
    let showing = false;

    function snoozeUntil(id) {
        const raw = sessionStorage.getItem('reminder_snooze_' + id);
        return raw ? parseInt(raw, 10) : 0;
    }
    function isSnoozed(id) {
        return Date.now() < snoozeUntil(id);
    }
    function setSnooze(id, minutes) {
        sessionStorage.setItem('reminder_snooze_' + id, String(Date.now() + minutes * 60 * 1000));
    }

    function checkReminders() {
        if (showing) return;
        fetch(urgentUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
            .then(r => r.json())
            .then(reminders => {
                const next = (reminders || []).find(r => !isSnoozed(r.id));
                if (next) showReminderNotification(next);
            })
            .catch(() => {});
    }

    function showReminderNotification(reminder) {
        currentReminderId = reminder.id;
        showing = true;
        notificationContent.innerHTML = `
            <div>
                <h6 class="mb-2"></h6>
                <p class="text-muted mb-2 reminder-desc"></p>
                <div class="d-flex align-items-center text-warning">
                    <i class="fas fa-clock me-1"></i>
                    <small class="reminder-time"></small>
                </div>
            </div>
        `;
        notificationContent.querySelector('h6').textContent = reminder.title || '';
        const desc = notificationContent.querySelector('.reminder-desc');
        if (reminder.description) {
            desc.textContent = reminder.description;
        } else {
            desc.remove();
        }
        notificationContent.querySelector('.reminder-time').textContent = reminder.time_text || '';
        notification.style.display = 'block';
        if (window.playAsasSound) window.playAsasSound();
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification('تذكير', { body: (reminder.title || '') + '\n' + (reminder.time_text || ''), tag: 'reminder-' + reminder.id });
        }
    }

    window.closeReminderNotification = function () {
        notification.style.display = 'none';
        currentReminderId = null;
        showing = false;
    };

    window.snoozeReminder = function () {
        if (!currentReminderId) return;
        setSnooze(currentReminderId, 10);
        closeReminderNotification();
    };

    doneBtn?.addEventListener('click', function () {
        if (!currentReminderId) return;
        const id = currentReminderId;
        fetch(doneUrl(id), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        }).then(() => {
            sessionStorage.removeItem('reminder_snooze_' + id);
            closeReminderNotification();
            setTimeout(checkReminders, 400);
        }).catch(() => closeReminderNotification());
    });

    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }

    setInterval(checkReminders, 60000);
    setTimeout(checkReminders, 2500);
    window.addEventListener('focus', checkReminders);
});
</script>
@endauth

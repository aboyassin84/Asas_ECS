<!-- إشعار وثائق وردود جديدة -->
<div id="documentToast" class="toast hide" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header" onclick="openAllNotifications()" style="cursor: pointer;">
        <div class="notification-icon">
            <i class="fas fa-bell swing-bell"></i>
            <span class="notification-pulse"></span>
        </div>
        <strong class="me-auto ms-2">إشعارات جديدة</strong>
        <small class="text-muted" id="notification-time">الآن</small>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" onclick="hideNotificationToast(event)"></button>
    </div>
    <div class="toast-body">
        <div class="notification-item" id="documents-notification" onclick="openDocuments()">
            <div class="notification-icon-wrapper">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="notification-content">
                <div class="notification-title">وثائق جديدة</div>
                <div class="notification-count">
                    <span id="doc-count" class="count-badge">0</span> وثيقة
                </div>
                <div class="notification-preview" id="doc-preview"></div>
            </div>
            <div class="notification-arrow">
                <i class="fas fa-chevron-left"></i>
            </div>
        </div>
        <!-- وثائق CC -->
<div class="notification-item" id="cc-notification" onclick="openCC()">
    <div class="notification-icon-wrapper">
        <i class="fas fa-copy"></i>
    </div>
    <div class="notification-content">
        <div class="notification-title">نسخ موجّهة (CC)</div>
        <div class="notification-count">
            <span id="cc-count" class="count-badge">0</span> وثيقة
        </div>
        <div class="notification-preview" id="cc-preview"></div>
    </div>
    <div class="notification-arrow">
        <i class="fas fa-chevron-left"></i>
    </div>
</div>
        <div class="notification-item" id="chat-notification" onclick="openChats()">
            <div class="notification-icon-wrapper">
                <i class="fas fa-comments"></i>
            </div>
            <div class="notification-content">
                <div class="notification-title">غرفة محادثة</div>
                <div class="notification-count">
                    <span id="chat-count" class="count-badge">0</span> دعوة
                </div>
                <div class="notification-preview" id="chat-preview"></div>
            </div>
            <div class="notification-arrow">
                <i class="fas fa-chevron-left"></i>
            </div>
        </div>
        <div class="notification-item" id="replies-notification" onclick="openReplies()">
            <div class="notification-icon-wrapper">
                <i class="fas fa-reply"></i>
            </div>
            <div class="notification-content">
                <div class="notification-title">ردود جديدة</div>
                <div class="notification-count">
                    <span id="reply-count" class="count-badge">0</span> رد
                </div>
                <div class="notification-preview" id="reply-preview"></div>
            </div>
            <div class="notification-arrow">
                <i class="fas fa-chevron-left"></i>
            </div>
        </div>
        
        <div class="notification-footer">
            <button class="btn btn-sm btn-outline-secondary mt-2" onclick="hideNotificationToast(event)">
                إخفاء الإشعار
            </button>
        </div>
    </div>
</div>


<style>
    /* ===== الشكل الأساسي ===== */
    #documentToast {
        position: fixed;
        top: 30px;
        left: 30px;
        z-index: 1025;
        width: 350px;
        background: #fff;
        border: 1px solid rgba(212, 168, 86, .35);
        border-radius: 16px;
        box-shadow: 0 16px 40px rgba(18, 22, 27, 0.22);
        overflow: hidden;
        opacity: 0;
        transform: translateX(-120%) scale(0.9);
        transition: all 0.45s cubic-bezier(0.16, 1, 0.3, 1);
        font-family: Cairo, Tajawal, sans-serif;
    }
    #documentToast.show {
        opacity: 1;
        transform: translateX(0) scale(1);
    }

    /* ===== رأس التوست ===== */
    .toast-header {
        background: linear-gradient(135deg, #12161b, #1b2129);
        color: #f0d39a;
        border-radius: 0;
        display: flex;
        align-items: center;
        padding: 12px 15px;
        border-bottom: 2px solid #d4a856;
        transition: background 0.3s;
    }
    .toast-header:hover {
        background: linear-gradient(135deg, #1b2129, #12161b);
    }

    /* أيقونة الإشعار مع تأثير النبض */
    .notification-icon {
        position: relative;
        width: 24px;
        height: 24px;
    }
    .swing-bell {
        font-size: 20px;
        color: #ffcc00;
        position: relative;
        z-index: 2;
    }
    .notification-pulse {
        position: absolute;
        top: 0;
        left: 0;
        width: 24px;
        height: 24px;
        background: rgba(255, 204, 0, 0.4);
        border-radius: 50%;
        animation: pulse-ring 2s infinite;
    }

    /* ===== جسم الإشعار ===== */
    .toast-body {
        padding: 20px;
        font-size: 14px;
        line-height: 1.5;
        background: #fafbfc;
    }

    /* عناصر الإشعار الفردية */
    .notification-item {
        display: flex;
        align-items: center;
        padding: 12px;
        margin-bottom: 10px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        cursor: pointer;
        position: relative;
    }
    .notification-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0,0,0,0.1);
        background: #f8f9fa;
    }
    .notification-item:active {
        transform: translateY(0);
    }
    #documents-notification {
        border-left-color: #d4a856;
    }
    #chat-notification {
        border-left-color: #5aa36c;
    }
    #replies-notification {
        border-left-color: #28a745;
    }

    /* أيقونات العناصر */
    .notification-icon-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 12px;
        flex-shrink: 0;
        transition: transform 0.2s;
    }
    .notification-item:hover .notification-icon-wrapper {
        transform: scale(1.1);
    }
    #documents-notification .notification-icon-wrapper {
        background: rgba(212, 168, 86, 0.16);
        color: #b88a33;
    }
    #chat-notification .notification-icon-wrapper {
        background: rgba(90, 163, 108, 0.14);
        color: #3d7a4c;
    }
    #replies-notification .notification-icon-wrapper {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
    }

    /* محتوى الإشعار */
    .notification-content {
        flex-grow: 1;
        min-width: 0;
    }
    .notification-title {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 4px;
        font-size: 15px;
    }
    .notification-count {
        font-size: 13px;
        color: #6c757d;
        margin-bottom: 3px;
    }
    .notification-preview {
        font-size: 12px;
        color: #6c757d;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 200px;
        height: 18px;
    }

    /* سهم التنقل */
    .notification-arrow {
        color: #adb5bd;
        transition: transform 0.2s, color 0.2s;
        margin-right: 5px;
    }
    .notification-item:hover .notification-arrow {
        color: #0066cc;
        transform: translateX(-3px);
    }

    /* تذييل الإشعار */
    .notification-footer {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid rgba(0,0,0,0.05);
        text-align: center;
    }

    /* ===== حركة الجرس ===== */
    @keyframes swing {
        0%, 100% { transform: rotate(0deg); }
        20% { transform: rotate(12deg); }
        40% { transform: rotate(-12deg); }
        60% { transform: rotate(8deg); }
        80% { transform: rotate(-8deg); }
    }
    .swing-bell {
        animation: swing 1.5s ease-in-out infinite;
        transform-origin: top center;
    }

    /* تأثير النبض للخلفية */
    @keyframes pulse-ring {
        0% {
            transform: scale(0.8);
            opacity: 1;
        }
        80%, 100% {
            transform: scale(2);
            opacity: 0;
        }
    }

    /* ===== العدد (badge) متحرك ===== */
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
    .count-badge {
        display: inline-block;
        min-width: 24px;
        padding: 2px 6px;
        background: #12161b;
        color: white;
        border-radius: 12px;
        font-weight: bold;
        text-align: center;
        font-size: 12px;
        animation: pulse 1.5s infinite;
        margin-left: 5px;
    }

    /* ===== الأزرار مع تأثير hover ===== */
    .btn-outline-secondary {
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 4px 10px;
        font-size: 12px;
    }
    .btn-outline-secondary:hover {
        background: #6c757d;
        color: white;
    }

    /* زر الإغلاق */
    .btn-close {
        opacity: 0.7;
        transition: opacity 0.2s;
    }
    .btn-close:hover {
        opacity: 1;
    }

    /* وقت الإشعار */
    #notification-time {
        font-size: 11px;
        opacity: 0.8;
    }

    /* إخفاء العناصر التي ليس لها محتوى */
    .notification-item.hidden {
        display: none;
    }
    .notification-preview.hidden {
        display: none;
    }

    /* تأثيرات دخول للعناصر */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .notification-item {
        animation: fadeInUp 0.4s ease forwards;
    }
    #replies-notification {
        animation-delay: 0.1s;
    }
    
    /* تخصيص CC بلون مختلف */
#cc-notification {
    border-left-color: #ff9800;
}
#cc-notification .notification-icon-wrapper {
    background: rgba(255, 152, 0, 0.1);
    color: #ff9800;
}

@media (max-width: 991.98px) {
    #documentToast,
    #documentToast.show {
        width: min(380px, calc(100% - 32px)) !important;
        max-width: 380px;
        left: 50% !important;
        right: auto !important;
        top: 50% !important;
        bottom: auto !important;
        transform: translate(-50%, -50%) !important;
        z-index: 20040;
    }
}

</style>

<script>
// =============== المتغيرات الأساسية ===============
let toastShown = false;
let soundInterval = null;

function showOsInboxNotification(total, documentsCount, repliesCount, chatsCount) {
    if (window.ECS_IMPERSONATING) return;
    if (!('Notification' in window) || Notification.permission !== 'granted') return;

    const parts = [];
    if (documentsCount) parts.push(documentsCount + ' وثيقة');
    if (repliesCount) parts.push(repliesCount + ' رد');
    if (chatsCount) parts.push(chatsCount + ' محادثة');
    const body = parts.length ? parts.join(' • ') : ('لديك ' + total + ' إشعار جديد');
    const title = 'منظومة المراسلات';
    const icon = @json(asset('pwa/notify-icon.png'));
    const options = {
        body: body,
        icon: icon,
        badge: icon,
        tag: 'ecs-inbox',
        renotify: true,
        dir: 'rtl',
        lang: 'ar',
        vibrate: [140, 70, 140]
    };

    if (navigator.serviceWorker && navigator.serviceWorker.ready) {
        navigator.serviceWorker.ready.then(function (reg) {
            if (reg.showNotification) {
                return reg.showNotification(title, options);
            }
            new Notification(title, options);
        }).catch(function () {
            try { new Notification(title, options); } catch (e) {}
        });
        return;
    }

    try { new Notification(title, options); } catch (e) {}
}

const toastEl = document.getElementById('documentToast');
const docCountEl = document.getElementById('doc-count');
const ccCountEl = document.getElementById('cc-count'); // ← جديد
const replyCountEl = document.getElementById('reply-count');
const chatCountEl = document.getElementById('chat-count');
const docPreviewEl = document.getElementById('doc-preview');
const ccPreviewEl = document.getElementById('cc-preview'); // ← جديد
const replyPreviewEl = document.getElementById('reply-preview');
const documentsNotification = document.getElementById('documents-notification');
const ccNotification = document.getElementById('cc-notification'); // ← جديد
const repliesNotification = document.getElementById('replies-notification');
const chatNotification = document.getElementById('chat-notification');
const chatPreviewEl = document.getElementById('chat-preview');
let chatJumpUrl = "{{ route('chat.rooms.index') }}";
const notificationTimeEl = document.getElementById('notification-time');
let toast = null;

// =============== التهيئة عند تحميل الصفحة ===============
if (toastEl && docCountEl && ccCountEl && replyCountEl && chatCountEl) {
    toast = new bootstrap.Toast(toastEl, { 
        autohide: false,
        animation: true
    });

    // عند إغلاق الـ Toast عبر Bootstrap (حتى لو لم تستخدم autohide)
    toastEl.addEventListener('hidden.bs.toast', () => {
        hideNotificationToast();
    });

    // =============== الدوال ===============
    function updateNotificationTime() {
        const now = new Date();
        notificationTimeEl.textContent = now.toLocaleTimeString('ar-SA', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    }

    function openDocuments() {
        window.location.href = "{{ route('documents.inbox') }}?filter=unread";
    }

    function openCC() { // ← دالة جديدة
        window.location.href = "{{ route('documents.cc') }}?filter=unread";
    }

    function openReplies() {
        window.location.href = "{{ route('documents.inbox') }}?filter=replies";
    }

    function openChats() {
        window.location.href = chatJumpUrl || "{{ route('chat.rooms.index') }}";
    }
    window.openChats = openChats;
    
    function openAllNotifications() {
        window.location.href = "{{ route('documents.inbox') }}";
    }

    // دالة مساعدة لمعالجة المعاينات
    function updatePreview(element, preview) {
        if (preview) {
            element.textContent = preview;
            element.classList.remove('hidden');
        } else {
            element.classList.add('hidden');
        }
    }

    // دالة تشغيل الصوت
    function playNotificationSound() {
        if (window.playAsasSound) {
            window.playAsasSound();
            return;
        }
    }

    // دالة إعداد تكرار الصوت
    function setupSoundInterval() {
        soundInterval = setInterval(() => {
            if (toastShown && window.playAsasSound) {
                window.playAsasSound();
            }
        }, 300000);
    }

    // =============== دالة جلب الإشعارات ===============
    function checkUnreadNotifications() {
        fetch('{{ route('notifications.unread.count') }}')
            .then(response => {
                if (!response.ok) throw new Error('فشل الاتصال');
                return response.json();
            })
            .then(data => {
                const documentsCount = data.documents || 0;
                const ccCount = data.cc_documents || 0; // ← جديد
                const repliesCount = data.replies || 0;
                const chatsCount = data.chats || 0;
                const docPreview = data.doc_preview || "";
                const ccPreview = data.cc_preview || ""; // ← جديد
                const replyPreview = data.reply_preview || "";
                const chatPreview = data.chat_preview || "";
                chatJumpUrl = data.chat_url || chatJumpUrl;
                
                // تحديث العناصر
                docCountEl.textContent = documentsCount;
                ccCountEl.textContent = ccCount; // ← جديد
                replyCountEl.textContent = repliesCount;
                chatCountEl.textContent = chatsCount;
                
                // تحديث المعاينات
                updatePreview(docPreviewEl, docPreview);
                updatePreview(ccPreviewEl, ccPreview); // ← جديد
                updatePreview(replyPreviewEl, replyPreview);
                updatePreview(chatPreviewEl, chatPreview);
                
                // إظهار/إخفاء العناصر حسب العدد
                documentsNotification.classList.toggle('hidden', documentsCount <= 0);
                ccNotification.classList.toggle('hidden', ccCount <= 0); // ← جديد
                repliesNotification.classList.toggle('hidden', repliesCount <= 0);
                chatNotification.classList.toggle('hidden', chatsCount <= 0);

                const total = documentsCount + ccCount + repliesCount + chatsCount;
                
                if (total > 0) {
                    if (!toastShown) {
                        updateNotificationTime();
                        toast.show();
                        showOsInboxNotification(total, documentsCount, repliesCount, chatsCount);
                        
                        // تشغيل الصوت أول مرة
                        playNotificationSound();
                        
                        // بدء تكرار الصوت
                        setupSoundInterval();

                        toastShown = true;
                    }
                } else {
                    if (toastShown) {
                        hideNotificationToast(); // سيُخفي الإشعار ويوقف الصوت
                    }
                }
            })
            .catch(err => {
                console.error('خطأ في جلب الإشعارات:', err);
            });
    }

    // =============== دالة إغلاق الإشعار (عالمية) ===============
    window.hideNotificationToast = function (event) {
        if (event && event.stopPropagation) {
            event.stopPropagation();
        }
        if (toast && toastShown) {
            toast.hide();
            toastShown = false;

            // إيقاف تكرار الصوت
            if (soundInterval) {
                clearInterval(soundInterval);
                soundInterval = null;
            }
        }
    };

    // =============== بدء التشغيل ===============
    document.addEventListener('DOMContentLoaded', function () {
        // إخفاء التوست في البداية
        toastEl.classList.add('hide');
        
        // إخفاء العناصر التي ليس لها محتوى في البداية
        documentsNotification.classList.add('hidden');
        ccNotification.classList.add('hidden');
        repliesNotification.classList.add('hidden');
        chatNotification.classList.add('hidden');
        
        // أول فحص بعد تأخير قصير
        setTimeout(checkUnreadNotifications, 1500);
        
        // فحص دوري كل 30 ثانية
        setInterval(checkUnreadNotifications, 30000);
    });
}

// =============== تأثيرات الماوس (اختياري لكن موجود في الأصل) ===============
document.addEventListener('DOMContentLoaded', function() {
    const notificationItems = document.querySelectorAll('.notification-item');
    notificationItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 2px 8px rgba(0,0,0,0.05)';
        });
    });
});
</script>
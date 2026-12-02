window.$ = window.jQuery;

console.log("app.js تم تحميله بنجاح!");


$(document).ready(function () {
    $('.select2').select2({
        allowClear: true,
        width: '100%'
    });

    $(document).on('select2:open', function () {
        setTimeout(() => {
            let searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) {
                searchField.focus();
            }
        }, 100);
    });
});


// استعادة اللون المحفوظ عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function () {
    const savedColor = localStorage.getItem('background-color');
    if (savedColor) {
        document.body.style.backgroundColor = savedColor;
    }
});



$(document).ready(function () {
    $('.DataTable').each(function () {
        // تجاهل جدول الحضور
        if ($(this).attr('id') === 'attendanceTable') return;

        var isMobile = window.innerWidth < 992;
        $(this).DataTable({
            "autoWidth": false,
            "pageLength": isMobile ? 10 : 25,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "الكل"]],
            "language": {
                "lengthMenu": "عرض _MENU_ بالصفحة",
                "zeroRecords": "لا توجد سجلات متاحة",
                "info": "عرض _TOTAL_ من _MAX_ سجل",
                "infoEmpty": "لا توجد سجلات متاحة",
                "infoFiltered": "",
                "paginate": {
                    "first": "الأولى",
                    "last": "الأخيرة",
                    "next": "التالية",
                    "previous": "السابقة"
                },
                "search": "بحث:"
            },
            "dom": isMobile
                ? '<"dt-tools"Bf>rt<"dt-nav"ip>'
                : '<"top-bar d-flex justify-content-between align-items-center mb-3"lfB>rt<"bottom-bar d-flex justify-content-between align-items-center mt-3"ip>',
            "buttons": [
                {
                    extend: 'excelHtml5',
                    text: isMobile ? 'Excel' : 'تصدير Excel',
                    className: 'dt-btn-compact',
                    exportOptions: {
                        columns: ':visible'
                    }
                },
                {
                    extend: 'print',
                    text: isMobile ? 'طباعة' : 'طباعة',
                    className: 'dt-btn-compact',
                    exportOptions: {
                        columns: ':visible'
                    },
                    customize: function (win) {
                        // اتجاه الصفحة
                        $(win.document.body).css('direction', 'rtl');
                        $(win.document.body).css('padding', '20mm 25mm');

                        // تاريخ الطباعة الحالي
                        const now = new Date();
                        const formattedDate = now.toLocaleDateString('ar-EG') + ' - ' + now.toLocaleTimeString('ar-EG');
                        
                        // اسم المستخدم من متغير JavaScript
                        const userName = window.currentUserName || 'مستخدم غير معروف';

                        // رأس الصفحة للطباعة
                        const header = `
                              <div style="text-align: center; margin-bottom: 30px;">
            <img src="${logoUrl}" alt="الشعار" style="height: 80px; margin-bottom: 10px;">
            <h2 style="margin: 0; font-weight: bold;">${companyName}</h2>
            <p style="margin: 0; font-size: 14px;">تاريخ الطباعة: ${formattedDate}</p>
            <p style="margin: 0; font-size: 14px;">تمت الطباعة بواسطة: ${currentUserName}</p>
        </div>
    `;
                        $(win.document.body).prepend(header);

                        // تنسيق الجدول
                        $(win.document.body).find('table')
                            .addClass('display')
                            .css('width', '100%')
                            .css('font-size', '14px')
                            .css('border-collapse', 'collapse');

                        $(win.document.body).find('table th, table td')
                            .css('padding', '8px')
                            .css('border', '1px solid #ccc');
                    }
                }
            ],
            "infoCallback": function (settings, start, end, max, total, pre) {
                return "عرض " + total + " من " + max + " سجل";
            },
            "drawCallback": function (settings) {
                var api = this.api();
                var startIndex = api.page.info().start;
                api.rows({ page: 'current' }).nodes().each(function (node, index) {
                    $(node).find('td:first').html(startIndex + index + 1);
                });
            }
        });
    });
});




document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.delete-category').forEach(button => {
        button.addEventListener('click', function () {
            let categoryId = this.getAttribute('data-id');

            Swal.fire({
                title: "هل أنت متأكد من الحذف؟",
                text: "لن يمكنك التراجع عن هذا!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#d33",
                cancelButtonColor: "#3085d6",
                confirmButtonText: "نعم، احذف!",
                cancelButtonText: "إلغاء"
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = document.createElement('form');
                    form.method = "POST";
                    form.action = `/categories/${categoryId}`;
                    form.innerHTML = `
                            @csrf
                            @method('DELETE')
                        `;
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
});


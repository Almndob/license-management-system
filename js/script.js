// ملف JavaScript الرئيسي
// Main JavaScript File

document.addEventListener('DOMContentLoaded', function() {
    
    // التحقق من صحة النموذج
    function validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form) return false;
        
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                showFieldError(field, 'هذا الحقل مطلوب');
                isValid = false;
            } else {
                clearFieldError(field);
            }
        });
        
        return isValid;
    }
    
    // عرض خطأ في الحقل
    function showFieldError(field, message) {
        clearFieldError(field);
        field.style.borderColor = '#e74c3c';
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'field-error';
        errorDiv.style.color = '#e74c3c';
        errorDiv.style.fontSize = '0.875rem';
        errorDiv.style.marginTop = '0.25rem';
        errorDiv.textContent = message;
        
        field.parentNode.appendChild(errorDiv);
    }
    
    // إزالة خطأ الحقل
    function clearFieldError(field) {
        field.style.borderColor = '#ddd';
        const errorDiv = field.parentNode.querySelector('.field-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    // تتبع الطلب
    function trackRequest() {
        const trackingNumber = document.getElementById('tracking_number');
        const resultDiv = document.getElementById('tracking_result');
        
        if (!trackingNumber || !trackingNumber.value.trim()) {
            showAlert('يرجى إدخال رقم الطلب أو رقم السجل التجاري', 'danger');
            return;
        }
        
        // إظهار مؤشر التحميل
        resultDiv.innerHTML = '<div class="text-center"><div class="loading"></div> جاري البحث...</div>';
        
        // إرسال طلب AJAX
        fetch('track_request.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'tracking_number=' + encodeURIComponent(trackingNumber.value)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayTrackingResult(data.request);
            } else {
                resultDiv.innerHTML = '<div class="alert alert-danger">' + data.message + '</div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            resultDiv.innerHTML = '<div class="alert alert-danger">حدث خطأ في البحث</div>';
        });
    }
    
    // عرض نتيجة التتبع
    function displayTrackingResult(request) {
        const resultDiv = document.getElementById('tracking_result');
        const statusClass = getStatusClass(request.status);
        
        resultDiv.innerHTML = `
            <div class="card">
                <div class="card-title">تفاصيل الطلب</div>
                <table class="table">
                    <tr>
                        <th>رقم الطلب</th>
                        <td>REQ${String(request.id).padStart(6, '0')}</td>
                    </tr>
                    <tr>
                        <th>اسم المحل</th>
                        <td>${request.shop_name}</td>
                    </tr>
                    <tr>
                        <th>نوع النشاط</th>
                        <td>${request.activity_type}</td>
                    </tr>
                    <tr>
                        <th>رقم السجل التجاري</th>
                        <td>${request.commercial_reg_no}</td>
                    </tr>
                    <tr>
                        <th>اسم صاحب الترخيص</th>
                        <td>${request.owner_name}</td>
                    </tr>
                    <tr>
                        <th>تاريخ التقديم</th>
                        <td>${formatDate(request.submission_date)}</td>
                    </tr>
                    <tr>
                        <th>الحالة</th>
                        <td><span class="status-badge ${statusClass}">${request.status}</span></td>
                    </tr>
                </table>
            </div>
        `;
    }
    
    // تحديث حالة الطلب (للمشرف)
    function updateRequestStatus(requestId, newStatus) {
        if (!confirm('هل أنت متأكد من تغيير حالة الطلب؟')) {
            return;
        }
        
        fetch('update_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `request_id=${requestId}&status=${encodeURIComponent(newStatus)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('تم تحديث حالة الطلب بنجاح', 'success');
                location.reload();
            } else {
                showAlert('حدث خطأ في تحديث الحالة', 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('حدث خطأ في الاتصال', 'danger');
        });
    }
    
    // عرض رسالة تنبيه
    function showAlert(message, type = 'info') {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type}`;
        alertDiv.textContent = message;
        
        // إدراج الرسالة في أعلى الصفحة
        const container = document.querySelector('.container');
        if (container) {
            container.insertBefore(alertDiv, container.firstChild);
            
            // إزالة الرسالة بعد 5 ثوان
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }
    }
    
    // تحديد فئة CSS للحالة
    function getStatusClass(status) {
        switch(status) {
            case 'مستلم':
                return 'status-received';
            case 'تحت التدقيق':
                return 'status-reviewing';
            case 'موافق عليه':
                return 'status-approved';
            case 'مرفوض':
                return 'status-rejected';
            default:
                return 'status-received';
        }
    }
    
    // تنسيق التاريخ
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('ar-SA');
    }
    
    // معالجة رفع الملفات
    function handleFileUpload() {
        const fileInput = document.getElementById('documents');
        const fileLabel = document.querySelector('.file-upload-label');
        
        if (fileInput && fileLabel) {
            fileInput.addEventListener('change', function() {
                const files = this.files;
                if (files.length > 0) {
                    let fileNames = [];
                    for (let i = 0; i < files.length; i++) {
                        fileNames.push(files[i].name);
                    }
                    fileLabel.innerHTML = `
                        <i class="fas fa-check-circle"></i>
                        <div>تم اختيار ${files.length} ملف</div>
                        <small>${fileNames.join(', ')}</small>
                    `;
                } else {
                    fileLabel.innerHTML = `
                        <i class="fas fa-cloud-upload-alt"></i>
                        <div>اضغط لاختيار الملفات</div>
                        <small>PDF, JPG, PNG, DOC (حد أقصى 5 ميجابايت)</small>
                    `;
                }
            });
        }
    }
    
    // معالجة النموذج المودال
    function handleModal() {
        const modal = document.getElementById('documentModal');
        const closeBtn = document.querySelector('.modal-close');
        
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
        }
        
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    }
    
    // عرض المستندات
    function viewDocuments(requestId) {
        fetch(`get_documents.php?request_id=${requestId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayDocuments(data.documents);
            } else {
                showAlert('لا توجد مستندات لهذا الطلب', 'info');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('حدث خطأ في جلب المستندات', 'danger');
        });
    }
    
    // عرض قائمة المستندات
    function displayDocuments(documents) {
        const modal = document.getElementById('documentModal');
        const modalBody = modal.querySelector('.modal-body');
        
        let documentsHtml = '<div class="documents-list">';
        documents.forEach(doc => {
            documentsHtml += `
                <div class="document-item">
                    <i class="fas fa-file"></i>
                    <span>${doc.file_name}</span>
                    <a href="${doc.file_path}" target="_blank" class="btn btn-primary btn-sm">عرض</a>
                </div>
            `;
        });
        documentsHtml += '</div>';
        
        modalBody.innerHTML = documentsHtml;
        modal.style.display = 'block';
    }
    
    // تهيئة الصفحة
    function initializePage() {
        handleFileUpload();
        handleModal();
        
        // ربط الأحداث
        const trackBtn = document.getElementById('track_btn');
        if (trackBtn) {
            trackBtn.addEventListener('click', trackRequest);
        }
        
        // ربط أحداث تحديث الحالة
        const statusButtons = document.querySelectorAll('.status-btn');
        statusButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const requestId = this.dataset.requestId;
                const newStatus = this.dataset.status;
                updateRequestStatus(requestId, newStatus);
            });
        });
        
        // ربط أحداث عرض المستندات
        const viewDocBtns = document.querySelectorAll('.view-docs-btn');
        viewDocBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const requestId = this.dataset.requestId;
                viewDocuments(requestId);
            });
        });
        
        // التحقق من النماذج عند الإرسال
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!validateForm(this.id)) {
                    e.preventDefault();
                }
            });
        });
    }
    
    // تشغيل التهيئة
    initializePage();
    
    // جعل الدوال متاحة عالمياً
    window.trackRequest = trackRequest;
    window.updateRequestStatus = updateRequestStatus;
    window.viewDocuments = viewDocuments;
    window.showAlert = showAlert;
});

// دالة تحديث الوقت الحقيقي (اختيارية)
function updateDateTime() {
    const now = new Date();
    const dateTimeElement = document.getElementById('current-datetime');
    if (dateTimeElement) {
        dateTimeElement.textContent = now.toLocaleString('ar-SA');
    }
}

// تحديث الوقت كل ثانية
setInterval(updateDateTime, 1000);

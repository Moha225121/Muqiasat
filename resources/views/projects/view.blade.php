@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-primary fw-bold">عرض المشروع</h2>
<p class="mb-4 text-secondary">اختر المدينة والمشروع لعرض تفاصيله.</p>

<div class="card shadow-sm p-4 animate__animated animate__fadeIn">
    <form id="projectForm">
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="citySelect" class="form-label">المدينة</label>
                <select class="form-select" id="citySelect" required>
                    <option selected disabled value="">اختر المدينة...</option>
                    
                    <option value="2">بنغازي</option>
                    
                    <option value="4">القبة</option>
                    <option value="5">الجنوب</option>
                    <option value="6">الجبل الأخضر</option>
                    <option value="7">أجدابيا</option>
                    <option value="8">درنة</option>
                    <option value="9">المرج</option>
                    <option value="10">الكفرة</option>
                    <option value="11">الواحات</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="projectSelect" class="form-label">المشروع</label>
                <select class="form-select" id="projectSelect" required>
                    <option selected disabled value="">اختر المشروع...</option>
                    {{-- Projects will be populated here dynamically by JavaScript --}}
                </select>
            </div>
        </div>
        <button type="submit" class="btn bg-custom-blue text-white w-100">
            <i class="bi bi-check-circle-fill me-2"></i> تأكيد
        </button>
    </form>
</div>

{{-- Placeholder for project details once selected --}}
<div id="projectDetails" class="mt-5 card shadow-sm p-4 animate__animated animate__fadeIn" style="display:none;">
    <h3 class="text-primary">تفاصيل المشروع: <span id="selectedProjectName"></span></h3>
    <ul class="list-group list-group-flush mt-3">
        <li class="list-group-item d-flex justify-content-between align-items-center">
            قيمة العقد الإجمالية: <span id="totalContractDetail" class="badge bg-success rounded-pill"></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            نسبة الإنجاز: <span id="completionDetail" class="badge bg-info rounded-pill"></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            حالة المشروع: <span id="projectStatusDetail" class="badge bg-primary rounded-pill"></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            نوع المشروع: <span id="projectTypeDetail" class="badge bg-primary rounded-pill"></span>
        </li>
    </ul>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const projectForm = document.getElementById('projectForm');
        const citySelect = document.getElementById('citySelect');
        const projectSelect = document.getElementById('projectSelect');
        const projectDetailsDiv = document.getElementById('projectDetails');

        // Combined data for all projects by city
        const allProjectsByCity = {
            '2': [ // Benghazi
                { id: 1, project_name: 'مبنى مديرية الامن بنغازي', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 2, project_name: 'الحرس البلدي الإدارة الرئيسية وملحقاتها', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 3, project_name: 'السجل المدني بنغازي الجديدة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 4, project_name: 'جهاز البحث الجنائي', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 5, project_name: 'شرطة الاداب وملحقاتة', contractor: 'غير محدد', completion_percentage: '19%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 6, project_name: 'قسم النجدة بنغازي', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 7, project_name: 'السجل المدني السلماني 602', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 8, project_name: 'السجل المدني السلماني الغربي', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 9, project_name: 'الإدارة العامة لقسم المرور والتراخيص', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'جاري' },
                { id: 10, project_name: 'بدل مبيت إدارة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 11, project_name: 'فرع إدارة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام' },
                { id: 12, project_name: 'مشروع صيانة غرفة العمليات والمبيت', contractor: 'غير محدد', completion_percentage: '92%', project_type: 'صيانة', notes: 'تم الاستلام' },
                { id: 13, project_name: 'نقلية وغسيل لفرع الدعم المركزي', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'انشاء', notes: 'جاري' },
                { id: 14, project_name: 'موقف سيارات بدل مبيت إدارةالدعم المركزي', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'انشاء', notes: 'جاري' },
                { id: 15, project_name: 'السور بالكامل إدارةالدعم المركزي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 16, project_name: 'مخزن تموين لفرع الدعم المركزي', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 17, project_name: 'مبنى إدارة مباحث الجوازات / الرحبة', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'صيانة', notes: 'جاري' },
                { id: 18, project_name: 'الإدارة العامة للتفتيش', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'صيانة', notes: 'جاري' },
                { id: 19, project_name: 'مركز شرطة الفعكات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'إنشاء', notes: 'تم الاستلام' },
                { id: 20, project_name: 'مركز شرطة دريانة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'إنشاء', notes: 'تم الاستلام' },
                { id: 21, project_name: 'مركز شرطة برسس', contractor: 'غير محدد', completion_percentage: '91%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 22, project_name: 'مركز شرطة المبني', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 23, project_name: 'مقر ادارة الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 24, project_name: 'مقر فرع الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 25, project_name: 'مقر الحرس البلدي بنغازي الجديد', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 26, project_name: 'مقر الحرس البلدي الليثي القديم', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 27, project_name: 'مركز شرطة راس عبيدة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 28, project_name: 'التفتيش والمتابعة التابع لمديرية امن بنغازي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 29, project_name: 'التمويل والامداد التابع لمديرية امن بنغازي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 30, project_name: 'مركز شرطة الحدائق', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام' },
                { id: 31, project_name: 'مركز شرطة البركة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام' },
                { id: 32, project_name: 'مركز شرطة القوارشة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري' },
                { id: 33, project_name: 'مركز شرطة بنينة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري' },
                { id: 34, project_name: 'مركز شرطة العروبة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'صيانة', notes: 'جاري' },
                { id: 35, project_name: 'مركز شرطة الكويفية', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري' },
                { id: 36, project_name: 'مركز شرطة سيدي خليفة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري' },
                { id: 37, project_name: 'مركز شرطة الصابري', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري' },
                { id: 38, project_name: 'مركز شرطة بوعطني', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام' },
                { id: 39, project_name: 'مركز شرطة النواقية', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري' },
                { id: 40, project_name: 'مركز شرطة قمينس', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'صيانة', notes: 'جاري' },
                { id: 41, project_name: 'مركز شرطة المقرون', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'صيانة', notes: 'جاري' },
                { id: 42, project_name: 'مركز شرطة سلوق', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'صيانة', notes: 'جاري' },
                { id: 43, project_name: 'مركز شرطة الحدائق الابيار', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 44, project_name: 'مركز شرطة مسوس', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 45, project_name: 'مركز شرطة المليطانية', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 46, project_name: 'مركز شرطة السلك', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 47, project_name: 'مركز شرطة اجحيشية', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 48, project_name: 'مركز شرطة السرايا الحمرا', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'صيانة', notes: 'جاري' },
                { id: 49, project_name: 'جهاز مكافحة المخدرات', contractor: 'غير محدد', completion_percentage: '30%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 50, project_name: 'السجل المدني شارع الخليج', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 51, project_name: 'السجل المدني سلوق', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 52, project_name: 'السجل المدني بوعطني', contractor: 'غير محدد', completion_percentage: '33%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 53, project_name: 'السجل المدني المقزحة', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 54, project_name: 'السجل المدني الساحل الحمدة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 55, project_name: 'جهاز الحرس البلدي القوارشة', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 56, project_name: 'جهاز الحرس البلدي بنينا', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 57, project_name: 'جهاز الحرس البلدي السلاوي', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 58, project_name: 'مقر السجل المدني سيدي خليفة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 59, project_name: 'مقر الجوازات سيدي خليفة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 60, project_name: 'السجل المدني المقرون', contractor: 'غير محدد', completion_percentage: '30%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 61, project_name: 'السجل المدني قمينس', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 62, project_name: 'مقر الجوازات جيرة', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 63, project_name: 'مقر الجوازات بنينا', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 64, project_name: 'الإدارة العامة للمرور والتراخيص', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام' },
                { id: 65, project_name: 'مقر الشرطة الزراعية تيكا', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 66, project_name: 'مقر الشرطة الزراعية بوعطني', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'صيانة', notes: 'جاري' },
                { id: 67, project_name: 'مركز شرطة الفويهات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام' },
                { id: 68, project_name: 'مركز شرطة بومريم', contractor: 'غير محدد', completion_percentage: '30%', project_type: 'أنشاء', notes: 'جاري' },
                { id: 69, project_name: 'مركز شرطة الابيار صيانة', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'صيانة', notes: 'جاري' },
                { id: 70, project_name: 'مركز شرطة المقزحة', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'انشاء', notes: 'جاري' },
                { id: 71, project_name: 'الدفاع المدني المليطانية', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'انشاء', notes: 'جاري' },
                { id: 72, project_name: 'السجل المدني المليطانية', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'انشاء', notes: 'جاري' },
                { id: 73, project_name: 'مركز شرطة الحمدة', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'انشاء', notes: 'جاري' },
                { id: 74, project_name: 'الإدارة العامة لمكافحة المخذارت', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'انشاء', notes: 'جاري' },
                { id: 75, project_name: 'السجل المدني دريانة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'انشاء', notes: 'جاري' },
            ],
            '4': [ // Al-Quba
                { id: 1, project_name: 'مركز شرطة لالي', contractor: 'غير محدد', completion_percentage: '43%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 2, project_name: 'مركز شرطة القيقب', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 3, project_name: 'مركز شرطة ثرت', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 4, project_name: 'مركز شرطة لملودة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'إنشاء', notes: 'منتهى' },
                { id: 5, project_name: 'مركز شرطة عين مارة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 6, project_name: 'مركز شرطة الخولان', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 7, project_name: 'مركز شرطة القبة الجنوبي', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 8, project_name: 'مركز شرطة المخيلي', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 9, project_name: 'مركز شرطة الابرق', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 10, project_name: 'مركز شرطة الدبوسية', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 11, project_name: 'مركز شرطة راس الهلال', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 12, project_name: 'مبنى السجل المدني المخيلي', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 13, project_name: 'مبنى السجل المدني القبة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 14, project_name: 'مبنى السجل المدني القيقب', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 15, project_name: 'مبنى الحرس البلدي القيقب', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 16, project_name: 'مبنى الدعم المركزي لملودة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 17, project_name: 'مقر النجدة لملودة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
            ],
            '5': [ // The South
                { id: 1, project_name: 'مبنى قسم شرطة النجدة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 2, project_name: 'مبنى مركز شرطة المدينة', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 3, project_name: 'مبنى مركز شرطة المنشية', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 4, project_name: 'مبنى مركز شرطة تمنهنت', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 5, project_name: 'مبنى مركز شرطة سمنو', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 6, project_name: 'مبني مركز شرطة الزيغن', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 7, project_name: 'مركز شرطة القرضة', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 8, project_name: 'مركز شرطة المهدية', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 9, project_name: 'مركز شرطة التحرير', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 10, project_name: 'مركز شرطة غدوة', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 11, project_name: 'مبنى للإدارة العامة للعمليات الأمنية نفاذ القانون بالمنطقة الجنوبية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'إنشاء', notes: 'مستلم' },
                { id: 12, project_name: 'مركز شرطة الجديد', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 13, project_name: 'مركز شرطة حي طيبة', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 14, project_name: 'مركز شرطة القاهرة', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 15, project_name: 'مبنى جهاز الحرس البلدي سبها', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 16, project_name: 'مقر إدارة جهاز البحث الجنائي بالاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 17, project_name: 'مبنى جهاز مكافحة المخدارت والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 18, project_name: 'مركز شرطة اشكدة', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 19, project_name: 'مركز شرطة قبرة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 20, project_name: 'مركز شرطة براك', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 21, project_name: 'مركز شرطة تامزاوة', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 22, project_name: 'مركز شرطة اقار', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 23, project_name: 'مركز شرطة محروقة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 24, project_name: 'مركز شرطة القرضة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 25, project_name: 'مركز شرطة قطة', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 26, project_name: 'مركز شرطة برقن', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 27, project_name: 'مركز شرطة ونزريك', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 28, project_name: 'مركز شرطة تمسان', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 29, project_name: 'مركز شرطة ادري', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري' },
            ],
            '6': [ // Al-Jabal Al-Akhdar
                { id: 1, project_name: 'مركز شرطة اسلنطة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 2, project_name: 'مركز شرطة المدينة (البيضاء )', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 3, project_name: 'مركزشرطة شحات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 4, project_name: 'مركز شرطة قرنادة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 5, project_name: 'بوابة الشرطة العسكرية قصر المقدم', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 6, project_name: 'مبنى بوابة المرورقصر المقدم', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 7, project_name: 'مبنى الحرس البلدي اسلنطة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 8, project_name: 'مبنى الحرس البلدي البيضاء المدينة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 9, project_name: 'مبنى الحرس البلدي الحنية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 10, project_name: 'مبنى الحرس البلدي الفايدية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 11, project_name: 'مبنى الحرس البلدي شحات المدينة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 12, project_name: 'مبنى الحرس البلدي عمر المختار', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 13, project_name: 'مبنى الحرس البلدي قرنادة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 14, project_name: 'مبنى الحرس البلدي قصر ليبيا', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 15, project_name: 'مبنى الحرس البلدي قندولة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 16, project_name: 'مبنى الحرس البلدي مسة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 17, project_name: 'مبنى الحرس البلدي شحات الشرقية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة +إضافة', notes: 'مستلم' },
                { id: 18, project_name: 'مبنى السجل المدني البيضاء ( المواليد والوفيات )', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 19, project_name: 'مبنى السجل المدني الحنية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 20, project_name: 'مبنى السجل المدني اصدار البيضاء', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 21, project_name: 'صيانة مبنى السجل المدني قصر ليبيا', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 22, project_name: 'مبنى السجل المدني مراوة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 23, project_name: 'مبنى السجل المدني وردامة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 24, project_name: 'مبنى البحث الجنائي شحات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 25, project_name: 'مبنى الشؤون الفنية والخدمات بمديرية امن الجبل الأخضر', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 26, project_name: 'مبنى النجدة البيضاء', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 27, project_name: 'مبنى النجدة شحات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 28, project_name: 'مبنى حرسات الشرطة الكهربائية قرنادة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 29, project_name: 'مبنى نقطة حرسات الشرطة الكهربائية شحات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 30, project_name: 'مبنى المخابرات العامة البيضاء واستكمال مبنى إداري', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'صيانة+ تحوير', notes: 'جاري' },
                { id: 31, project_name: 'مبنى بوابة الشرطة العسكرية الغريقة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'صيانة+ تحوير', notes: 'جاري' },
                { id: 32, project_name: 'مبنى بوابة الشرطة العسكرية شحات', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'صيانة+ تحوير', notes: 'جاري' },
                { id: 33, project_name: 'مبنى مركز شرطة مراوة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة+ تحوير', notes: 'مستلم' },
                { id: 34, project_name: 'مبنى مكافحة المخدرات البيضاء', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة+ تحوير', notes: 'مستلم' },
            ],
            '7': [ // Ajdabiya
                { id: 1, project_name: 'مبنى مركز شرطة سلطان', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 2, project_name: 'مقر الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 3, project_name: 'مبنى مديرية أمن أجدابيا', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 4, project_name: 'مقر إدارة الحرس البلدي اجدابيا', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي' },
                { id: 5, project_name: 'مقر فرع الحرس البلدي سلطان', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 6, project_name: 'مقر فرع الحرس البلدي زويتينة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 7, project_name: 'قسم المرور والتراخيص اجدابيا', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم التسليم' },
                { id: 8, project_name: 'مركز شرطة اجدابيا الشمالي', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 9, project_name: 'مبنى مكافحة المخدرات', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 10, project_name: 'مبنى الحرس البلدي اجدابيا الشمالي', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 11, project_name: 'مبنى المخابرات العامة', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'صيانة', notes: 'جاري' },
                { id: 12, project_name: 'مبنى البحث الجنائى اجدابيا', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 13, project_name: 'مبنى بيت الطلبة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 14, project_name: 'مقر إدارة الدعم المركزي اجدابيا', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
            ],
            '8': [ // Derna
                { id: 1, project_name: 'مبنى مباحث الجوازات درنة', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 2, project_name: 'مقرا الشرطة الكهربائية درنة والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 3, project_name: 'مركز شرطة درنة والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 4, project_name: 'مقر الشرطة الزراعية درنة', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 5, project_name: 'مبنى وسجن مكافحة المخدرات والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 6, project_name: 'مبنى الحرس البلدي والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 7, project_name: 'مركز شرطة ام الرزم', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم' },
                { id: 8, project_name: 'مبنى السجل المدني درنة', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 9, project_name: 'مبنى العمليات الأمنية درنة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 10, project_name: 'مقر القضائية درنة سجن +الاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 11, project_name: 'مقر النجدة درنة', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 12, project_name: 'مقرالدعم المركزي الإدارة-المبيت-الاعمال الخارجية والسور', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 13, project_name: 'مقر الحركة ومحطة الوقود والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 14, project_name: 'مبنى البحث الجنائي درنة', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري' },
            ],
            '9': [ // Marj
                { id: 1, project_name: 'مركز شرطة طلميثة', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 2, project_name: 'قسم الجوازات طلميثة', contractor: 'غير محدد', completion_percentage: '61%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 3, project_name: 'مركز شرطة المرج الشمالي', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'استكمال', notes: 'مستلم' },
                { id: 4, project_name: 'مركز شرطة المرج الجنوبي', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'استكمال', notes: 'مستلم' },
                { id: 5, project_name: 'السجل المدني بوترابة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 6, project_name: 'السجل المدني الخدمي اسدوس', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 7, project_name: 'الحرس البلدي طلميثة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 8, project_name: 'مركز شرطة البياضة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة+استكمال', notes: 'مستلم' },
                { id: 9, project_name: 'السجل المدني طلميثة', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 10, project_name: 'مقر الجوازات الرئيسي', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 11, project_name: 'مقر الجوازات المدينة', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 12, project_name: 'مقر السجل المدني الغربي', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 13, project_name: 'مقر السجل المدني الشرقي', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 14, project_name: 'مقر السجل المدني الشمالي', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 15, project_name: 'مقر السجل المدني الجنوبي', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 16, project_name: 'مقر مكافحة المخدرات', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 17, project_name: 'مقر الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 18, project_name: 'مقر الشرطة الزراعية', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 19, project_name: 'مقر الشرطة الزراعية جنوب المرج', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 20, project_name: 'مديرية الامن', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 21, project_name: 'مقر المرور', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 22, project_name: 'مقر النجدة', contractor: 'غير محدد', completion_percentage: '30%', project_type: 'إنشاء', notes: 'جاري' },
            ],
            '10': [ // Kufra
                { id: 1, project_name: 'سور و مبنى شرطة المرور التراخيص', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 2, project_name: 'مبنى النجدة', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 3, project_name: 'مركز شرطة تازربو', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 4, project_name: 'مركز شرطة ربيانة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 5, project_name: 'مركز شرطة المدينة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي' },
                { id: 6, project_name: 'مركز شرطة الطلاب', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي' },
                { id: 7, project_name: 'مركز شرطة الهواري', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 8, project_name: 'مبنى البحث الجنائي', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 9, project_name: 'مبنى إدارة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 10, project_name: 'مبنى مبيت طلبة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 11, project_name: 'مبنى الحرس البلدي', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 12, project_name: 'مبنى الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 13, project_name: 'مبنى جهاز البحث الجنائي', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 14, project_name: 'مبنى السجل المدني', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 15, project_name: 'مبني الجوازات', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 16, project_name: 'مكافحة المخذرات', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 17, project_name: 'الشرطة الزراعية', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري' },
            ],
            '11': [ // الواحات
                { id: 1, project_name: 'قسم البحث الجنائي اوجلة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 2, project_name: 'مركز شرطة مدينة اوجلة', contractor: 'غير محدد', completion_percentage: '89%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 3, project_name: 'مقر فرع الحرس البلدي اوجلة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'انشاء', notes: 'جاري' },
                { id: 4, project_name: 'قسم السجل المدني اوجلة', contractor: 'غير محدد', completion_percentage: '42%', project_type: 'إنشاء', notes: 'جاري' },
                { id: 5, project_name: 'مقر الجوازات أوجلة', contractor: 'غير محدد', completion_percentage: '52%', project_type: 'انشاء', notes: 'جاري' },
                { id: 6, project_name: 'مقرإدارة البحث الجنائي جالو', contractor: 'غير محدد', completion_percentage: '51%', project_type: 'انشاء', notes: 'جاري' },
                { id: 7, project_name: 'مقر الشرطة الكهربائية جالو', contractor: 'غير محدد', completion_percentage: '48%', project_type: 'انشاء', notes: 'جاري' },
                { id: 8, project_name: 'مقر الشرطة الزراعية جالو', contractor: 'غير محدد', completion_percentage: '52%', project_type: 'انشاء', notes: 'جاري' },
                { id: 9, project_name: 'مقر إدارة الحرس البلدي جالو', contractor: 'غير محدد', completion_percentage: '53%', project_type: 'انشاء', notes: 'جاري' },
                { id: 10, project_name: 'مقر الشرطة القضائية والسجن جالو', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'انشاء', notes: 'جاري' },
                { id: 11, project_name: 'مقر مديرية أمن الواحات جالو', contractor: 'غير محدد', completion_percentage: '54%', project_type: 'انشاء', notes: 'جاري' },
                { id: 12, project_name: 'مقر قسم مرور الواحات', contractor: 'غير محدد', completion_percentage: '51%', project_type: 'انشاء', notes: 'جاري' },
                { id: 13, project_name: 'مقر قسم النجدة جالو', contractor: 'غير محدد', completion_percentage: '81%', project_type: 'انشاء', notes: 'جاري' },
                { id: 14, project_name: 'مقر فرع الحرس البلدي جالو', contractor: 'غير محدد', completion_percentage: '54%', project_type: 'انشاء', notes: 'جاري' },
                { id: 15, project_name: 'مقر الجوازات جالو', contractor: 'غير محدد', completion_percentage: '53%', project_type: 'انشاء', notes: 'جاري' },
                { id: 16, project_name: 'مقر السجل المدني جالو', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'انشاء', notes: 'جاري' },
                { id: 17, project_name: 'مبنى إدارة مكافحة المخدرات أوجلة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'انشاء', notes: 'جاري' },
            ],
        };

        citySelect.addEventListener('change', function() {
            const cityId = this.value;
            const projects = allProjectsByCity[cityId] || [];

            // Clear previous options
            projectSelect.innerHTML = '<option selected disabled value="">اختر المشروع...</option>';

            // Populate projects for the selected city
            projects.forEach(project => {
                const option = document.createElement('option');
                option.value = project.id;
                option.textContent = project.project_name;
                projectSelect.appendChild(option);
            });

            // Hide details section
            projectDetailsDiv.style.display = 'none';
        });

        projectForm.addEventListener('submit', function(event) {
            event.preventDefault();
            const cityId = citySelect.value;
            const projectId = projectSelect.value;

            if (cityId && projectId) {
                const selectedProject = allProjectsByCity[cityId].find(p => p.id == projectId);
                if (selectedProject) {
                    // Update details section with project info
                    document.getElementById('selectedProjectName').textContent = selectedProject.project_name;
                    document.getElementById('totalContractDetail').textContent = 'غير متوفر'; // This was removed in the request, but a placeholder is needed
                    document.getElementById('completionDetail').textContent = selectedProject.completion_percentage;
                    document.getElementById('projectStatusDetail').textContent = selectedProject.notes;
                    document.getElementById('projectTypeDetail').textContent = selectedProject.project_type;

                    // Show the details section
                    projectDetailsDiv.style.display = 'block';
                }
            }
        });
    });
</script>
@endsection
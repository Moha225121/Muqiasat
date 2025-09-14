@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-primary fw-bold">مقارنة المشاريع</h2>
<p class="mb-4 text-secondary">اختر مشروعين للمقارنة بينهما.</p>

<div class="card shadow-sm p-4 animate__animated animate__fadeIn">
    <form id="comparisonForm">
        <div class="row g-3 mb-4">
            {{-- Right Project Selection --}}
            <div class="col-md-6 border-end pb-3">
                <h5 class="mb-3 text-info">المشروع الأيمن</h5>
                <div class="mb-3">
                    <label for="rightCitySelect" class="form-label">المدينة اليمنى</label>
                    <select class="form-select" id="rightCitySelect" required>
                        <option selected disabled>اختر المدينة...</option>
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
                <div>
                    <label for="rightProjectSelect" class="form-label">المشروع الأيمن</label>
                    <select class="form-select" id="rightProjectSelect" required>
                        <option selected disabled>اختر المشروع...</option>
                    </select>
                </div>
            </div>

            {{-- Left Project Selection --}}
            <div class="col-md-6 pb-3">
                <h5 class="mb-3 text-info">المشروع الأيسر</h5>
                <div class="mb-3">
                    <label for="leftCitySelect" class="form-label">المدينة اليسرى</label>
                    <select class="form-select" id="leftCitySelect" required>
                        <option selected disabled>اختر المدينة...</option>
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
                <div>
                    <label for="leftProjectSelect" class="form-label">المشروع الأيسر</label>
                    <select class="form-select" id="leftProjectSelect" required>
                        <option selected disabled>اختر المشروع...</option>
                    </select>
                </div>
            </div>
        </div>
        <button type="submit" class="btn bg-custom-blue text-white w-100">
            <i class="bi bi-bar-chart-fill me-2"></i> مقارنة
        </button>
    </form>
</div>

{{-- Placeholder for comparison results --}}
<div id="comparisonResults" class="mt-5" style="display:none;">
    <h3 class="text-primary mb-4">نتائج المقارنة</h3>
    <div class="row g-4">
        {{-- Right Project Results --}}
        <div class="col-md-6">
            <div class="card shadow-sm p-4 h-100 animate__animated animate__fadeInLeft">
                <h4 class="text-info" id="compareRightProjectName">المشروع الأيمن</h4>
                <ul class="list-group list-group-flush mt-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        المقاول: <span id="compareRightContractor" class="fw-bold"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        نسبة الإنجاز: <span id="compareRightCompletion" class="badge bg-info rounded-pill"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        قيمة العقد: <span id="compareRightTotalContract" class="badge bg-success rounded-pill"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        المسدد: <span id="compareRightPaidAmount" class="badge bg-warning text-dark rounded-pill"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        الحالة: <span id="compareRightStatus" class="badge bg-primary rounded-pill"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        النوع: <span id="compareRightType" class="badge bg-primary rounded-pill"></span>
                    </li>
                    {{-- New List Item for "علاوة المنطقه" --}}
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        علاوة المنطقه: <span id="compareRightAreaAllowance" class="badge bg-secondary rounded-pill"></span>
                    </li>
                    {{-- New List Item for "علاوات اخرى" --}}
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        علاوات اخرى: <span id="compareRightOtherAllowances" class="badge bg-secondary rounded-pill"></span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Left Project Results --}}
        <div class="col-md-6">
            <div class="card shadow-sm p-4 h-100 animate__animated animate__fadeInRight">
                <h4 class="text-info" id="compareLeftProjectName">المشروع الأيسر</h4>
                <ul class="list-group list-group-flush mt-3">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        المقاول: <span id="compareLeftContractor" class="fw-bold"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        نسبة الإنجاز: <span id="compareLeftCompletion" class="badge bg-info rounded-pill"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        قيمة العقد: <span id="compareLeftTotalContract" class="badge bg-success rounded-pill"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        المسدد: <span id="compareLeftPaidAmount" class="badge bg-warning text-dark rounded-pill"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        الحالة: <span id="compareLeftStatus" class="badge bg-primary rounded-pill"></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        النوع: <span id="compareLeftType" class="badge bg-primary rounded-pill"></span>
                    </li>
                    {{-- New List Item for "علاوة المنطقه" --}}
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        علاوة المنطقه: <span id="compareLeftAreaAllowance" class="badge bg-secondary rounded-pill"></span>
                    </li>
                    {{-- New List Item for "علاوات اخرى" --}}
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        علاوات اخرى: <span id="compareLeftOtherAllowances" class="badge bg-secondary rounded-pill"></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rightCitySelect = document.getElementById('rightCitySelect');
        const rightProjectSelect = document.getElementById('rightProjectSelect');
        const leftCitySelect = document.getElementById('leftCitySelect');
        const leftProjectSelect = document.getElementById('leftProjectSelect');
        const comparisonForm = document.getElementById('comparisonForm');
        const comparisonResultsDiv = document.getElementById('comparisonResults');

        // Hardcoded projects data for each city
        const cityProjects = {
            '2': [ // Benghazi
                { id: 1, project_name: 'مبنى مديرية الامن بنغازي', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 2, project_name: 'الحرس البلدي الإدارة الرئيسية وملحقاتها', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 3, project_name: 'السجل المدني بنغازي الجديدة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 4, project_name: 'جهاز البحث الجنائي', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 5, project_name: 'شرطة الاداب وملحقاتة', contractor: 'غير محدد', completion_percentage: '19%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 6, project_name: 'قسم النجدة بنغازي', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 7, project_name: 'السجل المدني السلماني 602', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 8, project_name: 'السجل المدني السلماني الغربي', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 9, project_name: 'الإدارة العامة لقسم المرور والتراخيص', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 10, project_name: 'بدل مبيت إدارة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 11, project_name: 'فرع إدارة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 12, project_name: 'مشروع صيانة غرفة العمليات والمبيت', contractor: 'غير محدد', completion_percentage: '92%', project_type: 'صيانة', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 13, project_name: 'نقلية وغسيل لفرع الدعم المركزي', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 14, project_name: 'موقف سيارات بدل مبيت إدارةالدعم المركزي', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 15, project_name: 'السور بالكامل إدارةالدعم المركزي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 16, project_name: 'مخزن تموين لفرع الدعم المركزي', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 17, project_name: 'مبنى إدارة مباحث الجوازات / الرحبة', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 18, project_name: 'الإدارة العامة للتفتيش', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 19, project_name: 'مركز شرطة الفعكات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'إنشاء', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 20, project_name: 'مركز شرطة دريانة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'إنشاء', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 21, project_name: 'مركز شرطة برسس', contractor: 'غير محدد', completion_percentage: '91%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 22, project_name: 'مركز شرطة المبني', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 23, project_name: 'مقر ادارة الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 24, project_name: 'مقر فرع الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 25, project_name: 'مقر الحرس البلدي بنغازي الجديد', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 26, project_name: 'مقر الحرس البلدي الليثي القديم', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 27, project_name: 'مركز شرطة راس عبيدة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 28, project_name: 'التفتيش والمتابعة التابع لمديرية امن بنغازي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 29, project_name: 'التمويل والامداد التابع لمديرية امن بنغازي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 30, project_name: 'مركز شرطة الحدائق', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 31, project_name: 'مركز شرطة البركة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 32, project_name: 'مركز شرطة القوارشة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 33, project_name: 'مركز شرطة بنينة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 34, project_name: 'مركز شرطة العروبة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 35, project_name: 'مركز شرطة الكويفية', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 36, project_name: 'مركز شرطة سيدي خليفة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 37, project_name: 'مركز شرطة الصابري', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 38, project_name: 'مركز شرطة بوعطني', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 39, project_name: 'مركز شرطة النواقية', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 40, project_name: 'مركز شرطة قمينس', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 41, project_name: 'مركز شرطة المقرون', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 42, project_name: 'مركز شرطة سلوق', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 43, project_name: 'مركز شرطة الحدائق الابيار', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 44, project_name: 'مركز شرطة مسوس', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 45, project_name: 'مركز شرطة المليطانية', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 46, project_name: 'مركز شرطة السلك', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 47, project_name: 'مركز شرطة اجحيشية', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 48, project_name: 'مركز شرطة السرايا الحمرا', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 49, project_name: 'جهاز مكافحة المخدرات', contractor: 'غير محدد', completion_percentage: '30%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 50, project_name: 'السجل المدني شارع الخليج', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 51, project_name: 'السجل المدني سلوق', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 52, project_name: 'السجل المدني بوعطني', contractor: 'غير محدد', completion_percentage: '33%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 53, project_name: 'السجل المدني المقزحة', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 54, project_name: 'السجل المدني الساحل الحمدة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 55, project_name: 'جهاز الحرس البلدي القوارشة', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 56, project_name: 'جهاز الحرس البلدي بنينا', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 57, project_name: 'جهاز الحرس البلدي السلاوي', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 58, project_name: 'مقر السجل المدني سيدي خليفة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 59, project_name: 'مقر الجوازات سيدي خليفة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 60, project_name: 'السجل المدني المقرون', contractor: 'غير محدد', completion_percentage: '30%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 61, project_name: 'السجل المدني قمينس', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 62, project_name: 'مقر الجوازات جيرة', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 63, project_name: 'مقر الجوازات بنينا', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 64, project_name: 'الإدارة العامة للمرور والتراخيص', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 65, project_name: 'مقر الشرطة الزراعية تيكا', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 66, project_name: 'مقر الشرطة الزراعية بوعطني', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 67, project_name: 'مركز شرطة الفويهات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم الاستلام' },
                { id: 68, project_name: 'مركز شرطة بومريم', contractor: 'غير محدد', completion_percentage: '30%', project_type: 'أنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 69, project_name: 'مركز شرطة الابيار صيانة', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 70, project_name: 'مركز شرطة المقزحة', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 71, project_name: 'الدفاع المدني المليطانية', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 72, project_name: 'السجل المدني المليطانية', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 73, project_name: 'مركز شرطة الحمدة', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 74, project_name: 'الإدارة العامة لمكافحة المخذارت', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 75, project_name: 'السجل المدني دريانة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
            ],
            '4': [ // Al-Quba
                { id: 1, project_name: 'مركز شرطة لالي', contractor: 'غير محدد', completion_percentage: '43%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 2, project_name: 'مركز شرطة القيقب', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 3, project_name: 'مركز شرطة ثرت', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 4, project_name: 'مركز شرطة لملودة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'إنشاء', notes: 'منتهى', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'منتهى' },
                { id: 5, project_name: 'مركز شرطة عين مارة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 6, project_name: 'مركز شرطة الخولان', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 7, project_name: 'مركز شرطة القبة الجنوبي', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 8, project_name: 'مركز شرطة المخيلي', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 9, project_name: 'مركز شرطة الابرق', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 10, project_name: 'مركز شرطة الدبوسية', contractor: 'غير محدد', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 11, project_name: 'مركز شرطة راس الهلال', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 12, project_name: 'مبنى السجل المدني المخيلي', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 13, project_name: 'مبنى السجل المدني القبة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 14, project_name: 'مبنى السجل المدني القيقب', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 15, project_name: 'مبنى الحرس البلدي القيقب', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 16, project_name: 'مبنى الدعم المركزي لملودة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 17, project_name: 'مقر النجدة لملودة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
            ],
            '5': [ // The South
                { id: 1, project_name: 'مبنى قسم شرطة النجدة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 2, project_name: 'مبنى مركز شرطة المدينة', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 3, project_name: 'مبنى مركز شرطة المنشية', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 4, project_name: 'مبنى مركز شرطة تمنهنت', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 5, project_name: 'مبنى مركز شرطة سمنو', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 6, project_name: 'مبني مركز شرطة الزيغن', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 7, project_name: 'مركز شرطة القرضة', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 8, project_name: 'مركز شرطة المهدية', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 9, project_name: 'مركز شرطة التحرير', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 10, project_name: 'مركز شرطة غدوة', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 11, project_name: 'مبنى للإدارة العامة للعمليات الأمنية نفاذ القانون بالمنطقة الجنوبية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'إنشاء', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 12, project_name: 'مركز شرطة الجديد', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 13, project_name: 'مركز شرطة حي طيبة', contractor: 'غير محدد', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 14, project_name: 'مركز شرطة القاهرة', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 15, project_name: 'مبنى جهاز الحرس البلدي سبها', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 16, project_name: 'مقر إدارة جهاز البحث الجنائي بالاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 17, project_name: 'مبنى جهاز مكافحة المخدارت والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 18, project_name: 'مركز شرطة اشكدة', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 19, project_name: 'مركز شرطة قبرة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 20, project_name: 'مركز شرطة براك', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 21, project_name: 'مركز شرطة تامزاوة', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 22, project_name: 'مركز شرطة اقار', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 23, project_name: 'مركز شرطة محروقة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 24, project_name: 'مركز شرطة القرضة', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 25, project_name: 'مركز شرطة قطة', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 26, project_name: 'مركز شرطة برقن', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 27, project_name: 'مركز شرطة ونزريك', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 28, project_name: 'مركز شرطة تمسان', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 29, project_name: 'مركز شرطة ادري', contractor: 'غير محدد', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
            ],
            '6': [ // Al-Jabal Al-Akhdar
                { id: 1, project_name: 'مركز شرطة اسلنطة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 2, project_name: 'مركز شرطة المدينة (البيضاء )', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 3, project_name: 'مركزشرطة شحات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 4, project_name: 'مركز شرطة قرنادة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 5, project_name: 'بوابة الشرطة العسكرية قصر المقدم', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 6, project_name: 'مبنى بوابة المرورقصر المقدم', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 7, project_name: 'مبنى الحرس البلدي اسلنطة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 8, project_name: 'مبنى الحرس البلدي البيضاء المدينة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 9, project_name: 'مبنى الحرس البلدي الحنية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 10, project_name: 'مبنى الحرس البلدي الفايدية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 11, project_name: 'مبنى الحرس البلدي شحات المدينة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 12, project_name: 'مبنى الحرس البلدي عمر المختار', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 13, project_name: 'مبنى الحرس البلدي قرنادة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 14, project_name: 'مبنى الحرس البلدي قصر ليبيا', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 15, project_name: 'مبنى الحرس البلدي قندولة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 16, project_name: 'مبنى الحرس البلدي مسة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 17, project_name: 'مبنى الحرس البلدي شحات الشرقية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة +إضافة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 18, project_name: 'مبنى السجل المدني البيضاء ( المواليد والوفيات )', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 19, project_name: 'مبنى السجل المدني الحنية', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 20, project_name: 'مبنى السجل المدني اصدار البيضاء', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 21, project_name: 'صيانة مبنى السجل المدني قصر ليبيا', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 22, project_name: 'مبنى السجل المدني مراوة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 23, project_name: 'مبنى السجل المدني وردامة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 24, project_name: 'مبنى البحث الجنائي شحات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 25, project_name: 'مبنى الشؤون الفنية والخدمات بمديرية امن الجبل الأخضر', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 26, project_name: 'مبنى النجدة البيضاء', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 27, project_name: 'مبنى النجدة شحات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 28, project_name: 'مبنى حرسات الشرطة الكهربائية قرنادة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 29, project_name: 'مبنى نقطة حرسات الشرطة الكهربائية شحات', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 30, project_name: 'مبنى المخابرات العامة البيضاء واستكمال مبنى إداري', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'صيانة+ تحوير', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 31, project_name: 'مبنى بوابة الشرطة العسكرية الغريقة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'صيانة+ تحوير', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 32, project_name: 'مبنى بوابة الشرطة العسكرية شحات', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'صيانة+ تحوير', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 33, project_name: 'مبنى مركز شرطة مراوة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة+ تحوير', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 34, project_name: 'مبنى مكافحة المخدرات البيضاء', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة+ تحوير', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
            ],
            '7': [ // Ajdabiya
                { id: 1, project_name: 'مبنى مركز شرطة سلطان', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 2, project_name: 'مقر الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 3, project_name: 'مبنى مديرية أمن أجدابيا', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 4, project_name: 'مقر إدارة الحرس البلدي اجدابيا', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'منتهي' },
                { id: 5, project_name: 'مقر فرع الحرس البلدي سلطان', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 6, project_name: 'مقر فرع الحرس البلدي زويتينة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 7, project_name: 'قسم المرور والتراخيص اجدابيا', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم التسليم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'تم التسليم' },
                { id: 8, project_name: 'مركز شرطة اجدابيا الشمالي', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 9, project_name: 'مبنى مكافحة المخدرات', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 10, project_name: 'مبنى الحرس البلدي اجدابيا الشمالي', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 11, project_name: 'مبنى المخابرات العامة', contractor: 'غير محدد', completion_percentage: '25%', project_type: 'صيانة', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 12, project_name: 'مبنى البحث الجنائى اجدابيا', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 13, project_name: 'مبنى بيت الطلبة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 14, project_name: 'مقر إدارة الدعم المركزي اجدابيا', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
            ],
            '8': [ // Derna
                { id: 1, project_name: 'مبنى مباحث الجوازات درنة', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 2, project_name: 'مقرا الشرطة الكهربائية درنة والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 3, project_name: 'مركز شرطة درنة والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 4, project_name: 'مقر الشرطة الزراعية درنة', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 5, project_name: 'مبنى وسجن مكافحة المخدرات والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 6, project_name: 'مبنى الحرس البلدي والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 7, project_name: 'مركز شرطة ام الرزم', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 8, project_name: 'مبنى السجل المدني درنة', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 9, project_name: 'مبنى العمليات الأمنية درنة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 10, project_name: 'مقر القضائية درنة سجن +الاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 11, project_name: 'مقر النجدة درنة', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 12, project_name: 'مقرالدعم المركزي الإدارة-المبيت-الاعمال الخارجية والسور', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 13, project_name: 'مقر الحركة ومحطة الوقود والاعمال الخارجية', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 14, project_name: 'مبنى البحث الجنائي درنة', contractor: 'غير محدد', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
            ],
            '9': [ // Marj
                { id: 1, project_name: 'مركز شرطة طلميثة', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 2, project_name: 'قسم الجوازات طلميثة', contractor: 'غير محدد', completion_percentage: '61%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 3, project_name: 'مركز شرطة المرج الشمالي', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'استكمال', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 4, project_name: 'مركز شرطة المرج الجنوبي', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'استكمال', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 5, project_name: 'السجل المدني بوترابة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 6, project_name: 'السجل المدني الخدمي اسدوس', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 7, project_name: 'الحرس البلدي طلميثة', contractor: 'غير محدد', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 8, project_name: 'مركز شرطة البياضة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة+استكمال', notes: 'مستلم', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'مستلم' },
                { id: 9, project_name: 'السجل المدني طلميثة', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 10, project_name: 'مقر الجوازات الرئيسي', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 11, project_name: 'مقر الجوازات المدينة', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 12, project_name: 'مقر السجل المدني الغربي', contractor: 'غير محدد', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 13, project_name: 'مقر السجل المدني الشرقي', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 14, project_name: 'مقر السجل المدني الشمالي', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 15, project_name: 'مقر السجل المدني الجنوبي', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 16, project_name: 'مقر مكافحة المخدرات', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 17, project_name: 'مقر الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 18, project_name: 'مقر الشرطة الزراعية', contractor: 'غير محدد', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 19, project_name: 'مقر الشرطة الزراعية جنوب المرج', contractor: 'غير محدد', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 20, project_name: 'مديرية الامن', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 21, project_name: 'مقر المرور', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 22, project_name: 'مقر النجدة', contractor: 'غير محدد', completion_percentage: '30%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
            ],
            '10': [ // Kufra
                { id: 1, project_name: 'سور و مبنى شرطة المرور التراخيص', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 2, project_name: 'مبنى النجدة', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 3, project_name: 'مركز شرطة تازربو', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 4, project_name: 'مركز شرطة ربيانة', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 5, project_name: 'مركز شرطة المدينة', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'منتهي' },
                { id: 6, project_name: 'مركز شرطة الطلاب', contractor: 'غير محدد', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'منتهي' },
                { id: 7, project_name: 'مركز شرطة الهواري', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 8, project_name: 'مبنى البحث الجنائي', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 9, project_name: 'مبنى إدارة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 10, project_name: 'مبنى مبيت طلبة الدعم المركزي', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 11, project_name: 'مبنى الحرس البلدي', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 12, project_name: 'مبنى الشرطة الكهربائية', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 13, project_name: 'مبنى جهاز البحث الجنائي', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 14, project_name: 'مبنى السجل المدني', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 15, project_name: 'مبني الجوازات', contractor: 'غير محدد', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 16, project_name: 'مكافحة المخذرات', contractor: 'غير محدد', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 17, project_name: 'الشرطة الزراعية', contractor: 'غير محدد', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
            ],
            '11': [ // Al-Wahat
                { id: 1, project_name: 'قسم البحث الجنائي اوجلة', contractor: 'غير محدد', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 2, project_name: 'مركز شرطة مدينة اوجلة', contractor: 'غير محدد', completion_percentage: '89%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 3, project_name: 'مقر فرع الحرس البلدي اوجلة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 4, project_name: 'قسم السجل المدني اوجلة', contractor: 'غير محدد', completion_percentage: '42%', project_type: 'إنشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 5, project_name: 'مقر الجوازات أوجلة', contractor: 'غير محدد', completion_percentage: '52%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 6, project_name: 'مقرإدارة البحث الجنائي جالو', contractor: 'غير محدد', completion_percentage: '51%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 7, project_name: 'مقر الشرطة الكهربائية جالو', contractor: 'غير محدد', completion_percentage: '48%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 8, project_name: 'مقر الشرطة الزراعية جالو', contractor: 'غير محدد', completion_percentage: '52%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 9, project_name: 'مقر إدارة الحرس البلدي جالو', contractor: 'غير محدد', completion_percentage: '53%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 10, project_name: 'مقر الشرطة القضائية والسجن جالو', contractor: 'غير محدد', completion_percentage: '35%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 11, project_name: 'مقر مديرية أمن الواحات جالو', contractor: 'غير محدد', completion_percentage: '54%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 12, project_name: 'مقر قسم مرور الواحات', contractor: 'غير محدد', completion_percentage: '51%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 13, project_name: 'مقر قسم النجدة جالو', contractor: 'غير محدد', completion_percentage: '81%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 14, project_name: 'مقر فرع الحرس البلدي جالو', contractor: 'غير محدد', completion_percentage: '54%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 15, project_name: 'مقر الجوازات جالو', contractor: 'غير محدد', completion_percentage: '53%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 16, project_name: 'مقر السجل المدني جالو', contractor: 'غير محدد', completion_percentage: '55%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
                { id: 17, project_name: 'مبنى إدارة مكافحة المخدرات أوجلة', contractor: 'غير محدد', completion_percentage: '50%', project_type: 'انشاء', notes: 'جاري', total_contract_value: 'غير محدد', paid_amount: 'غير محدد', project_status: 'جاري' },
            ],
        };

        // Function to populate project dropdown
        function populateProjects(citySelectElement, projectSelectElement) {
            const cityId = citySelectElement.value;
            const projects = cityProjects[cityId] || [];

            projectSelectElement.innerHTML = '<option selected disabled>اختر المشروع...</option>';
            projects.forEach(project => {
                const option = document.createElement('option');
                option.value = project.id;
                option.textContent = project.project_name;
                option.dataset.contractor = project.contractor;
                option.dataset.completion = project.completion_percentage;
                option.dataset.totalContract = project.total_contract_value;
                option.dataset.paidAmount = project.paid_amount;
                option.dataset.status = project.project_status;
                option.dataset.type = project.project_type;
                projectSelectElement.appendChild(option);
            });
        }

        // Event listeners for city selection
        rightCitySelect.addEventListener('change', () => {
            populateProjects(rightCitySelect, rightProjectSelect);
        });

        leftCitySelect.addEventListener('change', () => {
            populateProjects(leftCitySelect, leftProjectSelect);
        });

        // Handle form submission for comparison
        comparisonForm.addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            const rightProjectOption = rightProjectSelect.options[rightProjectSelect.selectedIndex];
            const leftProjectOption = leftProjectSelect.options[leftProjectSelect.selectedIndex];

            if (!rightProjectOption.value || !leftProjectOption.value) {
                alert('الرجاء اختيار مشروعين للمقارنة.');
                return;
            }

            // Get project data from selected options' data attributes
            const rightProject = {
                name: rightProjectOption.textContent,
                contractor: rightProjectOption.dataset.contractor,
                completion: rightProjectOption.dataset.completion,
                totalContract: rightProjectOption.dataset.totalContract,
                paidAmount: rightProjectOption.dataset.paidAmount,
                status: rightProjectOption.dataset.status,
                type: rightProjectOption.dataset.type,
            };

            const leftProject = {
                name: leftProjectOption.textContent,
                contractor: leftProjectOption.dataset.contractor,
                completion: leftProjectOption.dataset.completion,
                totalContract: leftProjectOption.dataset.totalContract,
                paidAmount: leftProjectOption.dataset.paidAmount,
                status: leftProjectOption.dataset.status,
                type: leftProjectOption.dataset.type,
            };

            // Populate the comparison results section
            document.getElementById('compareRightProjectName').textContent = rightProject.name;
            document.getElementById('compareRightContractor').textContent = rightProject.contractor;
            document.getElementById('compareRightCompletion').textContent = rightProject.completion;
            document.getElementById('compareRightTotalContract').textContent = rightProject.totalContract;
            document.getElementById('compareRightPaidAmount').textContent = rightProject.paidAmount;
            document.getElementById('compareRightStatus').textContent = rightProject.status;
            document.getElementById('compareRightType').textContent = rightProject.type;

            document.getElementById('compareLeftProjectName').textContent = leftProject.name;
            document.getElementById('compareLeftContractor').textContent = leftProject.contractor;
            document.getElementById('compareLeftCompletion').textContent = leftProject.completion;
            document.getElementById('compareLeftTotalContract').textContent = leftProject.totalContract;
            document.getElementById('compareLeftPaidAmount').textContent = leftProject.paidAmount;
            document.getElementById('compareLeftStatus').textContent = leftProject.status;
            document.getElementById('compareLeftType').textContent = leftProject.type;

            // Display the results
            comparisonResultsDiv.style.display = 'block';
            comparisonResultsDiv.scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>
@endsection
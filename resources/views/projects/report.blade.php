
@extends('layouts.app')

@section('content')
<h2 class="mb-4 text-primary fw-bold">عرض المشاريع</h2>
<p class="mb-4 text-secondary">اختر المدينة والمشروع لعرض تفاصيله.</p>

<div class="card shadow-sm p-4 animate__animated animate__fadeIn">
    <form id="projectForm">
        <div class="row g-3 mb-4 justify-content-center"> {{-- Added justify-content-center here for potential alignment --}}
            <div class="col-md-5"> {{-- Changed to col-md-5 or col-md-6, depending on desired width --}}
                <label for="citySelect" class="form-label">المدينة</label>
                <select class="form-select" id="citySelect" required>
                    <option selected disabled value="">اختر المدينة...</option>
                    <option value="بنغازي">بنغازي</option>
                    <option value="القبة">القبة</option>
                    <option value="الجنوب">الجنوب</option>
                    <option value="الجبل الأخضر">الجبل الأخضر</option>
                    <option value="أجدابيا">أجدابيا</option>
                    <option value="درنة">درنة</option>
                    <option value="المرج">المرج</option>
                    <option value="الكفرة">الكفرة</option>
                    <option value="الواحات">الواحات</option>
                </select>
            </div>
            <div class="col-md-5"> {{-- Changed to col-md-5 or col-md-6 --}}
                <label for="projectSelect" class="form-label">اسم المشروع</label>
                <select class="form-select" id="projectSelect" required>
                    <option selected disabled value="">اختر المشروع...</option>
                </select>
            </div>
        </div>
        <button type="submit" class="btn bg-custom-blue text-white w-100">
            <i class="bi bi-check-circle-fill me-2"></i> تأكيد
        </button>
    </form>
</div>

<div id="projectDetails" class="mt-5 card shadow-sm p-4 animate__animated animate__fadeIn" style="display:none;">
    <h3 class="text-primary">تفاصيل المشروع: <span id="selectedProjectName"></span></h3>
    <ul class="list-group list-group-flush mt-3">
        <li class="list-group-item d-flex justify-content-between align-items-center">
            نسبة الإنجاز: <span id="completionDetail" class="badge bg-info rounded-pill"></span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            علاوة المنطقة: <span id="regionAllowanceDetail" class="badge bg-secondary rounded-pill">N/A</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            علاوات أخرى: <span id="otherAllowancesDetail" class="badge bg-secondary rounded-pill">N/A</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            المقاول: <span id="contractorDetail" class="badge bg-dark rounded-pill">غير محدد</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            إجمالي قيمة العقد: <span id="totalContractDetail" class="badge bg-success rounded-pill">غير محدد</span>
        </li>
        <li class="list-group-item d-flex justify-content-between align-items-center">
            المسدد: <span id="paidAmountDetail" class="badge bg-primary rounded-pill">غير محدد</span>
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

        // Combined data from all CSV files with added columns
        const allProjectsByCity = {
            'بنغازي': [
                { id: 1, project_name: 'مبنى مديرية الامن بنغازي', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '1,500,000 د.ل', paid_amount: '1,125,000 د.ل' },
                { id: 2, project_name: 'الحرس البلدي الإدارة الرئيسية وملحقاتها', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '800,000 د.ل', paid_amount: '400,000 د.ل' },
                { id: 3, project_name: 'السجل المدني بنغازي الجديدة', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '750,000 د.ل', paid_amount: '450,000 د.ل' },
                { id: 4, project_name: 'جهاز البحث الجنائي', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '950,000 د.ل', paid_amount: '47,500 د.ل' },
                { id: 5, project_name: 'شرطة الاداب وملحقاتة', completion_percentage: '19%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '420,000 د.ل', paid_amount: '79,800 د.ل' },
                { id: 6, project_name: 'قسم النجدة بنغازي', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '680,000 د.ل', paid_amount: '340,000 د.ل' },
                { id: 7, project_name: 'السجل المدني السلماني 602', completion_percentage: '25%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '350,000 د.ل', paid_amount: '87,500 د.ل' },
                { id: 8, project_name: 'السجل المدني السلماني الغربي', completion_percentage: '55%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '410,000 د.ل', paid_amount: '225,500 د.ل' },
                { id: 9, project_name: 'الإدارة العامة لقسم المرور والتراخيص', completion_percentage: '100%', project_type: 'صيانة', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '250,000 د.ل', paid_amount: '250,000 د.ل' },
                { id: 10, project_name: 'بدل مبيت إدارة الدعم المركزي', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '520,000 د.ل', paid_amount: '416,000 د.ل' },
                { id: 11, project_name: 'فرع إدارة الدعم المركزي', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم الاستلام', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '180,000 د.ل', paid_amount: '180,000 د.ل' },
                { id: 12, project_name: 'مشروع صيانة غرفة العمليات والمبيت', completion_percentage: '92%', project_type: 'صيانة', notes: 'تم الاستلام', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '140,000 د.ل', paid_amount: '128,800 د.ل' },
                { id: 13, project_name: 'نقلية وغسيل لفرع الدعم المركزي', completion_percentage: '50%', project_type: 'انشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '95,000 د.ل', paid_amount: '47,500 د.ل' },
                { id: 14, project_name: 'موقف سيارات بدل مبيت إدارةالدعم المركزي', completion_percentage: '40%', project_type: 'انشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '75,000 د.ل', paid_amount: '30,000 د.ل' },
                { id: 15, project_name: 'السور بالكامل إدارةالدعم المركزي', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '220,000 د.ل', paid_amount: '176,000 د.ل' },
            ],
            'القبة': [
                { id: 1, project_name: 'مركز شرطة لالي', completion_percentage: '43%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '300,000 د.ل', paid_amount: '129,000 د.ل' },
                { id: 2, project_name: 'مركز شرطة القيقب', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '310,000 د.ل', paid_amount: '139,500 د.ل' },
                { id: 3, project_name: 'مركز شرطة ثرت', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '290,000 د.ل', paid_amount: '116,000 د.ل' },
                { id: 4, project_name: 'مركز شرطة لملودة', completion_percentage: '100%', project_type: 'إنشاء', notes: 'منتهى', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '350,000 د.ل', paid_amount: '350,000 د.ل' },
                { id: 5, project_name: 'مركز شرطة عين مارة', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '280,000 د.ل', paid_amount: '28,000 د.ل' },
                { id: 6, project_name: 'مركز شرطة الخولان', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '295,000 د.ل', paid_amount: '132,750 د.ل' },
                { id: 7, project_name: 'مركز شرطة القبة الجنوبي', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '275,000 د.ل', paid_amount: '110,000 د.ل' },
                { id: 8, project_name: 'مركز شرطة المخيلي', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '320,000 د.ل', paid_amount: '144,000 د.ل' },
                { id: 9, project_name: 'مركز شرطة الابرق', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '305,000 د.ل', paid_amount: '152,500 د.ل' },
                { id: 10, project_name: 'مركز شرطة الدبوسية', completion_percentage: '45%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '290,000 د.ل', paid_amount: '130,500 د.ل' },
                { id: 11, project_name: 'مركز شرطة راس الهلال', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '330,000 د.ل', paid_amount: '16,500 د.ل' },
                { id: 12, project_name: 'مبنى السجل المدني المخيلي', completion_percentage: '35%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '180,000 د.ل', paid_amount: '63,000 د.ل' },
                { id: 13, project_name: 'مبنى السجل المدني القبة', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '210,000 د.ل', paid_amount: '21,000 د.ل' },
                { id: 14, project_name: 'مبنى السجل المدني القيقب', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '190,000 د.ل', paid_amount: '38,000 د.ل' },
                { id: 15, project_name: 'مبنى الحرس البلدي القيقب', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '220,000 د.ل', paid_amount: '88,000 د.ل' },
                { id: 16, project_name: 'مبنى الدعم المركزي لملودة', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '300,000 د.ل', paid_amount: '30,000 د.ل' },
                { id: 17, project_name: 'مقر النجدة لملودة', completion_percentage: '50%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '340,000 د.ل', paid_amount: '170,000 د.ل' },
            ],
            'الجنوب': [
                { id: 1, project_name: 'مبنى قسم شرطة النجدة', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '700,000 د.ل', paid_amount: '630,000 د.ل' },
                { id: 2, project_name: 'مبنى مركز شرطة المدينة', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '650,000 د.ل', paid_amount: '520,000 د.ل' },
                { id: 3, project_name: 'مبنى مركز شرطة المنشية', completion_percentage: '80%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '680,000 د.ل', paid_amount: '544,000 د.ل' },
                { id: 4, project_name: 'مبنى مركز شرطة تمنهنت', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '620,000 د.ل', paid_amount: '434,000 د.ل' },
                { id: 5, project_name: 'مبنى مركز شرطة سمنو', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '600,000 د.ل', paid_amount: '450,000 د.ل' },
                { id: 6, project_name: 'مبني مركز شرطة الزيغن', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '610,000 د.ل', paid_amount: '457,500 د.ل' },
                { id: 7, project_name: 'مركز شرطة القرضة', completion_percentage: '65%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '580,000 د.ل', paid_amount: '377,000 د.ل' },
                { id: 8, project_name: 'مركز شرطة المهدية', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '550,000 د.ل', paid_amount: '27,500 د.ل' },
                { id: 9, project_name: 'مركز شرطة التحرير', completion_percentage: '5%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '560,000 د.ل', paid_amount: '28,000 د.ل' },
                { id: 10, project_name: 'مركز شرطة غدوة', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '590,000 د.ل', paid_amount: '442,500 د.ل' },
                { id: 11, project_name: 'مبنى للإدارة العامة للعمليات الأمنية نفاذ القانون بالمنطقة الجنوبية', completion_percentage: '100%', project_type: 'إنشاء', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '900,000 د.ل', paid_amount: '900,000 د.ل' },
            ],
            'الجبل الأخضر': [
                { id: 1, project_name: 'مركز شرطة اسلنطة', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '250,000 د.ل', paid_amount: '250,000 د.ل' },
                { id: 2, project_name: 'مركز شرطة المدينة (البيضاء)', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '280,000 د.ل', paid_amount: '280,000 د.ل' },
                { id: 3, project_name: 'مركزشرطة شحات', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '220,000 د.ل', paid_amount: '220,000 د.ل' },
                { id: 4, project_name: 'مركز شرطة قرنادة', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '210,000 د.ل', paid_amount: '210,000 د.ل' },
                { id: 5, project_name: 'بوابة الشرطة العسكرية قصر المقدم', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '180,000 د.ل', paid_amount: '180,000 د.ل' },
                { id: 6, project_name: 'مبنى بوابة المرورقصر المقدم', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '170,000 د.ل', paid_amount: '170,000 د.ل' },
                { id: 7, project_name: 'مبنى الحرس البلدي اسلنطة', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '190,000 د.ل', paid_amount: '190,000 د.ل' },
            ],
            'أجدابيا': [
                { id: 1, project_name: 'مبنى مركز شرطة سلطان', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '400,000 د.ل', paid_amount: '40,000 د.ل' },
                { id: 2, project_name: 'مقر الشرطة الكهربائية', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '350,000 د.ل', paid_amount: '35,000 د.ل' },
                { id: 3, project_name: 'مبنى مديرية أمن أجدابيا', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '800,000 د.ل', paid_amount: '160,000 د.ل' },
                { id: 4, project_name: 'مقر إدارة الحرس البلدي اجدابيا', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '220,000 د.ل', paid_amount: '220,000 د.ل' },
                { id: 5, project_name: 'مقر فرع الحرس البلدي سلطان', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '300,000 د.ل', paid_amount: '30,000 د.ل' },
                { id: 6, project_name: 'مقر فرع الحرس البلدي زويتينة', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '280,000 د.ل', paid_amount: '28,000 د.ل' },
                { id: 7, project_name: 'قسم المرور والتراخيص اجدابيا', completion_percentage: '100%', project_type: 'صيانة', notes: 'تم التسليم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '250,000 د.ل', paid_amount: '250,000 د.ل' },
            ],
            'درنة': [
                { id: 1, project_name: 'مبنى مباحث الجوازات درنة', completion_percentage: '15%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '350,000 د.ل', paid_amount: '52,500 د.ل' },
                { id: 2, project_name: 'مقرا الشرطة الكهربائية درنة والاعمال الخارجية', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '380,000 د.ل', paid_amount: '76,000 د.ل' },
                { id: 3, project_name: 'مركز شرطة درنة والاعمال الخارجية', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '400,000 د.ل', paid_amount: '40,000 د.ل' },
                { id: 4, project_name: 'مقر الشرطة الزراعية درنة', completion_percentage: '20%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '320,000 د.ل', paid_amount: '64,000 د.ل' },
                { id: 5, project_name: 'مبنى وسجن مكافحة المخدرات والاعمال الخارجية', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '500,000 د.ل', paid_amount: '300,000 د.ل' },
                { id: 6, project_name: 'مبنى الحرس البلدي والاعمال الخارجية', completion_percentage: '60%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '480,000 د.ل', paid_amount: '288,000 د.ل' },
                { id: 7, project_name: 'مركز شرطة ام الرزم', completion_percentage: '100%', project_type: 'صيانة', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '200,000 د.ل', paid_amount: '200,000 د.ل' },
            ],
            'المرج': [
                { id: 1, project_name: 'مركز شرطة طلميثة', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '600,000 د.ل', paid_amount: '450,000 د.ل' },
                { id: 2, project_name: 'قسم الجوازات طلميثة', completion_percentage: '61%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '550,000 د.ل', paid_amount: '335,500 د.ل' },
                { id: 3, project_name: 'مركز شرطة المرج الشمالي', completion_percentage: '100%', project_type: 'استكمال', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '450,000 د.ل', paid_amount: '450,000 د.ل' },
                { id: 4, project_name: 'مركز شرطة المرج الجنوبي', completion_percentage: '100%', project_type: 'استكمال', notes: 'مستلم', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '480,000 د.ل', paid_amount: '480,000 د.ل' },
                { id: 5, project_name: 'السجل المدني بوترابة', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '420,000 د.ل', paid_amount: '294,000 د.ل' },
                { id: 6, project_name: 'السجل المدني الخدمي اسدوس', completion_percentage: '40%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '380,000 د.ل', paid_amount: '152,000 د.ل' },
                { id: 7, project_name: 'الحرس البلدي طلميثة', completion_percentage: '10%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '350,000 د.ل', paid_amount: '35,000 د.ل' },
            ],
            'الكفرة': [
                { id: 1, project_name: 'سور و مبنى شرطة المرور التراخيص', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '900,000 د.ل', paid_amount: '765,000 د.ل' },
                { id: 2, project_name: 'مبنى النجدة', completion_percentage: '75%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '850,000 د.ل', paid_amount: '637,500 د.ل' },
                { id: 3, project_name: 'مركز شرطة تازربو', completion_percentage: '85%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '780,000 د.ل', paid_amount: '663,000 د.ل' },
                { id: 4, project_name: 'مركز شرطة ربيانة', completion_percentage: '70%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '720,000 د.ل', paid_amount: '504,000 د.ل' },
                { id: 5, project_name: 'مركز شرطة المدينة', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '300,000 د.ل', paid_amount: '300,000 د.ل' },
                { id: 6, project_name: 'مركز شرطة الطلاب', completion_percentage: '100%', project_type: 'صيانة', notes: 'منتهي', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '280,000 د.ل', paid_amount: '280,000 د.ل' },
                { id: 7, project_name: 'مركز شرطة الهواري', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '880,000 د.ل', paid_amount: '792,000 د.ل' },
            ],
            'الواحات': [
                { id: 1, project_name: 'قسم البحث الجنائي اوجلة', completion_percentage: '90%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '500,000 د.ل', paid_amount: '450,000 د.ل' },
                { id: 2, project_name: 'مركز شرطة مدينة اوجلة', completion_percentage: '89%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '520,000 د.ل', paid_amount: '462,800 د.ل' },
                { id: 3, project_name: 'مقر فرع الحرس البلدي اوجلة', completion_percentage: '50%', project_type: 'انشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '450,000 د.ل', paid_amount: '225,000 د.ل' },
                { id: 4, project_name: 'قسم السجل المدني اوجلة', completion_percentage: '42%', project_type: 'إنشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '410,000 د.ل', paid_amount: '172,200 د.ل' },
                { id: 5, project_name: 'مقر الجوازات أوجلة', completion_percentage: '52%', project_type: 'انشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '480,000 د.ل', paid_amount: '249,600 د.ل' },
                { id: 6, project_name: 'مقرإدارة البحث الجنائي جالو', completion_percentage: '51%', project_type: 'انشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '550,000 د.ل', paid_amount: '280,500 د.ل' },
                { id: 7, project_name: 'مقر الشرطة الكهربائية جالو', completion_percentage: '48%', project_type: 'انشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '430,000 د.ل', paid_amount: '206,400 د.ل' },
                { id: 8, project_name: 'مقر الشرطة الزراعية جالو', completion_percentage: '52%', project_type: 'انشاء', notes: 'جاري', contractor: 'غير محدد', region_allowance: 'N/A', other_allowances: 'N/A', total_contract_value: '440,000 د.ل', paid_amount: '228,800 د.ل' },
            ],
        };

        citySelect.addEventListener('change', function() {
            const cityKey = this.value;
            const projects = allProjectsByCity[cityKey] || [];
            projectSelect.innerHTML = '<option selected disabled value="">اختر المشروع...</option>';
            projects.forEach(project => {
                const option = document.createElement('option');
                option.value = project.id;
                option.textContent = project.project_name;
                projectSelect.appendChild(option);
            });
            projectDetailsDiv.style.display = 'none';
        });

        projectForm.addEventListener('submit', function(event) {
            event.preventDefault();
            const cityKey = citySelect.value;
            const projectId = projectSelect.value;
            if (cityKey && projectId) {
                const selectedProject = allProjectsByCity[cityKey].find(p => p.id == projectId);
                if (selectedProject) {
                    document.getElementById('selectedProjectName').textContent = selectedProject.project_name;
                    document.getElementById('completionDetail').textContent = selectedProject.completion_percentage;
                    document.getElementById('regionAllowanceDetail').textContent = selectedProject.region_allowance;
                    document.getElementById('otherAllowancesDetail').textContent = selectedProject.other_allowances;
                    document.getElementById('contractorDetail').textContent = selectedProject.contractor;
                    document.getElementById('totalContractDetail').textContent = selectedProject.total_contract_value;
                    document.getElementById('paidAmountDetail').textContent = selectedProject.paid_amount;
                    document.getElementById('projectStatusDetail').textContent = selectedProject.notes;
                    document.getElementById('projectTypeDetail').textContent = selectedProject.project_type;
                    projectDetailsDiv.style.display = 'block';
                }
            }
        });
    });
</script>
@endsection
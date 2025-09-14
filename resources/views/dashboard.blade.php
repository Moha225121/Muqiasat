@extends('layouts.app')

@section('content')
<div class="text-center mb-5 animate__animated animate__fadeInDown">
    <h1 class="display-5 fw-bold text-primary">مرحباً بك في نظام إدارة المشاريع</h1>
    <p class="lead text-secondary">اختر إحدى الخيارات من القائمة الجانبية لبدء العمل.</p>
    
    {{-- You can keep your existing dashboard cards here if you want them as the default view --}}
    {{-- Or remove them if the sidebar is the primary navigation --}}
    <div class="row g-4 mt-4">
        {{-- Existing cards, now as examples or actual dashboard widgets --}}
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-lg border-0 hover-lift">
                <div class="card-header bg-custom-blue text-white fw-bold d-flex align-items-center justify-content-between">
                    <span>إحصائيات المشاريع</span>
                    <i class="bi bi-bar-chart-fill fs-5"></i>
                </div>
                <div class="card-body">
                    <p class="card-text">عرض ملخص سريع لحالة المشاريع.</p>
                    <a href="#" class="btn btn-outline-primary">عرض التفاصيل</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-lg border-0 hover-lift">
                <div class="card-header bg-custom-blue text-white fw-bold d-flex align-items-center justify-content-between">
                    <span>المستخدمون النشطون</span>
                    <i class="bi bi-people-fill fs-5"></i>
                </div>
                <div class="card-body">
                    <p class="card-text">إدارة حسابات المستخدمين والصلاحيات.</p>
                    <a href="#" class="btn btn-outline-primary">إدارة المستخدمين</a>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-lg border-0 hover-lift">
                <div class="card-header bg-custom-blue text-white fw-bold d-flex align-items-center justify-content-between">
                    <span>الإشعارات الأخيرة</span>
                    <i class="bi bi-bell-fill fs-5"></i>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">مشروع "البناء الجديد" أوشك على الانتهاء.</li>
                        <li class="list-group-item">تمت إضافة مقايسة جديدة لمشروع "التوسعة".</li>
                    </ul>
                    <a href="#" class="btn btn-outline-primary mt-3">عرض الكل</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
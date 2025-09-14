@extends('layouts.app')

@section('content')
<div class="text-center mb-5 animate__animated animate__fadeInDown">
    <h1 class="display-5 fw-bold text-primary">عرض المقايسات</h1>
    <p class="lead text-secondary">قائمة بجميع مشاريع المقايسات المتوفرة</p>
</div>

<div class="card shadow-lg border-0 animate__animated animate__fadeInUp">
    <div class="card-header bg-custom-blue text-white d-flex justify-content-between align-items-center">
        <span>جميع المقايسات</span>
        <a href="#" class="btn btn-light btn-sm fw-bold">
            <i class="bi bi-plus-circle me-2"></i> إضافة مقايسة جديدة
        </a>
    </div>
    <div class="card-body p-0"> {{-- No padding on card-body to make table span full width --}}
        @if($projects->isEmpty())
            <div class="alert alert-info text-center m-4" role="alert">
                لا توجد مقايسات مشاريع لعرضها حالياً.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">اسم المشروع</th>
                            <th scope="col">نسبة الإنجاز</th>
                            <th scope="col">علاوة المنطقة</th>
                            <th scope="col">علاوات أخرى</th>
                            <th scope="col">المقاول</th>
                            <th scope="col">إجمالي قيمة العقد</th>
                            <th scope="col">المسدد</th>
                            <th scope="col">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $project->project_name }}</td>
                                <td>{{ number_format($project->completion_percentage, 2) }}%</td>
                                <td>{{ number_format($project->area_allowance, 2) }}</td>
                                <td>{{ number_format($project->other_allowances, 2) }}</td>
                                <td>{{ $project->contractor }}</td>
                                <td>{{ number_format($project->total_contract_value, 2) }}</td>
                                <td>{{ number_format($project->paid_amount, 2) }}</td>
                                <td>
                                    <div class="d-flex">
                                        <a href="#" class="btn btn-sm btn-info text-white me-2" title="عرض التفاصيل">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-warning text-white me-2" title="تعديل">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="#" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا المشروع؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
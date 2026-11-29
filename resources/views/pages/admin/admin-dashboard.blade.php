
@extends('layouts.app')

@section('title', 'لوحة الإدارة')
@section('page_id', 'admin-dashboard')

@section('content')
@include('components.navbar')

<div class="container layout">
    @include('components.sidebars.admin')

    <main class="admin-overview">
        <div class="dash-title">
            <div>
                <span class="small muted">لوحة الإدارة</span>
                <h1>إحصائيات المنصة</h1>
                <p class="muted">متابعة نشاط {{ config('app.site_name') }} وآخر التحديثات.</p>
            </div>
            @include('components.admin-period')
        </div>

        
        <section class="admin-stat-grid">
             <div class="admin-stat admin-stat-money">
                <span><b class="finance-icon" aria-hidden="true">$</b> حصة المنصة المحسوبة</span>
                <strong><bdi>{{ number_format($stats['paidAmount']*0.15, 2) }}</bdi> د.أ</strong>
                <small>15٪ من المدفوعات المسجلة <x-booking-info text="تقدير محسوب من الدفعات بحالة مدفوعة. لا يمثل مبالغ عمولات محصّلة." /></small>
                <a href="{{ route('admin.payments.index') }}" class="admin-card-link">عرض المدفوعات <span aria-hidden="true">←</span></a>
            </div>

            <div class="admin-stat">
                <span>إجمالي المستخدمين</span>
                <strong>{{ number_format($stats['users']) }}</strong>
                <small>جميع الحسابات</small>
                <a href="{{ route('admin.admin.Users') }}" class="admin-card-link" data-page="users">عرض المستخدمين <span aria-hidden="true">←</span></a>
            </div>

            <div class="admin-stat">
                <span>الفنيون</span>
                <strong>{{ number_format($stats['vendors']) }}</strong>
                <small>حسابات الفنيين</small>
                <a href="{{ route('admin.admin.Users', ['role' => 'vendor']) }}" class="admin-card-link">عرض الفنيين <span aria-hidden="true">←</span></a>
            </div>

            <div class="admin-stat">
                <span>إجمالي الحجوزات</span>
                <strong>{{ number_format($stats['bookings']) }}</strong>
                <small>جميع حالات الحجز</small>
                <a href="{{ route('admin.bookings.index') }}" class="admin-card-link">عرض الحجوزات <span aria-hidden="true">←</span></a>
            </div>

            <div class="admin-stat">
                <span>طلبات الفنيين المعلقة</span>
                <strong>{{ number_format($stats['pendingVendors']) }}</strong>
                <small>بانتظار المراجعة</small>
                <a href="{{ route('admin.admin-applications') }}" class="admin-card-link">مراجعة الطلبات <span aria-hidden="true">←</span></a>
            </div>

            <div class="admin-stat">
                <span>طلبات الاسترجاع المعلقة</span>
                <strong>{{ number_format($stats['pendingRefunds']) }}</strong>
                <small>تحتاج قرار الإدارة</small>
                <a href="{{ route('admin.refunds.index', ['status' => 'pending']) }}" class="admin-card-link">عرض الاسترجاعات <span aria-hidden="true">←</span></a>
            </div>
        </section>

        
        <section class="admin-chart-grid">
            <div class="panel">
                <div class="admin-section-heading">
                    <h3>{{ $period ? 'الحجوزات خلال الفترة المختارة' : 'الحجوزات خلال آخر 7 أيام' }}</h3>
                </div>
                <p class="muted">عدد الحجوزات الجديدة يوميًا</p>
                <div class="chart-container">
                    <canvas id="bookingsChart"></canvas>
                </div>
            </div>

            <div class="panel">
                <div class="admin-section-heading">
                    <h3>توزيع حالات الحجوزات</h3>
                </div>
                <p class="muted">عدد الحجوزات حسب الحالة</p>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </section>

        
        <section class="panel admin-section">
            <div class="admin-section-heading">
                    <h3>أحدث المستخدمين</h3>
                    <a href="{{ route('admin.admin.Users') }}" class="admin-section-link" data-page="users">عرض المستخدمين <span aria-hidden="true">←</span></a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>الدور</th>
                            <th>تاريخ التسجيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestUsers as $user)
                            <tr>
                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role }}</td>
                                <td>{{ $user->created_at?->format('Y-m-d') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4">لا يوجد مستخدمون بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        
        <div class="admin-feed-grid">
            <section class="panel admin-section">
                <div class="admin-section-heading">
                    <h3>أحدث التقييمات</h3>
                    <a href="{{ route('admin.reviews.index') }}" class="admin-section-link">عرض التقييمات <span aria-hidden="true">←</span></a>
                </div>

                @forelse($latestReviews as $review)
                    <div class="admin-feed-item">
                        <div class="admin-feed-top">
                            <strong>
                                {{ $review->reviewer?->first_name ?? 'مستخدم' }}
                                {{ $review->reviewer?->last_name ?? '' }}
                            </strong>
                            <span class="admin-rating">
                                ★ {{ $review->rating }}/5
                            </span>
                        </div>

                        <p>{{ $review->comment ?: 'تقييم بدون تعليق' }}</p>

                        <small class="muted">
                            للمستخدم:
                            {{ $review->reviewedUser?->first_name ?? '—' }}
                            {{ $review->reviewedUser?->last_name ?? '' }}
                            ·
                            {{ $review->created_at?->format('Y-m-d') ?? '—' }}
                        </small>
                    </div>
                @empty
                    <p class="muted">لا توجد تقييمات بعد.</p>
                @endforelse
            </section>

            <section class="panel admin-section">
                <div class="admin-section-heading">
                    <h3>أحدث طلبات الاسترجاع</h3>
                    <a href="{{ route('admin.refunds.index') }}" class="admin-section-link">عرض الاسترجاعات <span aria-hidden="true">←</span></a>
                </div>

                @forelse($latestRefunds as $refund)
                    <div class="admin-feed-item">
                        <div class="admin-feed-top">
                            <strong>طلب {{ $refund->reference }}</strong>
                            <span class="admin-status">
                                {{ $refund->status }}
                            </span>
                        </div>

                        <p>{{ \Illuminate\Support\Str::limit($refund->reason, 90) }}</p>

                        <small class="muted">
                            {{ $refund->customer?->first_name ?? '—' }}
                            {{ $refund->customer?->last_name ?? '' }}
                            · الحجز {{ $refund->booking?->reference }}
                            · {{ $refund->created_at?->format('Y-m-d') ?? '—' }}
                        </small>
                    </div>
                @empty
                    <p class="muted">لا توجد طلبات استرجاع بعد.</p>
                @endforelse
            </section>
        </div>

        
        <section class="panel admin-section">
            <div class="admin-section-heading">
                    <h3>أحدث طلبات انضمام الفنيين</h3>
                    <a href="{{ route('admin.admin-applications') }}" class="admin-section-link">عرض الطلبات <span aria-hidden="true">←</span></a>
                </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>الفني</th>
                            <th>نوع العمل</th>
                            <th>الحالة</th>
                            <th>تاريخ التقديم</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestVendorApplications as $application)
                            <tr>
                                <td>
                                    {{ $application->user?->first_name ?? '—' }}
                                    {{ $application->user?->last_name ?? '' }}
                                </td>
                                <td>{{ $application->work_type }}</td>
                                <td>{{ $application->application_status }}</td>
                                <td>
                                    {{ $application->applied_at
                                        ? \Carbon\Carbon::parse($application->applied_at)->format('Y-m-d')
                                        : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">لا توجد طلبات انضمام بعد.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>

@include('components.footer')
@include('components.mobile-nav-admin')

@include('components.booking-charts-script')
@endsection

<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\HR;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\HR\HrReportService;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HrReportController extends Controller
{
    private const TAB_BIRTHDAYS = 'birthdays';

    private const TAB_ANNIVERSARIES = 'anniversaries';

    public function __construct(
        protected readonly HrReportService $service,
    ) {}

    /**
     * Combined Birthdays + Anniversaries report with tabs, mini calendar
     * and employee cards. The active tab is driven by ?tab=birthdays|anniversaries.
     */
    public function celebrations(Request $request): View
    {
        [$tab, $month, $departmentId] = $this->resolveCelebrationFilters($request);
        $accountId = (int) Auth::user()->account_id;
        $currentYear = (int) CarbonImmutable::now()->year;

        $employees = $tab === self::TAB_ANNIVERSARIES
            ? $this->service->anniversaries($accountId, $month, $departmentId)
            : $this->service->birthdays($accountId, $month, $departmentId);

        $eventsByDay = $this->groupEventsByDay($employees, $tab);

        return view('admin.hr.reports.celebrations', [
            'tab' => $tab,
            'employees' => $employees,
            'eventsByDay' => $eventsByDay,
            'departments' => $this->service->departmentsForFilter($accountId),
            'selectedMonth' => $month,
            'selectedDepartmentId' => $departmentId,
            'months' => $this->monthOptions(),
            'currentYear' => $currentYear,
            'calendar' => $this->buildCalendar($currentYear, $month),
        ]);
    }

    public function exportBirthdays(Request $request): Response|StreamedResponse
    {
        [$scope, $month, $departmentId] = $this->resolveExportFilters($request);
        $accountId = (int) Auth::user()->account_id;

        $employees = $scope === 'all'
            ? $this->service->allBirthdays($accountId, $departmentId)
            : $this->service->birthdays($accountId, $month, $departmentId);

        $filename = $scope === 'all'
            ? 'employee_birthdays_all.csv'
            : sprintf('employee_birthdays_%s.csv', CarbonImmutable::create(null, $month, 1)->format('Y_m_M'));

        $header = ['#', 'Name', 'Department', 'Designation', 'Date of Birth', 'Turning (this year)'];
        $rows = $this->buildBirthdayRows($employees);

        if ($request->input('format') === 'pdf') {
            return $this->downloadPdf(str_replace('.csv', '.pdf', $filename), 'Employee Birthdays', $scope, $month, $header, $rows);
        }

        return $this->streamCsv($filename, $header, $rows);
    }

    public function exportAnniversaries(Request $request): Response|StreamedResponse
    {
        [$scope, $month, $departmentId] = $this->resolveExportFilters($request);
        $accountId = (int) Auth::user()->account_id;

        $employees = $scope === 'all'
            ? $this->service->allAnniversaries($accountId, $departmentId)
            : $this->service->anniversaries($accountId, $month, $departmentId);

        $filename = $scope === 'all'
            ? 'employee_anniversaries_all.csv'
            : sprintf('employee_anniversaries_%s.csv', CarbonImmutable::create(null, $month, 1)->format('Y_m_M'));

        $header = ['#', 'Name', 'Department', 'Designation', 'Hire Date', 'Years Completing (this year)'];
        $rows = $this->buildAnniversaryRows($employees);

        if ($request->input('format') === 'pdf') {
            return $this->downloadPdf(str_replace('.csv', '.pdf', $filename), 'Work Anniversaries', $scope, $month, $header, $rows);
        }

        return $this->streamCsv($filename, $header, $rows);
    }

    /**
     * @param  Collection<int, User>  $employees
     * @return array<int, array<int, array{id:int,name:string,sub:string}>>  Keyed by day-of-month (1..31).
     */
    private function groupEventsByDay(Collection $employees, string $tab): array
    {
        $currentYear = (int) CarbonImmutable::now()->year;
        $grouped = [];

        foreach ($employees as $employee) {
            if ($tab === self::TAB_ANNIVERSARIES) {
                $source = $employee->employeeDetail?->hire_date;
                $value = $source ? $currentYear - (int) $source->year : null;
                $sub = $value !== null && $value > 0
                    ? ($value . ' ' . ($value === 1 ? 'year' : 'years'))
                    : '';
            } else {
                $source = $employee->dob ? CarbonImmutable::parse($employee->dob) : null;
                $value = $source ? $currentYear - (int) $source->year : null;
                $sub = $value !== null ? 'Turning ' . $value : '';
            }

            if ($source === null) {
                continue;
            }

            $day = (int) $source->day;
            $grouped[$day] ??= [];
            $grouped[$day][] = [
                'id' => (int) $employee->id,
                'name' => (string) $employee->name,
                'sub' => $sub,
            ];
        }

        return $grouped;
    }

    /**
     * @return array{daysInMonth:int,leadingBlanks:int,today:?int}
     */
    private function buildCalendar(int $year, int $month): array
    {
        $first = CarbonImmutable::create($year, $month, 1);
        $today = CarbonImmutable::now();

        return [
            'daysInMonth' => $first->daysInMonth,
            // dayOfWeek: 0=Sun..6=Sat — align to a Sunday-start grid.
            'leadingBlanks' => (int) $first->dayOfWeek,
            'today' => ($today->year === $year && $today->month === $month) ? (int) $today->day : null,
        ];
    }

    /**
     * @param  Collection<int, User>  $employees
     * @return iterable<int, array<int, string|int>>
     */
    private function buildBirthdayRows(Collection $employees): iterable
    {
        $currentYear = (int) CarbonImmutable::now()->year;
        $i = 0;

        foreach ($employees as $employee) {
            $dob = $employee->dob ? CarbonImmutable::parse($employee->dob) : null;
            $turning = $dob ? $currentYear - (int) $dob->year : null;

            yield [
                ++$i,
                (string) $employee->name,
                (string) ($employee->employeeDetail?->department?->name ?? ''),
                (string) ($employee->employeeDetail?->designation?->name ?? ''),
                $dob?->format('Y-m-d') ?? '',
                $turning !== null ? (string) $turning : '',
            ];
        }
    }

    /**
     * @param  Collection<int, User>  $employees
     * @return iterable<int, array<int, string|int>>
     */
    private function buildAnniversaryRows(Collection $employees): iterable
    {
        $currentYear = (int) CarbonImmutable::now()->year;
        $i = 0;

        foreach ($employees as $employee) {
            $hire = $employee->employeeDetail?->hire_date;
            $years = $hire ? $currentYear - (int) $hire->year : null;

            yield [
                ++$i,
                (string) $employee->name,
                (string) ($employee->employeeDetail?->department?->name ?? ''),
                (string) ($employee->employeeDetail?->designation?->name ?? ''),
                $hire?->format('Y-m-d') ?? '',
                $years !== null ? (string) max(0, $years) : '',
            ];
        }
    }

    /**
     * Same rows as the CSV export, on the branded letterhead.
     *
     * @param  array<int, string>  $header
     * @param  iterable<int, array<int, string|int>>  $rows
     */
    private function downloadPdf(string $filename, string $title, string $scope, int $month, array $header, iterable $rows): Response
    {
        return PDF::loadView('admin.hr.reports.celebrations-pdf', [
            'title' => $title,
            'subtitle' => $scope === 'all' ? 'All months' : CarbonImmutable::create(null, $month, 1)->format('F Y'),
            'header' => $header,
            'rows' => is_array($rows) ? $rows : iterator_to_array($rows, false),
        ])->setPaper('a4', 'portrait')->download($filename);
    }

    /**
     * @param  array<int, string>  $header
     * @param  iterable<int, array<int, string|int>>  $rows
     */
    private function streamCsv(string $filename, array $header, iterable $rows): StreamedResponse
    {
        $callback = function () use ($header, $rows): void {
            $file = fopen('php://output', 'w');
            // UTF-8 BOM so Excel opens non-ASCII names correctly.
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $header);
            foreach ($rows as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, max-age=0',
        ]);
    }

    /**
     * @return array{0:string,1:int,2:?int} [tab, month 1-12, optional department id]
     */
    private function resolveCelebrationFilters(Request $request): array
    {
        $validated = $request->validate([
            'tab' => ['nullable', 'in:birthdays,anniversaries'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $tab = ($validated['tab'] ?? self::TAB_BIRTHDAYS) === self::TAB_ANNIVERSARIES
            ? self::TAB_ANNIVERSARIES
            : self::TAB_BIRTHDAYS;
        $month = (int) ($validated['month'] ?? CarbonImmutable::now()->month);
        $departmentId = isset($validated['department_id']) ? (int) $validated['department_id'] : null;

        return [$tab, $month, $departmentId];
    }

    /**
     * @return array{0:'month'|'all',1:int,2:?int}
     */
    private function resolveExportFilters(Request $request): array
    {
        $validated = $request->validate([
            'scope' => ['nullable', 'in:month,all'],
            'format' => ['nullable', 'in:csv,pdf'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $scope = ($validated['scope'] ?? 'month') === 'all' ? 'all' : 'month';
        $month = (int) ($validated['month'] ?? CarbonImmutable::now()->month);
        $departmentId = isset($validated['department_id']) ? (int) $validated['department_id'] : null;

        return [$scope, $month, $departmentId];
    }

    /**
     * @return array<int, string>
     */
    private function monthOptions(): array
    {
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[$i] = CarbonImmutable::create(null, $i, 1)->format('F');
        }

        return $months;
    }
}

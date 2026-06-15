<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ApplicationStatusEnum;
use App\Enums\PaymentMethodEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApplicationStatusUpdateRequest;
use App\Http\Requests\Admin\ApplicationStoreRequest;
use App\Http\Requests\Admin\ApplicationUpdateRequest;
use App\Models\Application;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString();

        $allowedSorts = ['id', 'event_date', 'status', 'created_at'];
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';
        $direction = $direction === 'asc' ? 'asc' : 'desc';

        $applications = Application::query()
            ->with(['room', 'user', 'review'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->when($request->filled('room_id'), function ($query) use ($request) {
                $query->where('room_id', $request->integer('room_id'));
            })
            ->when($request->filled('event_date'), function ($query) use ($request) {
                $query->whereDate('event_date', $request->input('event_date'));
            })
            ->when($request->filled('user'), function ($query) use ($request) {
                $search = $request->string('user')->toString();

                $query->whereHas('user', function ($query) use ($search) {
                    $query
                        ->where('full_name', 'like', "%{$search}%")
                        ->orWhere('login', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('admin.applications.index', [
            'applications' => $applications,
            'rooms' => Room::query()->orderBy('title')->get(),
            'statuses' => ApplicationStatusEnum::cases(),
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function create(): View
    {
        return view('admin.applications.create', $this->formData());
    }

    public function store(ApplicationStoreRequest $request): RedirectResponse
    {
        Application::create($request->validated());

        return redirect()
            ->route('admin.applications.index')
            ->with('success', 'Заявка успешно создана.');
    }

    public function edit(Application $application): View
    {
        return view('admin.applications.edit', [
            ...$this->formData(),
            'application' => $application,
        ]);
    }

    public function update(ApplicationUpdateRequest $request, Application $application): RedirectResponse
    {
        $application->update($request->validated());

        return redirect()
            ->route('admin.applications.index')
            ->with('success', 'Заявка успешно обновлена.');
    }

    public function destroy(Application $application): RedirectResponse
    {
        $application->delete();

        return redirect()
            ->route('admin.applications.index')
            ->with('success', 'Заявка успешно удалена.');
    }

    public function updateStatus(
        ApplicationStatusUpdateRequest $request,
        Application $application
    ): RedirectResponse {
        $application->update([
            'status' => $request->enum('status', ApplicationStatusEnum::class),
        ]);

        return back()->with('success', 'Статус заявки успешно обновлен.');
    }

    private function formData(): array
    {
        return [
            'users' => User::query()->orderBy('full_name')->get(),
            'rooms' => Room::query()->orderBy('title')->get(),
            'paymentMethods' => PaymentMethodEnum::cases(),
            'statuses' => ApplicationStatusEnum::cases(),
        ];
    }
}

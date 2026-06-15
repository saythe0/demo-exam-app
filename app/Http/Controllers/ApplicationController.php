<?php

namespace App\Http\Controllers;

use App\Enums\ApplicationStatusEnum;
use App\Enums\PaymentMethodEnum;
use App\Http\Requests\ApplicationReviewStoreRequest;
use App\Http\Requests\ApplicationStoreRequest;
use App\Models\Application;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        $applications = Auth::user()
            ->applications()
            ->with(['room', 'review'])
            ->latest()
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }

    public function create(): View
    {
        return view('applications.create', [
            'rooms' => Room::query()->orderBy('title')->get(),
            'paymentMethods' => PaymentMethodEnum::cases(),
        ]);
    }

    public function store(ApplicationStoreRequest $request): RedirectResponse
    {
        Application::create([
            'user_id' => Auth::id(),
            'room_id' => $request->integer('room_id'),
            'event_date' => $request->input('event_date'),
            'payment_method' => $request->enum('payment_method', PaymentMethodEnum::class),
            'status' => ApplicationStatusEnum::NEW,
        ]);

        return redirect()
            ->route('applications.index')
            ->with('success', 'Заявка успешно создана.');
    }

    public function reviewCreate(Application $application): View
    {
        $this->ensureReviewCanBeCreated($application);

        return view('applications.review-create', compact('application'));
    }

    public function reviewStore(ApplicationReviewStoreRequest $request, Application $application): RedirectResponse
    {
        $this->ensureReviewCanBeCreated($application);

        $application->review()->create([
            'user_id' => Auth::id(),
            'rating' => $request->integer('rating'),
            'text' => $request->input('text'),
        ]);

        return redirect()
            ->route('applications.index')
            ->with('success', 'Отзыв успешно добавлен.');
    }

    private function ensureReviewCanBeCreated(Application $application): void
    {
        abort_unless($application->user_id === Auth::id(), 403);

        $application->loadMissing('review');

        abort_unless($application->status === ApplicationStatusEnum::COMPLETED, 403);
        abort_if($application->review !== null, 403);
    }
}

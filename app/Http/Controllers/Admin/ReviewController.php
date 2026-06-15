<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewStoreRequest;
use App\Http\Requests\Admin\ReviewUpdateRequest;
use App\Models\Application;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString();

        $allowedSorts = ['id', 'rating', 'created_at'];
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';
        $direction = $direction === 'asc' ? 'asc' : 'desc';

        $reviews = Review::query()
            ->with(['user', 'application.room'])
            ->when($request->filled('user'), function ($query) use ($request) {
                $search = $request->string('user')->toString();

                $query->whereHas('user', function ($query) use ($search) {
                    $query
                        ->where('full_name', 'like', "%{$search}%")
                        ->orWhere('login', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('rating'), function ($query) use ($request) {
                $query->where('rating', $request->integer('rating'));
            })
            ->when($request->filled('application_id'), function ($query) use ($request) {
                $query->where('application_id', $request->integer('application_id'));
            })
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'applications' => Application::query()
                ->with(['user', 'room'])
                ->whereHas('review')
                ->latest()
                ->get(),
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function create(): View
    {
        return view('admin.reviews.create', $this->formData());
    }

    public function store(ReviewStoreRequest $request): RedirectResponse
    {
        $application = Application::query()->findOrFail($request->integer('application_id'));

        Review::create([
            ...$request->validated(),
            'user_id' => $application->user_id,
        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Отзыв успешно создан.');
    }

    public function edit(Review $review): View
    {
        return view('admin.reviews.edit', [
            ...$this->formData($review),
            'review' => $review,
        ]);
    }

    public function update(ReviewUpdateRequest $request, Review $review): RedirectResponse
    {
        $application = Application::query()->findOrFail($request->integer('application_id'));

        $review->update([
            ...$request->validated(),
            'user_id' => $application->user_id,
        ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Отзыв успешно обновлен.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Отзыв успешно удален.');
    }

    private function formData(?Review $review = null): array
    {
        return [
            'applications' => Application::query()
                ->with(['user', 'room'])
                ->where(function ($query) use ($review) {
                    $query->whereDoesntHave('review');

                    if ($review !== null) {
                        $query->orWhere('id', $review->application_id);
                    }
                })
                ->latest()
                ->get(),
        ];
    }
}

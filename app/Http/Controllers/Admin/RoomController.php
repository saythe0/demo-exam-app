<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RoomStoreRequest;
use App\Http\Requests\Admin\RoomUpdateRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->string('sort')->toString();
        $direction = $request->string('direction')->toString();

        $allowedSorts = ['id', 'title', 'price', 'created_at'];
        $sort = in_array($sort, $allowedSorts, true) ? $sort : 'created_at';
        $direction = $direction === 'asc' ? 'asc' : 'desc';

        $rooms = Room::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->string('search')->toString() . '%');
            })
            ->when($request->filled('price_from'), function ($query) use ($request) {
                $query->where('price', '>=', $request->input('price_from'));
            })
            ->when($request->filled('price_to'), function ($query) use ($request) {
                $query->where('price', '<=', $request->input('price_to'));
            })
            ->withCount('applications')
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('admin.rooms.index', compact('rooms', 'sort', 'direction'));
    }

    public function create(): View
    {
        return view('admin.rooms.create');
    }

    public function store(RoomStoreRequest $request): RedirectResponse
    {
        Room::create($request->validated());

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Помещение успешно создано.');
    }

    public function edit(Room $room): View
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(RoomUpdateRequest $request, Room $room): RedirectResponse
    {
        $room->update($request->validated());

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Помещение успешно обновлено.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->applications()->exists()) {
            return back()->with('error', 'Нельзя удалить помещение, по которому уже есть заявки.');
        }

        $room->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Помещение успешно удалено.');
    }
}

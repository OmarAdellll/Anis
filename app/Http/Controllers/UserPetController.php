<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\PetEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesFileCleanup;

class UserPetController extends Controller
{
    use HandlesFileCleanup;
    private function currentOwnerPets()
    {
        if (Auth::guard('shelter')->check()) {
            return Pet::where('shelter_id', Auth::guard('shelter')->id());
        }
        return Pet::where('user_id', Auth::id());
    }

    private function ownerFields(): array
    {
        if (Auth::guard('shelter')->check()) {
            return ['shelter_id' => Auth::guard('shelter')->id(), 'user_id' => null];
        }
        return ['user_id' => Auth::id(), 'shelter_id' => null];
    }

   private function ownsPet(?Pet $pet): bool
{
    if (!$pet) return false;

    if (Auth::guard('shelter')->check()) {
        return (int) $pet->shelter_id === (int) Auth::guard('shelter')->id();
    }
    return (int) $pet->user_id === (int) Auth::id();
}
    public function index()
    {
        $pets = $this->currentOwnerPets()->with('events')->get();

        $upcomingEvents = PetEvent::whereIn('pet_id', $pets->pluck('id'))
            ->where('event_date', '>=', now())
            ->with('pet')
            ->orderBy('event_date')
            ->get();

        return view('mypets', compact('pets', 'upcomingEvents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'type'       => 'required|in:dog,cat,bird,other',
            'gender'     => 'required|in:male,female',
            'breed'      => 'nullable|string|max:255',
            'age_months' => 'nullable|integer|min:0',
            'description'=> 'nullable|string',
        ]);

        $profile_image = null;
        if ($request->hasFile('profile_image')) {
            $profile_image = $request->file('profile_image')->store('user_pets', 'public');
        }

        Pet::create(array_merge($this->ownerFields(), [
            'name'          => $request->name,
            'type'          => $request->type,
            'breed'         => $request->breed,
            'gender'        => $request->gender,
            'age_months'    => $request->age_months,
            'description'   => $request->description,
            'profile_image' => $profile_image,
            'status'        => 'owned',
        ]));

        return redirect()->route('mypets')->with('success', 'Pet added successfully!');
    }

    public function edit(Pet $userPet)
    {
        if (!$this->ownsPet($userPet)) abort(403);
        return view('mypets-edit', ['userPet' => $userPet]);
    }

 public function update(Request $request, Pet $userPet)
{
    if (!$this->ownsPet($userPet)) abort(403);

    $request->validate([
        'name'       => 'required|string|max:255',
        'type'       => 'required|in:dog,cat,bird,other',
        'gender'     => 'required|in:male,female',
        'breed'      => 'nullable|string|max:255',
        'age_months' => 'nullable|integer|min:0',
        'description'=> 'nullable|string',
    ]);

    $data = $request->only(['name','type','breed','gender','age_months','description']);

    if ($request->hasFile('profile_image')) {
        $this->deleteFile($userPet->profile_image);
        $data['profile_image'] = $request->file('profile_image')->store('user_pets', 'public');
    }

    $userPet->update($data);
    return redirect()->route('mypets')->with('success', 'Pet updated successfully!');
}

   public function destroy(Pet $userPet)
{
    if (!$this->ownsPet($userPet)) abort(403);

    $this->deleteFile($userPet->profile_image);
    $userPet->delete();

    return redirect()->route('mypets')->with('success', 'Pet removed successfully.');
}

    public function storeEvent(Request $request, Pet $userPet)
    {
        if (!$this->ownsPet($userPet)) abort(403);

        $request->validate([
            'title'      => 'required|string|max:255',
            'description'=> 'nullable|string',
            'event_date' => 'required|date',
        ]);

        PetEvent::create([
            'pet_id'     => $userPet->id,
            'title'      => $request->title,
            'description'=> $request->description,
            'event_date' => $request->event_date,
            'is_done'    => false,
        ]);

        return redirect()->route('mypets')->with('success', 'Event added successfully!');
    }

    public function toggleEvent(PetEvent $petEvent)
    {
        if (!$this->ownsPet($petEvent->pet)) abort(403);
        $petEvent->update(['is_done' => !$petEvent->is_done]);
        return redirect()->back()->with('success', 'Event updated!');
    }

    public function destroyEvent(PetEvent $petEvent)
    {
        if (!$this->ownsPet($petEvent->pet)) abort(403);
        $petEvent->delete();
        return redirect()->route('mypets')->with('success', 'Event deleted.');
    }
}
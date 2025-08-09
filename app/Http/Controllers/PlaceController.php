<?php
 
namespace App\Http\Controllers;
 
use App\Models\Place;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
 
class PlaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $place = Place::orderBy('created_at', 'DESC')->get();
 
        return view('places.index', compact('place'));
    }
 
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('places.create');
    }
 
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'place' => 'required',
            'location' => 'required',
            'map_link' => 'nullable|url', //validate map link format
            'place_photo' => 'required|image|max:2048', // Ensure it's an image and within file size limits
            'description' => 'required',
        ]);
    
        if ($request->hasFile('place_photo')) {
            $fileName = time() . '_' . $request->file('place_photo')->getClientOriginalName();
            $filePath = $request->file('place_photo')->storeAs('images', $fileName, 'public');
            $requestData = $request->except('place_photo');
            $requestData['photo'] = '/storage/' . $filePath;
            Place::create($requestData);
            return redirect()->route('admin/places')->with('success', 'Place added successfully');
        }
    
        return redirect()->back()->withErrors(['place_photo' => 'Please upload a valid image.'])->withInput();
    }
 
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $place = Place::findOrFail($id);
 
        return view('places.show', compact('place'));
    }
 
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $place = Place::findOrFail($id);
 
        return view('places.edit', compact('place'));
    }
 
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $place = Place::findOrFail($id);
 
        $place->update($request->all());
 
        return redirect()->route('admin/places')->with('success', 'place updated successfully');
    }
 
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $place = Place::findOrFail($id);
 
        $place->delete();
 
        return redirect()->route('admin/places')->with('success', 'place deleted successfully');
    }

    public function showMap($id)
    {
        // Assuming $id corresponds to the specific place
        $place = Place::findOrFail($id);

        // Assign latitude and longitude based on the place
        switch ($place->place) {
            case 'Tondaligan Beach, Dagupan':
                $latitude = 16.0328;
                $longitude = 120.3447;
                break;
            case 'SM City Dagupan, Pangasinan':
                $latitude = 16.0231;
                $longitude = 120.3353;
                break;
            // Add more cases for other places if needed
            default:
                $latitude = 0;
                $longitude = 0;
        }

        // Pass latitude and longitude to the view
        return view('places.showMap', compact('place'));
    }
}
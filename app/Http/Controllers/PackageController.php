<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Cloudinary\Cloudinary;

class PackageController extends Controller
{
    protected $database;
    protected $cloudinary;
    // Define the table name for consistency
    protected $tableName = 'packages';

    public function __construct()
    {
        $firebaseJson = config('firebase.credentials.file');
        $firebaseUrl = config('firebase.database_url');

        $factory = (new Factory)
            ->withServiceAccount($firebaseJson)
            ->withDatabaseUri($firebaseUrl);

        $this->database = $factory->createDatabase();

        $this->cloudinary = new Cloudinary([
            'cloud' => config('cloudinary_custom.cloud'),
            'url' => config('cloudinary_custom.url'),
        ]);
    }

    /**
     * ===================================================================
     * UPDATED INDEX METHOD WITH SEARCH AND STATUS FILTER
     * ===================================================================
     */
    public function index(Request $request)
    {
        // --- Step 1: Fetch Packages (Your existing logic) ---
        $allPackages = collect($this->database->getReference($this->tableName)->getValue() ?? []);
        $preparedPackages = $allPackages->map(function ($package, $id) {
            if (is_array($package) && isset($package['name'])) {
                $package['id'] = $id;
                return $package;
            }
            return null;
        })->filter();

        $searchQuery = $request->query('search');
        $statusQuery = $request->query('status');

        $statusFiltered = $preparedPackages->when($statusQuery && $statusQuery !== 'all', function ($collection) use ($statusQuery) {
            return $collection->filter(function ($package) use ($statusQuery) {
                return isset($package['status']) && strcasecmp($package['status'], $statusQuery) === 0;
            });
        });

        $finalFiltered = $statusFiltered->when($searchQuery, function ($collection) use ($searchQuery) {
            return $collection->filter(function ($package) use ($searchQuery) {
                $nameMatches = isset($package['name']) && stripos($package['name'], $searchQuery) !== false;
                $descriptionMatches = isset($package['description']) && stripos($package['description'], $searchQuery) !== false;
                return $nameMatches || $descriptionMatches;
            });
        });

        // --- Step 2: ++ NEW - Fetch all available 'Active' services ---
        $servicesSnapshot = $this->database->getReference('services')->getValue() ?? [];

        // Use a Laravel Collection to filter for active services and get their names
        $availableServices = collect($servicesSnapshot)
            ->where('status', 'Active') // Only show active services as options
            ->pluck('name')             // Get just the name of each service
            ->sort()                    // Sort them alphabetically
            ->values();                 // Reset keys for a clean array

        // --- Step 3: Respond with both packages and the list of available services ---
        if ($request->ajax()) {
            return response()->json($finalFiltered->values());
        }

        // Pass both variables to the view
        return view('admin.packages', [
            'packages' => $finalFiltered,
            'availableServices' => $availableServices // ++ Pass the new data here
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|in:Active,Inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'services' => 'nullable|array',
            'description' => 'nullable|string|max:500',
        ]);

        $data = $request->only(['name', 'price', 'status', 'description', 'services']);
        // Ensure keys that might be empty have a default value
        $data['description'] = $request->input('description', '');
        $data['services'] = $request->input('services', []);

        if ($request->hasFile('image')) {
            $uploadedFile = $request->file('image')->getRealPath();
            $upload = $this->cloudinary->uploadApi()->upload($uploadedFile, [
                'folder' => config('cloudinary_custom.upload_folder', 'funeral_uploads')
            ]);
            $data['image'] = $upload['secure_url'];
        }

        $packages = $this->database->getReference($this->tableName)->getValue() ?? [];
        $nextId = count($packages) > 0 ? max(array_keys($packages)) + 1 : 1;

        $this->database->getReference("{$this->tableName}/{$nextId}")->set($data);

        // Return a success response compatible with the frontend script
        return response()->json(['success' => true, 'message' => 'Package added successfully.']);
    }

    public function show($id)
    {
        $package = $this->database->getReference("{$this->tableName}/{$id}")->getValue();

        if (!$package) {
            return response()->json(['error' => 'Package not found'], 404);
        }

        $package['id'] = $id;
        return response()->json($package);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'status' => 'required|string|in:Active,Inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'services' => 'nullable|array',
            'description' => 'nullable|string|max:500',
        ]);

        $ref = $this->database->getReference("{$this->tableName}/{$id}");
        $existingPackage = $ref->getValue();
        if (!$existingPackage) {
            return response()->json(['success' => false, 'message' => 'Package not found.'], 404);
        }

        $data = $request->only(['name', 'price', 'status', 'description', 'services']);
        $data['description'] = $request->input('description', '');
        $data['services'] = $request->input('services', []);

        // Keep the old image if a new one isn't uploaded
        $data['image'] = $existingPackage['image'] ?? null;
        if ($request->hasFile('image')) {
            $uploadedFile = $request->file('image')->getRealPath();
            $upload = $this->cloudinary->uploadApi()->upload($uploadedFile, [
                'folder' => config('cloudinary_custom.upload_folder', 'funeral_uploads')
            ]);
            $data['image'] = $upload['secure_url'];
        }

        $ref->update($data);

        // Return a success response compatible with the frontend script
        return response()->json(['success' => true, 'message' => 'Package updated successfully.']);
    }

    public function destroy($id)
    {
        $packagesRef = $this->database->getReference($this->tableName);
        $all = $packagesRef->getValue() ?? [];

        if (!isset($all[$id])) {
            return response()->json(['success' => false, 'message' => 'Package not found.'], 404);
        }

        unset($all[$id]);

        // Re-index the array to prevent gaps, which Firebase can interpret as an object
        $reordered = array_values($all);

        // Set the new data. Note: This changes IDs. A better approach for production
        // would be to use Firebase's push keys or not re-index at all.
        // But to match your existing logic, we will re-index.
        $finalData = [];
        foreach ($reordered as $index => $pkg) {
            $finalData[$index + 1] = $pkg;
        }

        $packagesRef->set($finalData);

        // Return a success response compatible with the frontend script
        return response()->json(['success' => true, 'message' => 'Package deleted successfully.']);
    }
}

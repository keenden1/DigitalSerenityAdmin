<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Cloudinary\Cloudinary;
use Illuminate\Validation\ValidationException;
use Throwable;
use Illuminate\Support\Facades\Log;
use Cloudinary\Api;

class ServiceController extends Controller
{
    protected $database;
    protected $cloudinary;
    protected $tableName = 'services';

   public function __construct()
{
    $firebaseJson = config('firebase.credentials.file');
    $firebaseUrl  = config('firebase.database_url');

    $factory = (new Factory)
        ->withServiceAccount($firebaseJson)
        ->withDatabaseUri($firebaseUrl);

    $this->database = $factory->createDatabase();

    // THIS IS THE CORRECT AND FINAL VERSION.
    // It passes your entire config file directly to the SDK,
    // which is the intended way for it to work.
    $this->cloudinary = new Cloudinary(config('cloudinary'));
}

    /**
     * ===================================================================
     * INDEX METHOD
     * ===================================================================
     */
    public function index(Request $request)
    {
        $servicesCollection = collect($this->database->getReference($this->tableName)->getValue() ?? []);

        $preparedServices = $servicesCollection->map(function ($service, $id) {
            if (is_array($service) && isset($service['name'])) {
                $service['id'] = $id;
                return $service;
            }
            return null;
        })->filter();

        $searchQuery = $request->query('search');
        $statusQuery = $request->query('status');

        $statusFiltered = $preparedServices->when($statusQuery && $statusQuery !== 'all', function ($collection) use ($statusQuery) {
            return $collection->filter(function ($service) use ($statusQuery) {
                return isset($service['status']) && strcasecmp($service['status'], $statusQuery) === 0;
            });
        });

        $finalFiltered = $statusFiltered->when($searchQuery, function ($collection) use ($searchQuery) {
            return $collection->filter(function ($service) use ($searchQuery) {
                return isset($service['name']) && stripos($service['name'], $searchQuery) !== false;
            });
        });

        if ($request->ajax()) {
            return response()->json($finalFiltered->values());
        }

        return view('admin.services', ['services' => $finalFiltered]);
    }

    /**
     * ===================================================================
     * SHOW METHOD
     * ===================================================================
     */
    public function show($id)
    {
        $service = $this->database->getReference($this->tableName . '/' . $id)->getValue();
        if (!$service) {
            return response()->json(['success' => false, 'message' => 'Service not found.'], 404);
        }
        $service['id'] = $id;
        return response()->json($service);
    }
    
    /**
     * ===================================================================
     * store() METHOD
     * ===================================================================
     */
    public function store(Request $request)
    {
        try {
            // MODIFIED: Checks if the service name STARTS WITH 'Casket' (case-insensitive)
            $isCasketService = (stripos(trim($request->input('name')), 'Casket') === 0);

            $rules = [
                'name' => 'required|string|max:100',
                'price' => 'required|numeric|min:0',
                'status' => 'required|string|in:Active,Inactive',
                'description' => 'nullable|string|max:500',
            ];

            if ($isCasketService) {
                $rules['images'] = 'required|array|min:1';
                $rules['images.*'] = 'image|mimes:jpeg,png,jpg,webp|max:2048';
            } else {
                $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
            }

            $validatedData = $request->validate($rules);
            
            $data = [
                'name' => $validatedData['name'],
                'price' => $validatedData['price'],
                'status' => $validatedData['status'],
                'description' => $validatedData['description'] ?? '',
            ];

            if ($isCasketService) {
                $data['images'] = $this->uploadMultipleToCloudinary($request->file('images'));
            } elseif ($request->hasFile('image')) {
                $data['image'] = $this->uploadToCloudinary($request->file('image'));
            }

            $ref = $this->database->getReference($this->tableName);
            $currentServices = $ref->getValue() ?? [];
            $nextId = count($currentServices) > 0 ? max(array_keys($currentServices)) + 1 : 1;
            $this->database->getReference($this->tableName . '/' . $nextId)->set($data);
            
            return response()->json(['success' => true, 'message' => 'Service added successfully.']);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed.', 'errors' => $e->errors()], 422);
        } catch (Throwable $e) {
            Log::error('Service Store Failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to save service: ' . $e->getMessage()], 500);
        }
    }

    /**
     * ===================================================================
     * update() METHOD
     * ===================================================================
     */
    public function update(Request $request, $id)
    {
        try {
            $ref = $this->database->getReference($this->tableName . '/' . $id);
            $existingService = $ref->getValue();
            if (!$existingService) {
                return response()->json(['success' => false, 'message' => 'Service to update not found.'], 404);
            }

            // MODIFIED: Checks if the NEW service name STARTS WITH 'Casket'
            $isCasketService = (stripos(trim($request->input('name')), 'Casket') === 0);

            $rules = [
                'name' => 'required|string|max:100',
                'price' => 'required|numeric|min:0',
                'status' => 'required|string|in:Active,Inactive',
                'description' => 'nullable|string|max:500',
            ];

            if ($isCasketService) {
                $rules['images.*'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
            } else {
                $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048';
            }
            
            $request->validate($rules);

            $data = [
                'name' => $request->input('name'),
                'price' => $request->input('price'),
                'status' => $request->input('status'),
                'description' => $request->input('description', ''),
            ];
            
            if ($isCasketService) {
                $existingImages = $existingService['images'] ?? [];
                if ($request->hasFile('images')) {
                    $newImages = $this->uploadMultipleToCloudinary($request->file('images'));
                    $data['images'] = array_merge($existingImages, $newImages);
                } else {
                    $data['images'] = $existingImages;
                }
                // Unset the single image key in case the service type was changed
                unset($data['image']);
            } else {
                $data['image'] = $existingService['image'] ?? null;
                if ($request->hasFile('image')) {
                    $data['image'] = $this->uploadToCloudinary($request->file('image'));
                }
                // Unset the multiple images key in case the service type was changed
                unset($data['images']);
            }

            $ref->update($data);
            return response()->json(['success' => true, 'message' => 'Service updated successfully.']);

        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed.', 'errors' => $e->errors()], 422);
        } catch (Throwable $e) {
            Log::error('Service Update Failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update service: ' . $e->getMessage()], 500);
        }
    }

    /**
     * ===================================================================
     * destroy() METHOD
     * ===================================================================
     */
    public function destroy($id)
{
    try {
        $serviceRef = $this->database->getReference($this->tableName . '/' . $id);
        $serviceToDelete = $serviceRef->getValue();

        if (!$serviceToDelete) {
             return response()->json(['success' => false, 'message' => 'Service not found.'], 404);
        }

        // Check if the service is a Casket and has images
        if (isset($serviceToDelete['name']) && stripos($serviceToDelete['name'], 'Casket') === 0 && !empty($serviceToDelete['images'])) {
            
            // Get the list of image IDs to delete
            $publicIds = array_column($serviceToDelete['images'], 'id');

            if (!empty($publicIds)) {
                // ================================================================
                // THE FINAL FIX IS HERE
                // We will loop through the IDs and delete them one by one,
                // using the 'destroy' method that we know works.
                // ================================================================
                foreach ($publicIds as $publicId) {
                    $this->cloudinary->uploadApi()->destroy($publicId);
                }
                // ================================================================
            }
        }

        // Delete the record from Firebase
        $serviceRef->remove();

        return response()->json(['success' => true, 'message' => 'Service deleted successfully.']);

    } catch (Throwable $e) {
        Log::error('Service Destroy Failed: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Failed to delete service. A server error occurred.'], 500);
    }
}
    
    /**
     * ===================================================================
     * destroyCasketImage() METHOD
     * ===================================================================
     */
    public function destroyCasketImage($serviceId, $imageId)
    {
        try {
            $decodedImageId = urldecode($imageId);
            $serviceRef = $this->database->getReference("{$this->tableName}/{$serviceId}");
            $service = $serviceRef->getValue();

            if (!$service || empty($service['images'])) {
                return response()->json(['success' => false, 'message' => 'Service or images not found.'], 404);
            }

            $images = $service['images'];
            $imageFound = false;
            
            $updatedImages = array_filter($images, function($image) use ($decodedImageId, &$imageFound) {
                if (isset($image['id']) && $image['id'] === $decodedImageId) {
                    $imageFound = true;
                    return false;
                }
                return true;
            });

            if ($imageFound) {
                $this->cloudinary->uploadApi()->destroy($decodedImageId);
                
                $serviceRef->getChild('images')->set(array_values($updatedImages));

                return response()->json(['success' => true, 'message' => 'Image deleted successfully.']);
            }

            return response()->json(['success' => false, 'message' => 'Image ID not found in service.'], 404);
        } catch (Throwable $e) {
            Log::error("Casket Image Destroy Failed: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete image: ' . $e->getMessage()], 500);
        }
    }

    /**
     * ===================================================================
     * HELPER METHODS
     * ===================================================================
     */
   private function uploadToCloudinary($file): string
{
    $upload = $this->cloudinary->uploadApi()->upload($file->getRealPath(), [
        // Use the folder from your config file
        'folder' => config('cloudinary.upload_folder')
    ]);
    return $upload['secure_url'];
}

private function uploadMultipleToCloudinary(array $files): array
{
    $imagesData = [];
    foreach ($files as $file) {
        $upload = $this->cloudinary->uploadApi()->upload($file->getRealPath(), [
            // Use the folder from your config file
            'folder' => config('cloudinary.upload_folder')
        ]);
        $imagesData[] = [
            'id'  => $upload['public_id'],
            'url' => $upload['secure_url']
        ];
    }
    return $imagesData;
}
}
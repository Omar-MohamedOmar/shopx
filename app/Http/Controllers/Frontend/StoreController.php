<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\UpdateStoreProfileRequest;
use App\Models\Store;
use App\Services\AlertService;
use App\Traits\FileUploadTrait;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    use FileUploadTrait;
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $store = auth('web')->user()?->store;
        return view('vendor-dashboard.store-profile.index', compact('store'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStoreProfileRequest $request, string $id)
    {
        $data = [
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'short_description' => $request->short_description,
            'long_description' => $request->long_description
        ];

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->uploadFile($request->file('logo'), auth('web')->user()?->store?->logo);
        }

        if ($request->hasFile('banner')) {
            $data['banner'] = $this->uploadFile($request->file('banner'), auth('web')->user()?->store?->banner);
        }

        Store::updateOrCreate(
            ['seller_id' => auth('web')->id()],
            $data
        );

        AlertService::updated('store profile');

        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\CPU\Helpers;
use App\CPU\ImageManager;
use App\Http\Controllers\Controller;
use App\Model\Banner;
use App\Model\BannerVideo;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class BannerController extends Controller
{
    function list(Request $request)
    {
        $banner_types = [];
        if (theme_root_path() == 'default') {
            $banner_types = ["Main Banner", "Popup Banner", "Footer Banner","Main Section Banner"];
        }else if (theme_root_path() == 'theme_aster') {
            $banner_types = ["Main Banner", "Popup Banner", "Footer Banner","Main Section Banner","Header Banner","Sidebar Banner", "Top Side Banner"];
        }if (theme_root_path() == 'theme_fashion') {
            $banner_types = ["Main Banner", "Popup Banner", "Promo Banner Left", "Promo Banner Middle Top", "Promo Banner Middle Bottom", "Promo Banner Right", "Promo Banner Bottom"];
        }

        $query_param = [];
        $search = $request['search'];
        if ($request->has('search')) {
            $key = explode(' ', $request['search']);
            $banners = Banner::where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->Where('banner_type', 'like', "%{$value}%");
                }
            })->orderBy('id', 'desc');
            $query_param = ['search' => $request['search']];
        } else {
            $banners = Banner::orderBy('id', 'desc');
        }
        $banners = $banners->where('theme',theme_root_path())->whereIn('banner_type', $banner_types)->paginate(Helpers::pagination_limit())->appends($query_param);
        return view('admin-views.banner.view', compact('banners', 'search'));
    }

    public function bannervideolist(Request $request)
    {
        $query_param = [];
        $search = $request['search'];
        if ($request->has('search')) {
            $key = explode(' ', $request['search']);
            $bannervideo = BannerVideo::where(function ($q) use ($key) {
                foreach ($key as $value) {
                    $q->Where('video_type', 'like', "%{$value}%");
                }
            })->orderBy('id', 'desc');
            $query_param = ['search' => $request['search']];
        } else {
            $bannervideo = BannerVideo::orderBy('id', 'desc');
        }
        $bannervideo = $bannervideo->paginate(Helpers::pagination_limit())->appends($query_param);
        
        return view('admin-views.bannervideo.viewbannervideo', compact('bannervideo', 'search'));
    }

    public function videosave(Request $request)
    {
        

        // Define validation rules
            $rules = [
                'video_type' => 'required|string',
                'url' => 'nullable|url',
                'video_file' => 'nullable|mimes:mp4,avi,mov,mkv,webm|max:50000',
                // Ensure either url or video_file is present, but not necessarily both
                'url' => 'required_without:video_file|nullable|url',
                'video_file' => 'required_without:url|nullable|mimes:mp4,avi,mov,mkv,webm|max:50000',
            ];

            try {
                // Validate the request
                $validatedData = $request->validate($rules);
                if($request->video_type == 'homepage_video')
                {
                    if ($request->hasFile('video_file')) {
                        $videoFile = $request->file('video_file');
                        $filename = Str::random(40) . '.' . $videoFile->getClientOriginalExtension();
                        $path = $videoFile->storeAs('banner', $filename, 'public');
                        // Store $path in the database or handle further


                            $bannervideo = new BannerVideo;
                            $bannervideo->video_type = $request->input('video_type');
                            $bannervideo->homepage_type = $request->input('homepage_type');
                            $bannervideo->published = $request->input('published', 0);
                            $bannervideo->video = $path;
                            $bannervideo->save();


                        Toastr::success('Video Added Successfully');
                        return back();
                    } else {
                        $url = $request->input('url');
                        
                        $bannervideo = new BannerVideo;
                            $bannervideo->video_type = $request->input('video_type');
                            $bannervideo->homepage_type = $request->input('homepage_type');
                            $bannervideo->published = $request->input('published', 0);
                            $bannervideo->url = $request->input('url');
                            $bannervideo->save();
                        Toastr::success('Video Added Successfully');
                        return back();
                    }
                } else {
                    if ($request->hasFile('video_file')) {
                        $videoFile = $request->file('video_file');
                        $filename = Str::random(40) . '.' . $videoFile->getClientOriginalExtension();
                        $path = $videoFile->storeAs('banner', $filename, 'public');
                        // Store $path in the database or handle further


                        $bannervideo = new BannerVideo;
                            $bannervideo->video_type = $request->input('video_type');
                            $bannervideo->published = $request->input('published', 0);
                            $bannervideo->resource_type = $request->input('resource_type');
                            $bannervideo->resource_id = $request[$request->resource_type . '_id'];
                            $bannervideo->video = $path;
                            $bannervideo->save();

                        Toastr::success('Video Added Successfully');
                        return back();
                    } else {
                        $url = $request->input('url');
                        

                            $bannervideo = new BannerVideo;
                            $bannervideo->video_type = $request->input('video_type');
                            $bannervideo->published = $request->input('published', 0);
                            $bannervideo->resource_type = $request->input('resource_type');
                            $bannervideo->resource_id = $request[$request->resource_type . '_id'];
                            $bannervideo->url = $request->input('url');
                            $bannervideo->save();
                        Toastr::success('Video Added Successfully');
                        return back();
                    }
                }
                

                Toastr::success('Video Added Successfully');
                return back();
            } catch (ValidationException $e) {
                // Handle validation exception
                return redirect()->back()->withErrors($e->errors())->withInput();
            }

        
    }

    public function store(Request $request)
    {
        $request->validate([
            'url' => 'required',
            'image' => 'required',
        ], [
            'url.required' => 'url is required!',
            'image.required' => 'Image is required!',

        ]);

        $banner = new Banner;
        $banner->banner_type = $request->banner_type;
        $banner->resource_type = $request->resource_type;
        $banner->resource_id = $request[$request->resource_type . '_id'];
        $banner->title = $request->title;
        $banner->theme = theme_root_path();
        $banner->sub_title = $request->sub_title;
        $banner->button_text = $request->button_text;
        $banner->background_color = $request->background_color;
        $banner->url = $request->url;
        $banner->photo = ImageManager::upload('banner/', 'webp', $request->file('image'));
        $banner->save();
        Toastr::success(translate('banner_added_successfully'));
        return back();
    }

    public function status(Request $request)
    {
        if ($request->ajax()) {
            $banner = Banner::find($request->id);
            $banner->published = $request->status ?? 0;
            $banner->save();
            $data = $request->status ?? 0;
            return response()->json($data);
        }
    }

    public function videostatus(Request $request)
    {
        if ($request->ajax()) {
            $banner = BannerVideo::find($request->id);
            $banner->published = $request->status ?? 0;
            $banner->save();
            $data = $request->status ?? 0;
            return response()->json($data);
        }
    }

    public function edit($id)
    {
        $banner = Banner::where('id', $id)->first();
        return view('admin-views.banner.edit', compact('banner'));
    }

    public function videoedit($id)
    {
        
        $bannervideo = BannerVideo::where('id', $id)->first();
        return view('admin-views.bannervideo.videoedit', compact('bannervideo'));
    }

    public function videoupdate(Request $request)
    {
        // Define validation rules
         $rules = [
                'video_type' => 'required|string',
                'url' => 'nullable|url',
                'video_file' => 'nullable|mimes:mp4,avi,mov,mkv,webm|max:50000',
                // Ensure either url or video_file is present, but not necessarily both
                // 'url' => 'required_without:video_file|nullable|url',
                // 'video_file' => 'required_without:url|nullable|mimes:mp4,avi,mov,mkv,webm|max:50000',
            ];

       // try {
                // Validate the request
                $validatedData = $request->validate($rules);

                // Retrieve the existing video record
                $bannervideo = BannerVideo::findOrFail($request->id);

                if($request->video_type == 'homepage_video')
                {
                    // Check if a new file is uploaded
                        if ($request->hasFile('video_file')) {
                            // Remove old file if it exists
                            if ($bannervideo->video && \Storage::exists('public/' . $bannervideo->video)) {
                                \Storage::delete('public/' . $bannervideo->video);
                            }

                            // Process the new file
                            $videoFile = $request->file('video_file');
                            $filename = Str::random(40) . '.' . $videoFile->getClientOriginalExtension();
                            $path = $videoFile->storeAs('banner', $filename, 'public');
                            $bannervideo->video = $path;
                            $bannervideo->video_type = $request->input('video_type');
                            $bannervideo->homepage_type = $request->input('homepage_type');
                            $bannervideo->published = $request->input('published', 0);
                            $bannervideo->video = $path;
                            $bannervideo->save();


                            Toastr::success('Video Updated Successfully');
                            return back();
                        } else if ($request->has('url')) {
                            // Update URL if provided
                            $bannervideo->video_type = $request->input('video_type');
                            $bannervideo->homepage_type = $request->input('homepage_type');
                            $bannervideo->published = $request->input('published', 0);
                            $bannervideo->url = $request->input('url');
                            $bannervideo->save();
                            Toastr::success('Video Updated Successfully');
                            return back();
                        }

                        
                } else {
                            // Check if a new file is uploaded
                        if ($request->hasFile('video_file')) {
                            // Remove old file if it exists
                            if ($bannervideo->video && \Storage::exists('public/' . $bannervideo->video)) {
                                \Storage::delete('public/' . $bannervideo->video);
                            }

                            // Process the new file
                            $videoFile = $request->file('video_file');
                            $filename = Str::random(40) . '.' . $videoFile->getClientOriginalExtension();
                            $path = $videoFile->storeAs('banner', $filename, 'public');
                            
                            $bannervideo->video_type = $request->input('video_type');
                            $bannervideo->published = $request->input('published', 0);
                            $bannervideo->resource_type = $request->input('resource_type');
                            $bannervideo->resource_id = $request[$request->resource_type . '_id'];
                            $bannervideo->video = $path;
                            $bannervideo->save();

                            Toastr::success('Video Updated Successfully');
                            return back();
                        } else if ($request->has('url')) {
                            // Update URL if provided
                            $bannervideo->video_type = $request->input('video_type');
                            $bannervideo->published = $request->input('published', 0);
                            $bannervideo->resource_type = $request->input('resource_type');
                            $bannervideo->resource_id = $request[$request->resource_type . '_id'];
                            $bannervideo->url = $request->input('url');
                            $bannervideo->save();
                            Toastr::success('Video Updated Successfully');
                            return back();
                        }

                        
                        
                }

                

              
        // } catch (\Exception $e) {
        //     // Handle other exceptions
        //     Toastr::error('An error occurred while updating the video.');
        //     return back()->withInput();
        // }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'url' => 'required',
        ], [
            'url.required' => 'url is required!',
        ]);

        $banner = Banner::find($id);
        $banner->banner_type = $request->banner_type;
        $banner->resource_type = $request->resource_type;
        $banner->resource_id = $request[$request->resource_type . '_id'];
        $banner->title = $request->title;
        $banner->sub_title = $request->sub_title;
        $banner->button_text = $request->button_text;
        $banner->background_color = $request->background_color;
        $banner->url = $request->url;
        if ($request->file('image')) {
            $banner->photo = ImageManager::update('banner/', $banner['photo'], 'webp', $request->file('image'));
        }
        $banner->save();

        Toastr::success(translate('banner_updated_successfully'));
        return back();
    }

    public function delete(Request $request)
    {
        $br = Banner::find($request->id);
        ImageManager::delete('/banner/' . $br['photo']);
        Banner::where('id', $request->id)->delete();
        return response()->json();
    }

    public function videodelete(Request $request)
    {
        $br = BannerVideo::find($request->id);
        ImageManager::delete('/banner/' . $br['video']);
        BannerVideo::where('id', $request->id)->delete();
        return response()->json();
    }
}

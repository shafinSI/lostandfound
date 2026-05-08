@extends('layouts.app')
@section('title', 'Make report')
@section('content')
<!-- ===== Main Content Start ===== -->
<main>
    <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">

      <!-- ====== Forms Section Start -->
      <div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
        <div class="flex flex-wrap items-center">
          <div class="w-full border-stroke dark:border-strokedark">
            <div class="w-full p-4 sm:p-12.5 xl:p-17.5">
                @php
                    $route = Route::currentRouteName();
                    $data = isset($lostItem) ? $lostItem : $foundItem;
                @endphp
              <h2 class="mb-9 text-2xl font-bold text-black dark:text-white sm:text-title-xl2">
                Edit {{explode(".",$route)[0]." "}}Report
              </h2>

              <form enctype="multipart/form-data" action="{{ $route == "found.edit" ? route('found.update', $data->id) : route('lost.update', $data->id)}}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white">Title</label>
                    <input name="title" type="text" placeholder="Enter lost item name" value="{{$data->title}}"
                        class="w-full rounded-lg border border-stroke bg-transparent py-4 pl-6 pr-10 outline-none focus:border-primary focus-visible:shadow-none dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary" />

                    @error('title')
                        <span class="mt-6">
                            <p class="text-danger text-xs">{{ $message }}</p>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white">Description</label>
                    <textarea name="description" placeholder="Describe about the lost product"
                    class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary"
                    >{{$data->description}}</textarea>

                    @error('description')
                        <span class="mt-6">
                            <p class="text-danger text-xs">{{ $message }}</p>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white">Location</label>
                    <input name="location" type="text" placeholder="Enter the location" value="{{$data->location}}"
                        class="w-full rounded-lg border border-stroke bg-transparent py-4 pl-6 pr-10 outline-none focus:border-primary focus-visible:shadow-none dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary" />

                    @error('location')
                        <span class="mt-6">
                            <p class="text-danger text-xs">{{ $message }}</p>
                        </span>
                    @enderror
                </div>

                @if($data->image)
                    <div class="w-full mb-4">
                        <div class="w-20 h-20">
                            <img src="{{url($data->image)}}" class="rounded-sm" />
                        </div>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white">
                        Attach file
                    </label>
                    <input type="file" name="image" accept="image/*"
                        class="w-full cursor-pointer rounded-lg border-[1.5px] border-stroke bg-transparent font-medium outline-none transition file:mr-5 file:border-collapse file:cursor-pointer file:border-0 file:border-r file:border-solid file:border-stroke file:bg-whiter dark:file:bg-white/30 dark:file:text-white file:py-3 file:px-5 file:hover:bg-primary file:hover:bg-opacity-10 focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:file:border-form-strokedark dark:focus:border-primary" />

                    @error('image')
                        <span class="mt-6">
                            <p class="text-danger text-xs">{{ $message }}</p>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="mb-2.5 block font-medium text-black dark:text-white">Active</label>
                    <select name="is_active"
                    class="w-full rounded-lg border-[1.5px] border-stroke bg-transparent py-3 px-5 font-medium outline-none transition focus:border-primary active:border-primary disabled:cursor-default disabled:bg-whiter dark:border-form-strokedark dark:bg-form-input dark:focus:border-primary"
                    >
                        <option value="1" {{$data->is_active == 1 ? "selected" : ""}}>Yes</option>
                        <option value="0" {{$data->is_active == 0 ? "selected" : ""}}>No</option>
                    </select>

                    @error('is_active')
                        <span class="mt-6">
                            <p class="text-danger text-xs">{{ $message }}</p>
                        </span>
                    @enderror
                </div>

                <div class="mb-5">
                  <input type="submit" value="Submit"
                    class="w-full cursor-pointer rounded-lg border border-primary bg-primary p-4 font-medium text-white transition hover:bg-opacity-90" />
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <!-- ====== Forms Section End -->
    </div>
  </main>
@endsection

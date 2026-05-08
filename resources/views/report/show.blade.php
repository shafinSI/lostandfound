@extends('layouts.app')
@section('title', "Sign in")
@section('content')
<main>
    <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
        <!-- ====== Forms Section Start -->
        <div class="rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
            <div class="flex flex-wrap items-center">
                <div class="flex flex-col py-4 px-10">
                    <div class="flex flex-row justify-start items-center">
                        <span class="h-6 w-6 rounded-full overflow-hidden">
                            <img src="{{url('images/user/user-01.png')}}" alt="User" />
                        </span>
                        <p class="text-xl ml-4">{{$item->u_name}}</p>
                    </div>
                    <h2 class="text-xl mt-4">{{$item->title}}</h2>
                    <p class="text-md mt-2">{{$item->description}}</p>
                    <div class="mt-4">
                        <img src="{{url($item->image)}}" alt="Item" class="w-full h-full object-cover rounded-md" />
                    </div>
                    <p class="text-md mt-4">Contact: {{$item->u_phone}}</p>
                    <div class="flex flex-row justify-between mt-6">
                        <p class="text-md">{{$item->location}}</p>
                        <p class="text-md">{{date('h:i:s A, d F Y', strtotime($item->created_at))}}</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- ====== Forms Section End -->
    </div>
</main>
@endsection

@extends('layouts.app')
@section('title', "Home")
@section('content')
<main>
    <div class="mx-auto max-w-screen-2xl p-4 md:p-6 2xl:p-10">
        <div class="flex flex-row ">
            <div class="w-full flex flex-col h-screen overflow-y-auto no-scrollbar">
                @if(isset($lost))
                <div class="w-full">
                    <div class="mb-4">
                        <h2 class="text-2xl font-bold">Lost Items</h2>
                    </div>
                    <div class="w-full grid grid-cols-3 gap-3 mr-4">
                        @foreach($lost as $item)
                        <div class="w-full rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                            <div class="flex flex-col py-4 px-10">
                                <div class="flex flex-row justify-start items-center">
                                    <span class="h-6 w-6 rounded-full overflow-hidden">
                                        <img src="{{url('images/user/user-01.png')}}" alt="User" />
                                    </span>
                                    <p class="text-md ml-4">{{$item->u_name}}</p>
                                    <span class="text-xs text-white rounded-sm {{$item->is_active == 1 ? "bg-primary" : "bg-danger"}} px-2 py-1 ml-4">
                                    {{$item->is_active == 1 ? "Active" : "Inactive"}}
                                    </span>
                                </div>
                                <h2 class="text-md mt-4">{{$item->title}}</h2>
                                <p class="text-xs mt-2">{{$item->description}}</p>
                                <div class="mt-4">
                                    <img src="{{url($item->image)}}" alt="Item" class="w-full h-[15rem] object-contain rounded-md" />
                                </div>
                                <p class="text-md mt-4">Contact: {{$item->u_phone}}</p>
                                <div class="flex flex-row justify-between mt-6">
                                    <p class="text-xs">{{$item->location}}</p>
                                    <p class="text-xs">{{date('h:i:s A, d F Y', strtotime($item->created_at))}}</p>
                                </div>
                                <div class="flex flex-row gap-4 justify-between items-center">
                                    <a href="{{route('lost.edit', $item->id)}}"
                                    class="w-full mt-4 text-nowrap text-xs inline-flex items-center justify-center gap-2.5 rounded-full bg-primary py-2 px-6 text-center font-medium text-white hover:bg-opacity-90 lg:px-6 xl:px-6"
                                    >Edit</a>
                                    <a href="{{route('lost.delete', $item->id)}}"
                                        class="w-full mt-4 text-nowrap text-xs inline-flex items-center justify-center gap-2.5 rounded-full bg-danger py-2 px-6 text-center font-medium text-white hover:bg-opacity-90 lg:px-6 xl:px-6"
                                        >Delete</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @if(isset($found))
                <div class="w-full mt-10">
                    <div class="mb-4">
                        <h2 class="text-2xl font-bold">Found Items</h2>
                    </div>
                    <div class="w-full grid grid-cols-3 gap-3 mr-4">
                        @foreach($found as $item)
                        <div class="w-full rounded-sm border border-stroke bg-white shadow-default dark:border-strokedark dark:bg-boxdark">
                            <div class="flex flex-col py-4 px-10">
                                <div class="flex flex-row justify-start items-center">
                                    <span class="h-6 w-6 rounded-full overflow-hidden">
                                        <img src="{{url('images/user/user-01.png')}}" alt="User" />
                                    </span>
                                    <p class="text-md ml-4">{{$item->u_name}}</p>
                                    <span class="text-xs text-white rounded-sm {{$item->is_active == 1 ? "bg-primary" : "bg-danger"}} px-2 py-1 ml-4">
                                    {{$item->is_active == 1 ? "Active" : "Inactive"}}
                                    </span>
                                </div>
                                <h2 class="text-md mt-4">{{$item->title}}</h2>
                                <p class="text-xs mt-2">{{$item->description}}</p>
                                <div class="mt-4">
                                    <img src="{{url($item->image)}}" alt="Item" class="w-full h-[15rem] object-contain rounded-md" />
                                </div>
                                <p class="text-md mt-4">Contact: {{$item->u_phone}}</p>
                                <div class="flex flex-row justify-between mt-6">
                                    <p class="text-xs">{{$item->location}}</p>
                                    <p class="text-xs">{{date('h:i:s A, d F Y', strtotime($item->created_at))}}</p>
                                </div>
                                <div class="flex flex-row gap-4 justify-between items-center">
                                    <a href="{{route('found.edit', $item->id)}}"
                                    class="w-full mt-4 text-nowrap text-xs inline-flex items-center justify-center gap-2.5 rounded-full bg-primary py-2 px-6 text-center font-medium text-white hover:bg-opacity-90 lg:px-6 xl:px-6"
                                    >Edit</a>
                                    <a href="{{route('found.delete', $item->id)}}"
                                        class="w-full mt-4 text-nowrap text-xs inline-flex items-center justify-center gap-2.5 rounded-full bg-danger py-2 px-6 text-center font-medium text-white hover:bg-opacity-90 lg:px-6 xl:px-6"
                                        >Delete</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            @include('partials.navmenu')
        </div>
    </div>
</main>
@endsection

@extends('layouts.app')

@section('content')
    <main class="flex-1 p-6">
        <div class="text-center py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <a href="{{ route('faculty.appraisal') }}">
                    <div
                        class="relative group cursor-pointer bg-white rounded-2xl shadow-lg border-2 border-transparent hover:border-green-200 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        <div class="p-8">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-2xl mb-6 group-hover:bg-green-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-file-text h-8 w-8 text-green-600">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                    <path d="M10 9H8"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Appraisal System</h3>
                            <p class="text-green-600 font-medium mb-4">Complete your annual evaluation</p>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">Fill out your comprehensive faculty
                                appraisal
                                form with all required sections</p>
                            <div class="flex items-center justify-between"><span class="text-green-600 font-medium">Get
                                    Started</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-chevron-right h-5 w-5 text-green-600 group-hover:translate-x-1 transition-transform">
                                    <path d="m9 18 6-6-6-6"></path>
                                </svg></div>
                        </div>
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-100 to-transparent rounded-2xl opacity-50">
                        </div>
                    </div>
                </a>
                <a href="{{ route('faculty.incentive_frameworks') }}">
                    <div
                        class="relative group cursor-pointer bg-white rounded-2xl shadow-lg border-2 border-transparent hover:border-purple-200 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        <div class="p-8">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-purple-100 rounded-2xl mb-6 group-hover:bg-purple-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-dollar-sign h-8 w-8 text-purple-600">
                                    <line x1="12" x2="12" y1="2" y2="22"></line>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Incentive Framework</h3>
                            <p class="text-purple-600 font-medium mb-4">Track and apply for incentives</p>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">Apply for various incentives as per BNU
                                Faculty Incentive Framework 2024-25</p>
                            <div class="flex items-center justify-between"><span class="text-purple-600 font-medium">Get
                                    Started</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-chevron-right h-5 w-5 text-purple-600 group-hover:translate-x-1 transition-transform">
                                    <path d="m9 18 6-6-6-6"></path>
                                </svg></div>
                        </div>
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-100 to-transparent rounded-2xl opacity-50">
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </main>
@endsection

@extends('layouts.app')

@section('content')
    <main class="flex-1 p-6">
        <div class="space-y-8">
            <div class="text-center py-12 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl text-white">
                <h1 class="text-4xl font-bold mb-4">Welcome, Prof. Dr. Ahmad Hassan</h1>
                <p class="text-xl text-blue-100 mb-2">Dean</p>
                <p class="text-lg text-blue-200">School of Engineering</p>
                <div class="mt-6 flex items-center justify-center space-x-6">
                    <div class="text-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-calendar h-8 w-8 mx-auto mb-2">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                        </svg>
                        <p class="text-sm">Academic Year</p>
                        <p class="font-bold">2024-25</p>
                    </div>
                    <div class="text-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-award h-8 w-8 mx-auto mb-2">
                            <circle cx="12" cy="8" r="6"></circle>
                            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                        </svg>
                        <p class="text-sm">Your Role</p>
                        <p class="font-bold capitalize">dean</p>
                    </div>
                    <div class="text-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-trending-up h-8 w-8 mx-auto mb-2">
                            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                            <polyline points="16 7 22 7 22 13"></polyline>
                        </svg>
                        <p class="text-sm">Status</p>
                        <p class="font-bold">Active</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <a href="{{ route('dean.future_goals') }}">
                    <div
                        class="relative group cursor-pointer bg-white rounded-2xl shadow-lg border-2 border-transparent hover:border-blue-200 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        <div class="p-8">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-2xl mb-6 group-hover:bg-blue-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-target h-8 w-8 text-blue-600">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <circle cx="12" cy="12" r="6"></circle>
                                    <circle cx="12" cy="12" r="2"></circle>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">Future Goals &amp; KPIs</h3>
                            <p class="text-blue-600 font-medium mb-4">Set objectives for next academic year</p>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">Define your key performance indicators and
                                goals for the upcoming academic year</p>
                            <div class="flex items-center justify-between"><span class="text-blue-600 font-medium">Get
                                    Started</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-chevron-right h-5 w-5 text-blue-600 group-hover:translate-x-1 transition-transform">
                                    <path d="m9 18 6-6-6-6"></path>
                                </svg></div>
                        </div>
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-100 to-transparent rounded-2xl opacity-50">
                        </div>
                    </div>
                </a>
                <a href="{{ route('dean.appraisal') }}">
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
                <a href="{{ route('dean.incentive_frameworks') }}">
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
                <a href="{{ route('dean.incentive_applications') }}">
                    <div
                        class="relative group cursor-pointer bg-white rounded-2xl shadow-lg border-2 border-transparent hover:border-emerald-200 transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                        <div class="p-8">
                            <div
                                class="inline-flex items-center justify-center w-16 h-16 bg-emerald-100 rounded-2xl mb-6 group-hover:bg-emerald-200 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-award h-8 w-8 text-emerald-600">
                                    <circle cx="12" cy="8" r="6"></circle>
                                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-3">My Incentive Applications</h3>
                            <p class="text-emerald-600 font-medium mb-4">Track your submitted applications</p>
                            <p class="text-gray-600 text-sm leading-relaxed mb-6">View status and track progress of all
                                your
                                incentive applications</p>
                            <div class="flex items-center justify-between"><span class="text-emerald-600 font-medium">Get
                                    Started</span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-chevron-right h-5 w-5 text-emerald-600 group-hover:translate-x-1 transition-transform">
                                    <path d="m9 18 6-6-6-6"></path>
                                </svg></div>
                        </div>
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-100 to-transparent rounded-2xl opacity-50">
                        </div>
                    </div>
                </a>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Quick Overview</h2>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                    <div class="text-center p-6 bg-blue-50 rounded-xl"><svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-target h-8 w-8 text-blue-600 mx-auto mb-3">
                            <circle cx="12" cy="12" r="10"></circle>
                            <circle cx="12" cy="12" r="6"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                        </svg>
                        <p class="text-2xl font-bold text-blue-600">5</p>
                        <p class="text-sm text-blue-700">Goals Set</p>
                    </div>
                    <div class="text-center p-6 bg-green-50 rounded-xl"><svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-file-text h-8 w-8 text-green-600 mx-auto mb-3">
                            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                            <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                            <path d="M10 9H8"></path>
                            <path d="M16 13H8"></path>
                            <path d="M16 17H8"></path>
                        </svg>
                        <p class="text-2xl font-bold text-green-600">75%</p>
                        <p class="text-sm text-green-700">Appraisal Complete</p>
                    </div>
                    <div class="text-center p-6 bg-purple-50 rounded-xl"><svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-dollar-sign h-8 w-8 text-purple-600 mx-auto mb-3">
                            <line x1="12" x2="12" y1="2" y2="22"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg>
                        <p class="text-2xl font-bold text-purple-600">3</p>
                        <p class="text-sm text-purple-700">Incentives Applied</p>
                    </div>
                    <div class="text-center p-6 bg-emerald-50 rounded-xl"><svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-award h-8 w-8 text-emerald-600 mx-auto mb-3">
                            <circle cx="12" cy="8" r="6"></circle>
                            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                        </svg>
                        <p class="text-2xl font-bold text-emerald-600">PKR 130K</p>
                        <p class="text-sm text-emerald-700">Incentives Received</p>
                    </div>
                    <div class="text-center p-6 bg-orange-50 rounded-xl"><svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-award h-8 w-8 text-orange-600 mx-auto mb-3">
                            <circle cx="12" cy="8" r="6"></circle>
                            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                        </svg>
                        <p class="text-2xl font-bold text-orange-600">85%</p>
                        <p class="text-sm text-orange-700">Overall Progress</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Recent Activity</h2>
                <div class="space-y-4">
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                        <div class="p-2 bg-blue-100 rounded-lg mr-4"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-target h-5 w-5 text-blue-600">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="6"></circle>
                                <circle cx="12" cy="12" r="2"></circle>
                            </svg></div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">Updated Future Goals</p>
                            <p class="text-sm text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                        <div class="p-2 bg-green-100 rounded-lg mr-4"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-book-open h-5 w-5 text-green-600">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg></div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">Completed Teaching Section</p>
                            <p class="text-sm text-gray-500">1 day ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                        <div class="p-2 bg-purple-100 rounded-lg mr-4"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-award h-5 w-5 text-purple-600">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg></div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">Applied for Publication Incentive</p>
                            <p class="text-sm text-gray-500">3 days ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                        <div class="p-2 bg-orange-100 rounded-lg mr-4"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-award h-5 w-5 text-orange-600">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg></div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">Submitted Research Paper</p>
                            <p class="text-sm text-gray-500">1 week ago</p>
                        </div>
                    </div>
                    <div class="flex items-center p-4 bg-gray-50 rounded-xl">
                        <div class="p-2 bg-emerald-100 rounded-lg mr-4"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-dollar-sign h-5 w-5 text-emerald-600">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg></div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-900">Received Patent Incentive Payment</p>
                            <p class="text-sm text-gray-500">2 weeks ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

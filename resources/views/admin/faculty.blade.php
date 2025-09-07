@extends('layouts.app')

@section('content')
    <main class="flex-1 p-6">
        <div>
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Human Resources Dashboard</h1>
                <p class="text-gray-600">Comprehensive faculty performance management, grade assignment, and university-wide
                    analysis</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
                <div class="flex space-x-2 overflow-x-auto" id="tabs-2">
                    <button data-tab="university-overview"
                        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-blue-600 text-white">
                        University Overview
                    </button>
                    <button data-tab="schools-analysis"
                        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
                        Schools Analysis
                    </button>
                    <button data-tab="departments"
                        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
                        Departments
                    </button>
                    <button data-tab="appraisal-management"
                        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
                        Appraisal Management
                    </button>
                    <button data-tab="faculty-management"
                        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
                        Faculty Management
                    </button>
                </div>

            </div>

            {{-- university overview content --}}
            <div class="tab-content space-y-8" id="university-overview">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-blue-100 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-users h-6 w-6 text-blue-600">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="9" cy="7" r="4"></circle>
                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                </svg></div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Faculty</p>
                                <p class="text-2xl font-bold text-gray-900">145</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-green-100 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-check-circle h-6 w-6 text-green-600">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                    <path d="m9 11 3 3L22 4"></path>
                                </svg></div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Completed Appraisals</p>
                                <p class="text-2xl font-bold text-gray-900">132</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-purple-100 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-award h-6 w-6 text-purple-600">
                                    <circle cx="12" cy="8" r="6"></circle>
                                    <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                </svg></div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Average Score</p>
                                <p class="text-2xl font-bold text-gray-900">82.4%</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center">
                            <div class="p-3 bg-orange-100 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-trending-up h-6 w-6 text-orange-600">
                                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                    <polyline points="16 7 22 7 22 13"></polyline>
                                </svg></div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pending HR Review</p>
                                <p class="text-2xl font-bold text-gray-900">1</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">University-wide Grade Distribution</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-green-100 text-green-800">
                                <span class="font-bold text-lg">A+</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">15</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">11%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-green-100 text-green-700">
                                <span class="font-bold text-lg">A</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">28</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">21%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-blue-100 text-blue-800">
                                <span class="font-bold text-lg">B+</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">35</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">27%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-blue-100 text-blue-700">
                                <span class="font-bold text-lg">B</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">32</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">24%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-yellow-100 text-yellow-800">
                                <span class="font-bold text-lg">C+</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">18</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">14%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-yellow-100 text-yellow-700">
                                <span class="font-bold text-lg">C</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">4</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">3%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-red-100 text-red-800">
                                <span class="font-bold text-lg">D</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">0</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">0%</p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
                        <h3 class="text-lg font-semibold mb-4">Performance Excellence</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between"><span>Excellent Performers (A+, A)</span><span
                                    class="font-bold">43</span></div>
                            <div class="flex justify-between"><span>Good Performers (B+, B)</span><span
                                    class="font-bold">67</span></div>
                            <div class="flex justify-between"><span>Average Performers (C+, C)</span><span
                                    class="font-bold">22</span></div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                        <h3 class="text-lg font-semibold mb-4">Completion Status</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-blue-100">Completion Rate</p>
                                <p class="text-3xl font-bold">91%</p>
                            </div>
                            <div class="flex justify-between"><span>Completed</span><span class="font-bold">132</span>
                            </div>
                            <div class="flex justify-between"><span>Pending</span><span class="font-bold">13</span></div>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                        <h3 class="text-lg font-semibold mb-4">HR Actions Required</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-purple-100">Pending HR Review</p>
                                <p class="text-3xl font-bold">1</p>
                            </div>
                            <div>
                                <p class="text-purple-100">Grade Modifications</p>
                                <p class="text-xl font-bold">2</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- school analysis content --}}
            <div class="tab-content space-y-6 hidden" id="schools-analysis">
                <h3 class="text-xl font-semibold text-gray-900">School-wise Performance Analysis</h3>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                <rect width="16" height="20" x="4" y="2" rx="2" ry="2"></rect>
                                <path d="M9 22v-4h6v4"></path>
                                <path d="M8 6h.01"></path>
                                <path d="M16 6h.01"></path>
                                <path d="M12 6h.01"></path>
                                <path d="M12 10h.01"></path>
                                <path d="M12 14h.01"></path>
                                <path d="M16 10h.01"></path>
                                <path d="M16 14h.01"></path>
                                <path d="M8 10h.01"></path>
                                <path d="M8 14h.01"></path>
                            </svg>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">School of Computer Science</h4>
                                <p class="text-sm text-gray-600">Dean: Prof. Dr. Ahmad Hassan</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Completion Rate</p>
                            <p class="text-2xl font-bold text-blue-600">91%</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-2xl font-bold text-blue-600">35</p>
                            <p class="text-sm text-blue-700">Total Faculty</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-2xl font-bold text-green-600">32</p>
                            <p class="text-sm text-green-700">Completed</p>
                        </div>
                        <div class="text-center p-4 bg-yellow-50 rounded-lg">
                            <p class="text-2xl font-bold text-yellow-600">3</p>
                            <p class="text-sm text-yellow-700">Pending</p>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-lg">
                            <p class="text-2xl font-bold text-purple-600">87.2%</p>
                            <p class="text-sm text-purple-700">Average Score</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded-lg">
                            <p class="text-2xl font-bold text-orange-600">13</p>
                            <p class="text-sm text-orange-700">Excellent (A+/A)</p>
                        </div>
                    </div>
                    <div>
                        <h5 class="font-medium text-gray-900 mb-3">Grade Distribution</h5>
                        <div class="grid grid-cols-7 gap-2">
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">A+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">5</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-700">A</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">8</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">B+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">12</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-700">B</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">6</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">1</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-700">C</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800">D</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                <rect width="16" height="20" x="4" y="2" rx="2" ry="2"></rect>
                                <path d="M9 22v-4h6v4"></path>
                                <path d="M8 6h.01"></path>
                                <path d="M16 6h.01"></path>
                                <path d="M12 6h.01"></path>
                                <path d="M12 10h.01"></path>
                                <path d="M12 14h.01"></path>
                                <path d="M16 10h.01"></path>
                                <path d="M16 14h.01"></path>
                                <path d="M8 10h.01"></path>
                                <path d="M8 14h.01"></path>
                            </svg>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">School of Business</h4>
                                <p class="text-sm text-gray-600">Dean: Prof. Dr. Sarah Khan</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Completion Rate</p>
                            <p class="text-2xl font-bold text-blue-600">95%</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-2xl font-bold text-blue-600">40</p>
                            <p class="text-sm text-blue-700">Total Faculty</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-2xl font-bold text-green-600">38</p>
                            <p class="text-sm text-green-700">Completed</p>
                        </div>
                        <div class="text-center p-4 bg-yellow-50 rounded-lg">
                            <p class="text-2xl font-bold text-yellow-600">2</p>
                            <p class="text-sm text-yellow-700">Pending</p>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-lg">
                            <p class="text-2xl font-bold text-purple-600">84.1%</p>
                            <p class="text-sm text-purple-700">Average Score</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded-lg">
                            <p class="text-2xl font-bold text-orange-600">12</p>
                            <p class="text-sm text-orange-700">Excellent (A+/A)</p>
                        </div>
                    </div>
                    <div>
                        <h5 class="font-medium text-gray-900 mb-3">Grade Distribution</h5>
                        <div class="grid grid-cols-7 gap-2">
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">A+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">3</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-700">A</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">9</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">B+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">15</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-700">B</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">8</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">3</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-700">C</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800">D</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                <rect width="16" height="20" x="4" y="2" rx="2" ry="2"></rect>
                                <path d="M9 22v-4h6v4"></path>
                                <path d="M8 6h.01"></path>
                                <path d="M16 6h.01"></path>
                                <path d="M12 6h.01"></path>
                                <path d="M12 10h.01"></path>
                                <path d="M12 14h.01"></path>
                                <path d="M16 10h.01"></path>
                                <path d="M16 14h.01"></path>
                                <path d="M8 10h.01"></path>
                                <path d="M8 14h.01"></path>
                            </svg>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">School of Engineering</h4>
                                <p class="text-sm text-gray-600">Dean: Prof. Dr. Ali Raza</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Completion Rate</p>
                            <p class="text-2xl font-bold text-blue-600">93%</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-2xl font-bold text-blue-600">30</p>
                            <p class="text-sm text-blue-700">Total Faculty</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-2xl font-bold text-green-600">28</p>
                            <p class="text-sm text-green-700">Completed</p>
                        </div>
                        <div class="text-center p-4 bg-yellow-50 rounded-lg">
                            <p class="text-2xl font-bold text-yellow-600">2</p>
                            <p class="text-sm text-yellow-700">Pending</p>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-lg">
                            <p class="text-2xl font-bold text-purple-600">85.8%</p>
                            <p class="text-sm text-purple-700">Average Score</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded-lg">
                            <p class="text-2xl font-bold text-orange-600">10</p>
                            <p class="text-sm text-orange-700">Excellent (A+/A)</p>
                        </div>
                    </div>
                    <div>
                        <h5 class="font-medium text-gray-900 mb-3">Grade Distribution</h5>
                        <div class="grid grid-cols-7 gap-2">
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">A+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">4</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-700">A</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">6</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">B+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">10</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-700">B</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">6</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">2</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-700">C</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800">D</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                <rect width="16" height="20" x="4" y="2" rx="2" ry="2"></rect>
                                <path d="M9 22v-4h6v4"></path>
                                <path d="M8 6h.01"></path>
                                <path d="M16 6h.01"></path>
                                <path d="M12 6h.01"></path>
                                <path d="M12 10h.01"></path>
                                <path d="M12 14h.01"></path>
                                <path d="M16 10h.01"></path>
                                <path d="M16 14h.01"></path>
                                <path d="M8 10h.01"></path>
                                <path d="M8 14h.01"></path>
                            </svg>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">School of Arts &amp; Design</h4>
                                <p class="text-sm text-gray-600">Dean: Prof. Dr. Fatima Sheikh</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Completion Rate</p>
                            <p class="text-2xl font-bold text-blue-600">88%</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-2xl font-bold text-blue-600">25</p>
                            <p class="text-sm text-blue-700">Total Faculty</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-2xl font-bold text-green-600">22</p>
                            <p class="text-sm text-green-700">Completed</p>
                        </div>
                        <div class="text-center p-4 bg-yellow-50 rounded-lg">
                            <p class="text-2xl font-bold text-yellow-600">3</p>
                            <p class="text-sm text-yellow-700">Pending</p>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-lg">
                            <p class="text-2xl font-bold text-purple-600">79.3%</p>
                            <p class="text-sm text-purple-700">Average Score</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded-lg">
                            <p class="text-2xl font-bold text-orange-600">6</p>
                            <p class="text-sm text-orange-700">Excellent (A+/A)</p>
                        </div>
                    </div>
                    <div>
                        <h5 class="font-medium text-gray-900 mb-3">Grade Distribution</h5>
                        <div class="grid grid-cols-7 gap-2">
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">A+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">2</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-700">A</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">4</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">B+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">8</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-700">B</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">6</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">2</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-700">C</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800">D</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                <rect width="16" height="20" x="4" y="2" rx="2" ry="2"></rect>
                                <path d="M9 22v-4h6v4"></path>
                                <path d="M8 6h.01"></path>
                                <path d="M16 6h.01"></path>
                                <path d="M12 6h.01"></path>
                                <path d="M12 10h.01"></path>
                                <path d="M12 14h.01"></path>
                                <path d="M16 10h.01"></path>
                                <path d="M16 14h.01"></path>
                                <path d="M8 10h.01"></path>
                                <path d="M8 14h.01"></path>
                            </svg>
                            <div>
                                <h4 class="text-lg font-semibold text-gray-900">School of Social Sciences</h4>
                                <p class="text-sm text-gray-600">Dean: Prof. Dr. Zainab Ali</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-600">Completion Rate</p>
                            <p class="text-2xl font-bold text-blue-600">80%</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-2xl font-bold text-blue-600">15</p>
                            <p class="text-sm text-blue-700">Total Faculty</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-2xl font-bold text-green-600">12</p>
                            <p class="text-sm text-green-700">Completed</p>
                        </div>
                        <div class="text-center p-4 bg-yellow-50 rounded-lg">
                            <p class="text-2xl font-bold text-yellow-600">3</p>
                            <p class="text-sm text-yellow-700">Pending</p>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-lg">
                            <p class="text-2xl font-bold text-purple-600">81.7%</p>
                            <p class="text-sm text-purple-700">Average Score</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded-lg">
                            <p class="text-2xl font-bold text-orange-600">4</p>
                            <p class="text-sm text-orange-700">Excellent (A+/A)</p>
                        </div>
                    </div>
                    <div>
                        <h5 class="font-medium text-gray-900 mb-3">Grade Distribution</h5>
                        <div class="grid grid-cols-7 gap-2">
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">A+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">1</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-700">A</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">3</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">B+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">5</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-700">B</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">2</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">1</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-yellow-100 text-yellow-700">C</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                            <div class="text-center p-2 border border-gray-200 rounded"><span
                                    class="inline-block px-2 py-1 rounded text-xs font-medium bg-red-100 text-red-800">D</span>
                                <p class="text-sm font-bold text-gray-900 mt-1">0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Departments content  --}}
            <div class="tab-content space-y-6 hidden" id="departments">
                <h3 class="text-xl font-semibold text-gray-900">Department-wise Performance</h3>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Department</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        School</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Total Faculty</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Completed</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Average Score</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Grade Distribution</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">Computer Science</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">School of Computer
                                        Science</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">25</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">23</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">88.1%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 88.1%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-1"><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">A+:
                                                4</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">A:
                                                6</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">B+:
                                                8</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700">B:
                                                4</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+:
                                                1</span></div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">Software Engineering</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">School of Computer
                                        Science</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">10</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">9</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">86.3%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 86.3%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-1"><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">A+:
                                                1</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">A:
                                                2</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">B+:
                                                4</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700">B:
                                                2</span></div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">Business Administration</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">School of Business</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">20</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">19</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">83.7%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 83.7%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-1"><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">A+:
                                                2</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">A:
                                                4</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">B+:
                                                8</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700">B:
                                                4</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+:
                                                1</span></div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">Marketing</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">School of Business</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">12</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">11</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">84.9%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 84.9%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-1"><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">A+:
                                                1</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">A:
                                                3</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">B+:
                                                4</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700">B:
                                                2</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+:
                                                1</span></div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">Finance</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">School of Business</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">8</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">8</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">83.2%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 83.2%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-1"><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">A:
                                                2</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">B+:
                                                3</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700">B:
                                                2</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+:
                                                1</span></div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">Electrical Engineering</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">School of Engineering
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">14</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">86.5%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 86.5%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-1"><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">A+:
                                                2</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">A:
                                                3</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">B+:
                                                5</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700">B:
                                                3</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+:
                                                1</span></div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-medium text-gray-900">Mechanical Engineering</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">School of Engineering
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">15</td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">14</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">85.1%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 85.1%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex space-x-1"><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">A+:
                                                2</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-green-100 text-green-700">A:
                                                3</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">B+:
                                                5</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-700">B:
                                                3</span><span
                                                class="inline-flex items-center px-1.5 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">C+:
                                                1</span></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Appraisal Management Section --}}
            <div class="tab-content space-y-6 hidden" id="appraisal-management">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-gray-900">Appraisal Management - HR Grade Assignment</h3>
                    <div class="flex space-x-3">
                        <div class="relative"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-search h-4 w-4 text-gray-400 absolute left-3 top-3">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg><input type="text"
                                class="pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Search faculty..." value=""></div><select
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="all">All Schools</option>
                            <option value="School of Computer Science">School of Computer Science</option>
                            <option value="School of Business">School of Business</option>
                            <option value="School of Engineering">School of Engineering</option>
                            <option value="School of Arts &amp; Design">School of Arts &amp; Design</option>
                            <option value="School of Social Sciences">School of Social Sciences</option>
                        </select><select
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="all">All Status</option>
                            <option value="completed">Completed</option>
                            <option value="pending_hr_review">Pending HR Review</option>
                        </select><select
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="all">All Grades</option>
                            <option value="A+">A+ Grade</option>
                            <option value="A">A Grade</option>
                            <option value="B+">B+ Grade</option>
                            <option value="B">B Grade</option>
                            <option value="C+">C+ Grade</option>
                            <option value="C">C Grade</option>
                        </select>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Faculty Member</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Department</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Final Score</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Auto Grade</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        HR Grade</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-user h-5 w-5 text-gray-600">
                                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Muhammad Ali</div>
                                                <div class="text-sm text-gray-500">Assistant Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2020-001</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Computer Science</div>
                                        <div class="text-sm text-gray-500">School of Computer Science</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">88.5%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 88.5%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">A</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">A</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <path d="m9 11 3 3L22 4"></path>
                                            </svg><span class="ml-1 capitalize">completed</span></span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button id="openModalBtn"
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Full Details</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-user h-5 w-5 text-gray-600">
                                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Sarah Ahmed</div>
                                                <div class="text-sm text-gray-500">Associate Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2019-045</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Software Engineering</div>
                                        <div class="text-sm text-gray-500">School of Computer Science</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">92.1%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 92.1%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">A+</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">A+</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <path d="m9 11 3 3L22 4"></path>
                                            </svg><span class="ml-1 capitalize">completed</span></span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Full Details</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-user h-5 w-5 text-gray-600">
                                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Ahmed Hassan</div>
                                                <div class="text-sm text-gray-500">Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2018-023</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Business Administration</div>
                                        <div class="text-sm text-gray-500">School of Business</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">85.3%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 85.3%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">A</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">A</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <path d="m9 11 3 3L22 4"></path>
                                            </svg><span class="ml-1 capitalize">completed</span></span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Full Details</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-user h-5 w-5 text-gray-600">
                                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Fatima Khan</div>
                                                <div class="text-sm text-gray-500">Associate Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2017-012</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Electrical Engineering</div>
                                        <div class="text-sm text-gray-500">School of Engineering</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">79.8%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 79.8%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">B+</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">B+</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <path d="m9 11 3 3L22 4"></path>
                                            </svg><span class="ml-1 capitalize">completed</span></span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Full Details</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-user h-5 w-5 text-gray-600">
                                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Zainab Sheikh</div>
                                                <div class="text-sm text-gray-500">Lecturer</div>
                                                <div class="text-xs text-gray-400">BNU-2021-067</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Arts &amp; Design</div>
                                        <div class="text-sm text-gray-500">School of Arts &amp; Design</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">76.2%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 76.2%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">B</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="text-gray-400 text-xs">Pending HR Review</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-clock h-4 w-4 text-yellow-600">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <polyline points="12 6 12 12 16 14"></polyline>
                                            </svg><span class="ml-1 capitalize">pending hr_review</span></span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Full Details</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-user h-5 w-5 text-gray-600">
                                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Usman Malik</div>
                                                <div class="text-sm text-gray-500">Assistant Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2019-078</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Mechanical Engineering</div>
                                        <div class="text-sm text-gray-500">School of Engineering</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">91.2%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 91.2%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">A+</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">A<span
                                                    class="ml-1 text-xs">*</span></span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <path d="m9 11 3 3L22 4"></path>
                                            </svg><span class="ml-1 capitalize">completed</span></span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Full Details</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-user h-5 w-5 text-gray-600">
                                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Ayesha Tariq</div>
                                                <div class="text-sm text-gray-500">Assistant Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2020-089</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Marketing</div>
                                        <div class="text-sm text-gray-500">School of Business</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">83.7%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 83.7%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">B+</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">A<span
                                                    class="ml-1 text-xs">*</span></span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <path d="m9 11 3 3L22 4"></path>
                                            </svg><span class="ml-1 capitalize">completed</span></span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Full Details</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="lucide lucide-user h-5 w-5 text-gray-600">
                                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                                        <circle cx="12" cy="7" r="4"></circle>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Hassan Ali</div>
                                                <div class="text-sm text-gray-500">Associate Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2018-034</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Finance</div>
                                        <div class="text-sm text-gray-500">School of Business</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">77.5%</div>
                                        <div class="w-full bg-gray-200 rounded-full h-1.5 mt-1">
                                            <div class="bg-blue-600 h-1.5 rounded-full" style="width: 77.5%;"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">B</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-700">B</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap"><span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                                <path d="m9 11 3 3L22 4"></path>
                                            </svg><span class="ml-1 capitalize">completed</span></span></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Full Details</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Faculty Management --}}
            <div class="tab-content space-y-6 hidden" id="faculty-management">
                <div class="flex items-center justify-between">
                    <h3 class="text-xl font-semibold text-gray-900">Faculty Management - Role Assignment</h3>
                    <div class="flex space-x-3">
                        <div class="relative"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-search h-4 w-4 text-gray-400 absolute left-3 top-3">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg><input type="text"
                                class="pl-10 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Search faculty..." value=""></div><select
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="all">All Schools</option>
                            <option value="School of Computer Science">School of Computer Science</option>
                            <option value="School of Business">School of Business</option>
                            <option value="School of Engineering">School of Engineering</option>
                            <option value="School of Arts &amp; Design">School of Arts &amp; Design</option>
                            <option value="School of Social Sciences">School of Social Sciences</option>
                        </select><select
                            class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="all">All Roles</option>
                            <option value="faculty">Faculty</option>
                            <option value="hod">Head of Department</option>
                            <option value="dean">Dean</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Faculty Member</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Contact Information</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Department/School</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Current Role</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Experience</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12"><img
                                                    src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                                    alt="Dr. Muhammad Ali" class="h-12 w-12 rounded-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Muhammad Ali</div>
                                                <div class="text-sm text-gray-500">Assistant Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2020-001</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-mail h-3 w-3 mr-1">
                                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>mali@bnu.edu.pk</div>
                                        <div class="text-sm text-gray-500 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3 w-3 mr-1">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>+92-300-1234567</div>
                                        <div class="text-xs text-gray-400">CNIC: 12345-6789012-3</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Computer Science</div>
                                        <div class="text-sm text-gray-500">School of Computer Science</div>
                                        <div class="text-xs text-gray-400">Joined: 8/15/2020</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">FACULTY</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">4 years</div>
                                        <div class="text-sm text-gray-500">PhD Computer Science</div>
                                        <div class="text-xs text-gray-400">Grade 18</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button id="profileModalBtn"
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Profile</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12"><img
                                                    src="https://images.pexels.com/photos/1239291/pexels-photo-1239291.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                                    alt="Dr. Sarah Ahmed" class="h-12 w-12 rounded-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Sarah Ahmed</div>
                                                <div class="text-sm text-gray-500">Associate Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2019-045</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-mail h-3 w-3 mr-1">
                                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>sahmed@bnu.edu.pk</div>
                                        <div class="text-sm text-gray-500 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3 w-3 mr-1">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>+92-321-9876543</div>
                                        <div class="text-xs text-gray-400">CNIC: 54321-0987654-1</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Software Engineering</div>
                                        <div class="text-sm text-gray-500">School of Computer Science</div>
                                        <div class="text-xs text-gray-400">Joined: 1/10/2019</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">FACULTY</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">6 years</div>
                                        <div class="text-sm text-gray-500">PhD Software Engineering</div>
                                        <div class="text-xs text-gray-400">Grade 19</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Profile</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12"><img
                                                    src="https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                                    alt="Dr. Ahmed Hassan" class="h-12 w-12 rounded-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Ahmed Hassan</div>
                                                <div class="text-sm text-gray-500">Dean</div>
                                                <div class="text-xs text-gray-400">BNU-2018-023</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-mail h-3 w-3 mr-1">
                                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>ahassan@bnu.edu.pk</div>
                                        <div class="text-sm text-gray-500 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3 w-3 mr-1">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>+92-333-1111111</div>
                                        <div class="text-xs text-gray-400">CNIC: 11111-2222222-3</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">School of Computer Science</div>
                                        <div class="text-sm text-gray-500">School of Computer Science</div>
                                        <div class="text-xs text-gray-400">Joined: 9/1/2018</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">DEAN</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">15 years</div>
                                        <div class="text-sm text-gray-500">PhD Computer Science</div>
                                        <div class="text-xs text-gray-400">Grade 20</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Profile</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12"><img
                                                    src="https://images.pexels.com/photos/1181686/pexels-photo-1181686.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                                    alt="Dr. Fatima Khan" class="h-12 w-12 rounded-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Fatima Khan</div>
                                                <div class="text-sm text-gray-500">Head of Department</div>
                                                <div class="text-xs text-gray-400">BNU-2017-012</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-mail h-3 w-3 mr-1">
                                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>fkhan@bnu.edu.pk</div>
                                        <div class="text-sm text-gray-500 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3 w-3 mr-1">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>+92-300-5555555</div>
                                        <div class="text-xs text-gray-400">CNIC: 33333-4444444-5</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Business Administration</div>
                                        <div class="text-sm text-gray-500">School of Business</div>
                                        <div class="text-xs text-gray-400">Joined: 3/15/2017</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">HOD</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">12 years</div>
                                        <div class="text-sm text-gray-500">PhD Business Administration</div>
                                        <div class="text-xs text-gray-400">Grade 19</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Profile</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12"><img
                                                    src="https://images.pexels.com/photos/1181424/pexels-photo-1181424.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                                    alt="Dr. Zainab Sheikh" class="h-12 w-12 rounded-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Zainab Sheikh</div>
                                                <div class="text-sm text-gray-500">Lecturer</div>
                                                <div class="text-xs text-gray-400">BNU-2021-067</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-mail h-3 w-3 mr-1">
                                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>zsheikh@bnu.edu.pk</div>
                                        <div class="text-sm text-gray-500 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3 w-3 mr-1">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>+92-321-6666666</div>
                                        <div class="text-xs text-gray-400">CNIC: 55555-6666666-7</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Arts &amp; Design</div>
                                        <div class="text-sm text-gray-500">School of Arts &amp; Design</div>
                                        <div class="text-xs text-gray-400">Joined: 8/1/2021</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">FACULTY</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">3 years</div>
                                        <div class="text-sm text-gray-500">MFA Fine Arts</div>
                                        <div class="text-xs text-gray-400">Grade 17</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Profile</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12"><img
                                                    src="https://images.pexels.com/photos/2379005/pexels-photo-2379005.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                                    alt="Dr. Usman Malik" class="h-12 w-12 rounded-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Usman Malik</div>
                                                <div class="text-sm text-gray-500">Assistant Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2019-078</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-mail h-3 w-3 mr-1">
                                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>umalik@bnu.edu.pk</div>
                                        <div class="text-sm text-gray-500 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3 w-3 mr-1">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>+92-300-7777777</div>
                                        <div class="text-xs text-gray-400">CNIC: 77777-8888888-9</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Mechanical Engineering</div>
                                        <div class="text-sm text-gray-500">School of Engineering</div>
                                        <div class="text-xs text-gray-400">Joined: 2/20/2019</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">FACULTY</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">5 years</div>
                                        <div class="text-sm text-gray-500">PhD Mechanical Engineering</div>
                                        <div class="text-xs text-gray-400">Grade 18</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Profile</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12"><img
                                                    src="https://images.pexels.com/photos/1181690/pexels-photo-1181690.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                                    alt="Dr. Ayesha Tariq" class="h-12 w-12 rounded-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Ayesha Tariq</div>
                                                <div class="text-sm text-gray-500">Assistant Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2020-089</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-mail h-3 w-3 mr-1">
                                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>atariq@bnu.edu.pk</div>
                                        <div class="text-sm text-gray-500 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3 w-3 mr-1">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>+92-321-9999999</div>
                                        <div class="text-xs text-gray-400">CNIC: 99999-0000000-1</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Marketing</div>
                                        <div class="text-sm text-gray-500">School of Business</div>
                                        <div class="text-xs text-gray-400">Joined: 1/15/2020</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">FACULTY</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">4 years</div>
                                        <div class="text-sm text-gray-500">PhD Marketing</div>
                                        <div class="text-xs text-gray-400">Grade 18</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Profile</button></td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-12 w-12"><img
                                                    src="https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                                    alt="Dr. Hassan Ali" class="h-12 w-12 rounded-full object-cover">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">Dr. Hassan Ali</div>
                                                <div class="text-sm text-gray-500">Associate Professor</div>
                                                <div class="text-xs text-gray-400">BNU-2018-034</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-mail h-3 w-3 mr-1">
                                                <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>hali@bnu.edu.pk</div>
                                        <div class="text-sm text-gray-500 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-phone h-3 w-3 mr-1">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>+92-333-2222222</div>
                                        <div class="text-xs text-gray-400">CNIC: 22222-3333333-4</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">Finance</div>
                                        <div class="text-sm text-gray-500">School of Business</div>
                                        <div class="text-xs text-gray-400">Joined: 7/1/2018</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2"><span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">FACULTY</span><button
                                                class="text-blue-600 hover:text-blue-700"><svg
                                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="lucide lucide-square-pen h-4 w-4">
                                                    <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7">
                                                    </path>
                                                    <path d="M18.375 2.625a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4Z"></path>
                                                </svg></button></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">8 years</div>
                                        <div class="text-sm text-gray-500">PhD Finance</div>
                                        <div class="text-xs text-gray-400">Grade 19</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium"><button
                                            class="text-blue-600 hover:text-blue-900 flex items-center"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-eye h-4 w-4 mr-1">
                                                <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>View Profile</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            {{-- Profile Modal --}}

            <div id="myModal"
                class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
                <div class="relative top-10 mx-auto p-5 border w-11/12 md:w-4/5 lg:w-3/4 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-medium text-gray-900">Complete Appraisal Review</h3><button
                                class="text-gray-400 hover:text-gray-600 text-2xl" id="closeModalBtn">×</button>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-blue-700">Faculty Member</p>
                                    <p class="text-sm text-blue-900">Dr. Ahmed Hassan</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-blue-700">Employee ID</p>
                                    <p class="text-sm text-blue-900">BNU-2018-023</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-blue-700">Department</p>
                                    <p class="text-sm text-blue-900">Business Administration</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-blue-700">School</p>
                                    <p class="text-sm text-blue-900">School of Business</p>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center mb-2"><svg xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-book-open h-5 w-5 text-green-600 mr-2">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                    <h4 class="font-medium text-green-900">Teaching</h4>
                                </div>
                                <p class="text-2xl font-bold text-green-600">82%</p>
                                <div class="mt-2 text-xs text-green-700">
                                    <p>Quality: 65</p>
                                    <p>Examination: 20</p>
                                    <p>Courses: 2</p>
                                </div>
                            </div>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-center mb-2"><svg xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-star h-5 w-5 text-blue-600 mr-2">
                                        <polygon
                                            points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2">
                                        </polygon>
                                    </svg>
                                    <h4 class="font-medium text-blue-900">Student Feedback</h4>
                                </div>
                                <p class="text-2xl font-bold text-blue-600">88%</p>
                                <div class="mt-2 text-xs text-blue-700">
                                    <p>Rating: 4.4/5.0</p>
                                    <p>Responses: 67</p>
                                    <p>Would Take Again: 85%</p>
                                </div>
                            </div>
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                                <div class="flex items-center mb-2"><svg xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-award h-5 w-5 text-purple-600 mr-2">
                                        <circle cx="12" cy="8" r="6"></circle>
                                        <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                    </svg>
                                    <h4 class="font-medium text-purple-900">Research</h4>
                                </div>
                                <p class="text-2xl font-bold text-purple-600">19/20</p>
                                <div class="mt-2 text-xs text-purple-700">
                                    <p>Publications: 2</p>
                                    <p>Category: X</p>
                                    <p>Points: 19</p>
                                </div>
                            </div>
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                                <div class="flex items-center mb-2"><svg xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-briefcase h-5 w-5 text-orange-600 mr-2">
                                        <rect width="20" height="14" x="2" y="7" rx="2"
                                            ry="2"></rect>
                                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                    </svg>
                                    <h4 class="font-medium text-orange-900">Administrative</h4>
                                </div>
                                <p class="text-2xl font-bold text-orange-600">52%</p>
                                <div class="mt-2 text-xs text-orange-700">
                                    <p>Score: 25</p>
                                    <p>Max: 105</p>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-2">Final Score</h4>
                                <p class="text-3xl font-bold text-gray-900">85.3%</p>
                            </div>
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-2">Auto-Calculated Grade</h4><span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">A</span>
                            </div>
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                <h4 class="font-medium text-gray-900 mb-2">HR Assigned Grade</h4><span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-700">A</span>
                            </div>
                        </div>
                        <div class="space-y-4 mb-6">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center mb-2"><svg xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-message-square h-4 w-4 text-green-600 mr-2">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                    <h4 class="font-medium text-green-900">HOD Comments</h4>
                                </div>
                                <p class="text-sm text-green-800">Strong leadership and academic performance.</p>
                            </div>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <div class="flex items-center mb-2"><svg xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-message-square h-4 w-4 text-blue-600 mr-2">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                    <h4 class="font-medium text-blue-900">Dean Comments</h4>
                                </div>
                                <p class="text-sm text-blue-800">Excellent administrative leadership.</p>
                            </div>
                            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                                <div class="flex items-center mb-2"><svg xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-message-square h-4 w-4 text-purple-600 mr-2">
                                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                    </svg>
                                    <h4 class="font-medium text-purple-900">HR Comments</h4>
                                </div>
                                <p class="text-sm text-purple-800">Strong leadership and academic performance.</p>
                            </div>
                        </div>
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                            <h4 class="font-medium text-gray-900 mb-3">Review Timeline</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Submitted</p>
                                    <p class="text-sm text-gray-900">1/22/2024</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Reviewed by Dr. Sarah Khan</p>
                                    <p class="text-sm text-gray-900">1/28/2024</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-700">Status</p><span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800"><svg
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-check-circle h-4 w-4 text-green-600">
                                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                            <path d="m9 11 3 3L22 4"></path>
                                        </svg><span class="ml-1 capitalize">completed</span></span>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-3"><button
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors"
                                id="closeModalBtn2">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- User profile Model --}}
            <div id="profileModel" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
                <div class="relative top-10 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-medium text-gray-900">Faculty Profile</h3><button
                                class="text-gray-400 hover:text-gray-600 text-2xl" id="profilecloseModalBtn">×</button>
                        </div>
                        <div class="flex items-center space-x-6 mb-6"><img
                                src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=150&amp;h=150&amp;fit=crop&amp;crop=face"
                                alt="Dr. Muhammad Ali"
                                class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg">
                            <div>
                                <h4 class="text-2xl font-bold text-gray-900">Dr. Muhammad Ali</h4>
                                <p class="text-lg text-gray-600">Assistant Professor</p>
                                <p class="text-gray-500">Computer Science</p>
                                <p class="text-sm text-gray-400">Employee ID: BNU-2020-001</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h5 class="font-medium text-gray-900 mb-3">Contact Information</h5>
                                <div class="space-y-2">
                                    <div class="flex items-center text-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="lucide lucide-mail h-4 w-4 text-gray-400 mr-2">
                                            <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                        </svg><span>mali@bnu.edu.pk</span></div>
                                    <div class="flex items-center text-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="lucide lucide-phone h-4 w-4 text-gray-400 mr-2">
                                            <path
                                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                            </path>
                                        </svg><span>+92-300-1234567</span></div>
                                    <div class="flex items-center text-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="lucide lucide-user h-4 w-4 text-gray-400 mr-2">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="12" cy="7" r="4"></circle>
                                        </svg><span>CNIC: 12345-6789012-3</span></div>
                                </div>
                            </div>
                            <div>
                                <h5 class="font-medium text-gray-900 mb-3">Professional Details</h5>
                                <div class="space-y-2">
                                    <div class="flex items-center text-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="lucide lucide-calendar h-4 w-4 text-gray-400 mr-2">
                                            <path d="M8 2v4"></path>
                                            <path d="M16 2v4"></path>
                                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                            <path d="M3 10h18"></path>
                                        </svg><span>Joined: 8/15/2020</span></div>
                                    <div class="flex items-center text-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="lucide lucide-graduation-cap h-4 w-4 text-gray-400 mr-2">
                                            <path
                                                d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                            </path>
                                            <path d="M22 10v6"></path>
                                            <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                        </svg><span>PhD Computer Science</span></div>
                                    <div class="flex items-center text-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="lucide lucide-briefcase h-4 w-4 text-gray-400 mr-2">
                                            <rect width="20" height="14" x="2" y="7" rx="2"
                                                ry="2"></rect>
                                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                        </svg><span>4 years experience</span></div>
                                    <div class="flex items-center text-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="lucide lucide-award h-4 w-4 text-gray-400 mr-2">
                                            <circle cx="12" cy="8" r="6"></circle>
                                            <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                        </svg><span>Grade 18</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6 flex justify-end"><button
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition-colors" id="profilecloseModalBtn">Close</button>
                        </div>
                    </div>
                </div>
            </div>


            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Export HR Reports</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4"><button
                        class="flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>Grade Distribution</button><button
                        class="flex items-center justify-center px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>School Performance</button><button
                        class="flex items-center justify-center px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>Individual Reports</button><button
                        class="flex items-center justify-center px-4 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>Complete Analysis</button></div>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const buttons = document.querySelectorAll("#tabs-2 .tab-btn");
            const contents = document.querySelectorAll(
                "#university-overview, #schools-analysis, #departments, #appraisal-management, #faculty-management"
            );

            // by default show the first section and mark first button active
            document.getElementById("university-overview").classList.remove("hidden");
            buttons[0].classList.add("bg-blue-600", "text-white");
            buttons[0].classList.remove("bg-gray-100", "text-gray-600");

            buttons.forEach(btn => {
                btn.addEventListener("click", () => {
                    // reset button styles
                    buttons.forEach(b => b.classList.remove("bg-blue-600", "text-white"));
                    buttons.forEach(b => b.classList.add("bg-gray-100", "text-gray-600"));

                    // activate clicked button
                    btn.classList.remove("bg-gray-100", "text-gray-600");
                    btn.classList.add("bg-blue-600", "text-white");

                    // hide all sections
                    contents.forEach(c => c.classList.add("hidden"));

                    // show target section
                    const tabId = btn.getAttribute("data-tab");
                    document.getElementById(tabId).classList.remove("hidden");
                });
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const modal = document.getElementById("myModal");
            const openBtn = document.getElementById("openModalBtn");
            const closeBtn = document.getElementById("closeModalBtn");
            const closeBtn2 = document.getElementById("closeModalBtn2");

            // open modal
            openBtn.addEventListener("click", () => {
                modal.classList.remove("hidden");
            });

            // close modal (X button + Close button)
            closeBtn.addEventListener("click", () => {
                modal.classList.add("hidden");
            });
            closeBtn2.addEventListener("click", () => {
                modal.classList.add("hidden");
            });

            // close on background click
            modal.addEventListener("click", (e) => {
                if (e.target === modal) {
                    modal.classList.add("hidden");
                }
            });
        });
        document.addEventListener("DOMContentLoaded", () => {
            const profileModel = document.getElementById("profileModal");
            const ProfileopenBtn = document.getElementById("profileModalBtn");
            const ProfilecloseBtn = document.getElementById("profilecloseModalBtn");
            const ProfilecloseBtn2 = document.getElementById("profilecloseModalBtn2");

            // open profileModel
            ProfileopenBtn.addEventListener("click", () => {
                profileModel.classList.remove("hidden");
            });

            // close profileModel (X button + Close button)
            ProfilecloseBtn.addEventListener("click", () => {
                profileModel.classList.add("hidden");
            });
            ProfilecloseBtn2.addEventListener("click", () => {
                profileModel.classList.add("hidden");
            });

            // close on background click
            profileModel.addEventListener("click", (e) => {
                if (e.target === profileModel) {
                    profileModel.classList.add("hidden");
                }
            });
        });
    </script>
@endsection

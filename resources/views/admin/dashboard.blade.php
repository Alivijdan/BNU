@extends('layouts.app')

@section('content')
    <main class="flex-1 p-6">
        <div>
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Dashboard</h1>
                <p class="text-gray-600">Vice Chancellor Dashboard - Complete University Analytics</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
              <div class="flex space-x-2 overflow-x-auto" id="tabs">
    <button data-tab="overview"
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-blue-600 text-white">
        Strategic Overview
    </button>
    <button data-tab="incentives"
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
        Incentive Analysis
    </button>
    <button data-tab="goal-setting"
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
        Goal Setting Dashboard
    </button>
    <button data-tab="completion"
        class="tab-btn flex-shrink-0 flex items-center px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-600 hover:bg-gray-200">
        Goals vs Completion
    </button>
</div>
            </div>
            <div class=" tab-content space-y-8" id="overview">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100">Total Faculty</p>
                                <p class="text-3xl font-bold">145</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-users h-8 w-8 text-blue-200">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100">Completed Appraisals</p>
                                <p class="text-3xl font-bold">132</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-check-circle h-8 w-8 text-green-200">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <path d="m9 11 3 3L22 4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100">Average Score</p>
                                <p class="text-3xl font-bold">82.4%</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-award h-8 w-8 text-purple-200">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100">Completion Rate</p>
                                <p class="text-3xl font-bold">91%</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-trending-up h-8 w-8 text-orange-200">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                <polyline points="16 7 22 7 22 13"></polyline>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold text-gray-900">Department Performance Overview</h3><button
                            class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" x2="12" y1="15" y2="3"></line>
                            </svg>Export Report</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Department</th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Faculty</th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Completed</th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pending</th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Avg Score</th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Incentives Paid</th>
                                    <th
                                        class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Progress</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="lucide lucide-building h-5 w-5 text-gray-400 mr-3">
                                                <rect width="16" height="20" x="4" y="2" rx="2"
                                                    ry="2"></rect>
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
                                            <div class="text-sm font-medium text-gray-900">Computer Science</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">28</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-green-600 font-medium">
                                        26</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-yellow-600 font-medium">
                                        2</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 font-medium">
                                        85.2%</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-purple-600 font-medium">
                                        PKR 2.8M</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: 93%;"></div>
                                            </div><span class="text-sm text-gray-600">93%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="lucide lucide-building h-5 w-5 text-gray-400 mr-3">
                                                <rect width="16" height="20" x="4" y="2" rx="2"
                                                    ry="2"></rect>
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
                                            <div class="text-sm font-medium text-gray-900">Business Administration</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">32</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-green-600 font-medium">
                                        30</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-yellow-600 font-medium">
                                        2</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 font-medium">
                                        82.1%</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-purple-600 font-medium">
                                        PKR 1.9M</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: 94%;"></div>
                                            </div><span class="text-sm text-gray-600">94%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="lucide lucide-building h-5 w-5 text-gray-400 mr-3">
                                                <rect width="16" height="20" x="4" y="2" rx="2"
                                                    ry="2"></rect>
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
                                            <div class="text-sm font-medium text-gray-900">Engineering</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">22</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-green-600 font-medium">
                                        20</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-yellow-600 font-medium">
                                        2</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 font-medium">
                                        83.7%</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-purple-600 font-medium">
                                        PKR 2.1M</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: 91%;"></div>
                                            </div><span class="text-sm text-gray-600">91%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="lucide lucide-building h-5 w-5 text-gray-400 mr-3">
                                                <rect width="16" height="20" x="4" y="2" rx="2"
                                                    ry="2"></rect>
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
                                            <div class="text-sm font-medium text-gray-900">Arts &amp; Design</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">18</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-green-600 font-medium">
                                        16</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-yellow-600 font-medium">
                                        2</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 font-medium">
                                        79.8%</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-purple-600 font-medium">
                                        PKR 1.2M</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: 89%;"></div>
                                            </div><span class="text-sm text-gray-600">89%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="lucide lucide-building h-5 w-5 text-gray-400 mr-3">
                                                <rect width="16" height="20" x="4" y="2" rx="2"
                                                    ry="2"></rect>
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
                                            <div class="text-sm font-medium text-gray-900">Social Sciences</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">12</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-green-600 font-medium">
                                        11</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-yellow-600 font-medium">
                                        1</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 font-medium">
                                        81.3%</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-purple-600 font-medium">
                                        PKR 0.8M</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: 92%;"></div>
                                            </div><span class="text-sm text-gray-600">92%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="lucide lucide-building h-5 w-5 text-gray-400 mr-3">
                                                <rect width="16" height="20" x="4" y="2" rx="2"
                                                    ry="2"></rect>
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
                                            <div class="text-sm font-medium text-gray-900">Mathematics</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">15</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-green-600 font-medium">
                                        14</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-yellow-600 font-medium">
                                        1</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 font-medium">
                                        84.1%</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-purple-600 font-medium">
                                        PKR 1.1M</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: 93%;"></div>
                                            </div><span class="text-sm text-gray-600">93%</span>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="lucide lucide-building h-5 w-5 text-gray-400 mr-3">
                                                <rect width="16" height="20" x="4" y="2" rx="2"
                                                    ry="2"></rect>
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
                                            <div class="text-sm font-medium text-gray-900">Physics</div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">18</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-green-600 font-medium">
                                        15</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-yellow-600 font-medium">
                                        3</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900 font-medium">
                                        82.9%</td>
                                    <td
                                        class="px-6 py-4 whitespace-nowrap text-center text-sm text-purple-600 font-medium">
                                        PKR 1.3M</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-2 mr-2">
                                                <div class="bg-blue-600 h-2 rounded-full" style="width: 83%;"></div>
                                            </div><span class="text-sm text-gray-600">83%</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-6">University-wide Faculty Performance Distribution
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-green-100 text-green-800">
                                <span class="font-bold text-lg">A+</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">15</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">11.4%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-green-100 text-green-700">
                                <span class="font-bold text-lg">A</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">28</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">21.2%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-blue-100 text-blue-800">
                                <span class="font-bold text-lg">B+</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">35</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">26.5%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-blue-100 text-blue-700">
                                <span class="font-bold text-lg">B</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">32</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">24.2%</p>
                        </div>
                        <div class="text-center p-4 border border-gray-200 rounded-lg">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full mb-2 bg-yellow-100 text-yellow-800">
                                <span class="font-bold text-lg">C+</span>
                            </div>
                            <p class="text-2xl font-bold text-gray-900">18</p>
                            <p class="text-sm text-gray-600">Faculty</p>
                            <p class="text-xs text-gray-500">13.6%</p>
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
            </div>

            {{-- Incentive Analysis --}}
            <div class=" tab-content space-y-6" id="incentives">
                <h3 class="text-xl font-semibold text-gray-900">Incentive Framework Analysis</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
                        <h4 class="text-lg font-semibold mb-2">Total Paid</h4>
                        <p class="text-3xl font-bold">PKR 15,750,000</p>
                        <p class="text-green-100 mt-2">Across all categories</p>
                    </div>
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                        <h4 class="text-lg font-semibold mb-2">Total Applications</h4>
                        <p class="text-3xl font-bold">181</p>
                        <p class="text-blue-100 mt-2">All categories combined</p>
                    </div>
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                        <h4 class="text-lg font-semibold mb-2">Approval Rate</h4>
                        <p class="text-3xl font-bold">84%</p>
                        <p class="text-purple-100 mt-2">Overall approval rate</p>
                    </div>
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg p-6 text-white">
                        <h4 class="text-lg font-semibold mb-2">Payment Rate</h4>
                        <p class="text-3xl font-bold">87%</p>
                        <p class="text-orange-100 mt-2">Approved to paid rate</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-6">Category-wise Incentive Breakdown</h4>
                    <div class="space-y-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-book-open h-5 w-5 text-blue-600">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">research articles</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 2,800,000</p>
                                    <p class="text-sm text-gray-600">35 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">45</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">38</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">35</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">84%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-book-open h-5 w-5 text-purple-600">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">books</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 1,200,000</p>
                                    <p class="text-sm text-gray-600">8 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">12</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">10</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">8</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">83%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-users h-5 w-5 text-green-600">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">conference</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 3,500,000</p>
                                    <p class="text-sm text-gray-600">22 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">28</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">25</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">22</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">89%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-graduation-cap h-5 w-5 text-indigo-600">
                                        <path
                                            d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                        </path>
                                        <path d="M22 10v6"></path>
                                        <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">teaching</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 1,600,000</p>
                                    <p class="text-sm text-gray-600">30 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">35</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">32</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">30</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">91%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-briefcase h-5 w-5 text-orange-600">
                                        <rect width="20" height="14" x="2" y="7" rx="2" ry="2">
                                        </rect>
                                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">patents</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 2,000,000</p>
                                    <p class="text-sm text-gray-600">2 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">3</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">2</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">2</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">67%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-award h-5 w-5 text-violet-600">
                                        <circle cx="12" cy="8" r="6"></circle>
                                        <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">fellowships</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 2,000,000</p>
                                    <p class="text-sm text-gray-600">4 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">8</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">6</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">4</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">75%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-film h-5 w-5 text-red-600">
                                        <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                                        <path d="M7 3v18"></path>
                                        <path d="M3 7.5h4"></path>
                                        <path d="M3 12h18"></path>
                                        <path d="M3 16.5h4"></path>
                                        <path d="M17 3v18"></path>
                                        <path d="M17 7.5h4"></path>
                                        <path d="M17 16.5h4"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">film</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 600,000</p>
                                    <p class="text-sm text-gray-600">3 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">5</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">4</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">3</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">80%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-palette h-5 w-5 text-cyan-600">
                                        <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle>
                                        <path
                                            d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z">
                                        </path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">art exhibitions</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 800,000</p>
                                    <p class="text-sm text-gray-600">10 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">15</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">12</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">10</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">80%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-plane h-5 w-5 text-sky-600">
                                        <path
                                            d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z">
                                        </path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">travel grants</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 1,800,000</p>
                                    <p class="text-sm text-gray-600">12 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">20</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">15</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">12</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">75%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-dollar-sign h-5 w-5 text-teal-600">
                                        <line x1="12" x2="12" y1="2" y2="22"></line>
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">fundraising</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 500,000</p>
                                    <p class="text-sm text-gray-600">6 payments made</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-4 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">10</p>
                                    <p class="text-xs text-gray-600">Applications</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">8</p>
                                    <p class="text-xs text-gray-600">Approved</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">6</p>
                                    <p class="text-xs text-gray-600">Paid</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-orange-600">80%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Goal Setting dashboard --}}
            <div class=" tab-content space-y-6" id="goal-setting">
                <h3 class="text-xl font-semibold text-gray-900">Goal Setting Dashboard - Next Academic Year</h3>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100">Faculty with Goals</p>
                                <p class="text-3xl font-bold">98</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-target h-8 w-8 text-blue-200">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="6"></circle>
                                <circle cx="12" cy="12" r="2"></circle>
                            </svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100">Total Goals Set</p>
                                <p class="text-3xl font-bold">287</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-award h-8 w-8 text-green-200">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100">Earning Potential</p>
                                <p class="text-3xl font-bold">PKR 45M</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-dollar-sign h-8 w-8 text-purple-200">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-orange-100">Completed Goals</p>
                                <p class="text-3xl font-bold">156</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-check-circle h-8 w-8 text-orange-200">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <path d="m9 11 3 3L22 4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-lg p-6 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-emerald-100">Actual Earnings</p>
                                <p class="text-3xl font-bold">PKR 18.5M</p>
                            </div><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-trending-up h-8 w-8 text-emerald-200">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                <polyline points="16 7 22 7 22 13"></polyline>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-6">Goals by Category</h4>
                    <div class="space-y-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-book-open h-5 w-5 text-blue-600">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">research articles</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 3,600,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">45</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">28</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">62%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 62.2222%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-book-open h-5 w-5 text-purple-600">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">books</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 1,200,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">18</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">8</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">44%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 44.4444%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-users h-5 w-5 text-green-600">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">conference</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 2,200,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">32</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">22</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">69%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 68.75%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-graduation-cap h-5 w-5 text-indigo-600">
                                        <path
                                            d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                        </path>
                                        <path d="M22 10v6"></path>
                                        <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">teaching</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 1,250,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">28</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">25</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">89%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 89.2857%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-briefcase h-5 w-5 text-orange-600">
                                        <rect width="20" height="14" x="2" y="7" rx="2" ry="2">
                                        </rect>
                                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">patents</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 2,000,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">5</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">2</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">40%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 40%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-award h-5 w-5 text-violet-600">
                                        <circle cx="12" cy="8" r="6"></circle>
                                        <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">fellowships</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 2,000,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">12</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">4</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">33%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 33.3333%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-film h-5 w-5 text-red-600">
                                        <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                                        <path d="M7 3v18"></path>
                                        <path d="M3 7.5h4"></path>
                                        <path d="M3 12h18"></path>
                                        <path d="M3 16.5h4"></path>
                                        <path d="M17 3v18"></path>
                                        <path d="M17 7.5h4"></path>
                                        <path d="M17 16.5h4"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">film</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 600,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">8</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">3</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">38%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 37.5%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-palette h-5 w-5 text-cyan-600">
                                        <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle>
                                        <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle>
                                        <path
                                            d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z">
                                        </path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">art exhibitions</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 800,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">15</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">10</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">67%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 66.6667%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-plane h-5 w-5 text-sky-600">
                                        <path
                                            d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z">
                                        </path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">travel grants</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 1,800,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">25</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">12</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">48%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 48%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-dollar-sign h-5 w-5 text-teal-600">
                                        <line x1="12" x2="12" y1="2" y2="22"></line>
                                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">fundraising</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 500,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">12</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">6</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">50%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 50%;"></div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-target h-5 w-5 text-gray-600">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <circle cx="12" cy="12" r="6"></circle>
                                        <circle cx="12" cy="12" r="2"></circle>
                                    </svg>
                                    <h5 class="font-medium text-gray-900 ml-3 capitalize">traditional</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900">PKR 2,750,000</p>
                                    <p class="text-sm text-gray-600">Potential earnings</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <p class="text-xl font-bold text-blue-600">87</p>
                                    <p class="text-xs text-gray-600">Goals Set</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-green-600">36</p>
                                    <p class="text-xs text-gray-600">Completed</p>
                                </div>
                                <div>
                                    <p class="text-xl font-bold text-purple-600">41%</p>
                                    <p class="text-xs text-gray-600">Success Rate</p>
                                </div>
                            </div>
                            <div class="mt-3 w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: 41.3793%;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Goal & Compitition Analytics Section --}}
            <div class=" tab-content space-y-6" id="completion">
                <h3 class="text-xl font-semibold text-gray-900">Goals vs Completion Analysis</h3>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-6">University-wide Goal Completion</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center p-6 bg-blue-50 rounded-lg">
                            <p class="text-3xl font-bold text-blue-600">287</p>
                            <p class="text-blue-700 font-medium">Goals Set</p>
                        </div>
                        <div class="text-center p-6 bg-green-50 rounded-lg">
                            <p class="text-3xl font-bold text-green-600">156</p>
                            <p class="text-green-700 font-medium">Goals Completed</p>
                        </div>
                        <div class="text-center p-6 bg-purple-50 rounded-lg">
                            <p class="text-3xl font-bold text-purple-600">54%</p>
                            <p class="text-purple-700 font-medium">Completion Rate</p>
                        </div>
                    </div>
                    <div class="mt-6">
                        <div class="flex justify-between text-sm text-gray-600 mb-2"><span>Goal Completion
                                Progress</span><span>156/287</span></div>
                        <div class="w-full bg-gray-200 rounded-full h-4">
                            <div class="bg-gradient-to-r from-green-500 to-green-600 h-4 rounded-full"
                                style="width: 54.3554%;"></div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-6">School-wise Goal Completion Analysis</h4>
                    <div class="space-y-6">
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                        <rect width="16" height="20" x="4" y="2" rx="2"
                                            ry="2"></rect>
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
                                    <h5 class="text-lg font-semibold text-gray-900">School of Computer Science</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Completion Rate</p>
                                    <p class="text-2xl font-bold text-blue-600">61.2%</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                                <div class="text-center p-3 bg-blue-50 rounded-lg">
                                    <p class="text-xl font-bold text-blue-600">28</p>
                                    <p class="text-sm text-blue-700">Faculty with Goals</p>
                                </div>
                                <div class="text-center p-3 bg-green-50 rounded-lg">
                                    <p class="text-xl font-bold text-green-600">85</p>
                                    <p class="text-sm text-green-700">Total Goals</p>
                                </div>
                                <div class="text-center p-3 bg-purple-50 rounded-lg">
                                    <p class="text-xl font-bold text-purple-600">52</p>
                                    <p class="text-sm text-purple-700">Completed</p>
                                </div>
                                <div class="text-center p-3 bg-orange-50 rounded-lg">
                                    <p class="text-xl font-bold text-orange-600">PKR 12.5M</p>
                                    <p class="text-sm text-orange-700">Earning Potential</p>
                                </div>
                                <div class="text-center p-3 bg-emerald-50 rounded-lg">
                                    <p class="text-xl font-bold text-emerald-600">PKR 7.8M</p>
                                    <p class="text-sm text-emerald-700">Actual Earnings</p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Goal Completion
                                        Progress</span><span>52/85</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full"
                                        style="width: 61.2%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Earning
                                        Achievement</span><span>PKR 7,800,000 / PKR 12,500,000</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full"
                                        style="width: 62.4%;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                        <rect width="16" height="20" x="4" y="2" rx="2"
                                            ry="2"></rect>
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
                                    <h5 class="text-lg font-semibold text-gray-900">School of Business</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Completion Rate</p>
                                    <p class="text-2xl font-bold text-blue-600">52.6%</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                                <div class="text-center p-3 bg-blue-50 rounded-lg">
                                    <p class="text-xl font-bold text-blue-600">32</p>
                                    <p class="text-sm text-blue-700">Faculty with Goals</p>
                                </div>
                                <div class="text-center p-3 bg-green-50 rounded-lg">
                                    <p class="text-xl font-bold text-green-600">78</p>
                                    <p class="text-sm text-green-700">Total Goals</p>
                                </div>
                                <div class="text-center p-3 bg-purple-50 rounded-lg">
                                    <p class="text-xl font-bold text-purple-600">41</p>
                                    <p class="text-sm text-purple-700">Completed</p>
                                </div>
                                <div class="text-center p-3 bg-orange-50 rounded-lg">
                                    <p class="text-xl font-bold text-orange-600">PKR 9.8M</p>
                                    <p class="text-sm text-orange-700">Earning Potential</p>
                                </div>
                                <div class="text-center p-3 bg-emerald-50 rounded-lg">
                                    <p class="text-xl font-bold text-emerald-600">PKR 4.2M</p>
                                    <p class="text-sm text-emerald-700">Actual Earnings</p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Goal Completion
                                        Progress</span><span>41/78</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full"
                                        style="width: 52.6%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Earning
                                        Achievement</span><span>PKR 4,200,000 / PKR 9,800,000</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full"
                                        style="width: 42.8571%;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                        <rect width="16" height="20" x="4" y="2" rx="2"
                                            ry="2"></rect>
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
                                    <h5 class="text-lg font-semibold text-gray-900">School of Engineering</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Completion Rate</p>
                                    <p class="text-2xl font-bold text-blue-600">58.5%</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                                <div class="text-center p-3 bg-blue-50 rounded-lg">
                                    <p class="text-xl font-bold text-blue-600">22</p>
                                    <p class="text-sm text-blue-700">Faculty with Goals</p>
                                </div>
                                <div class="text-center p-3 bg-green-50 rounded-lg">
                                    <p class="text-xl font-bold text-green-600">65</p>
                                    <p class="text-sm text-green-700">Total Goals</p>
                                </div>
                                <div class="text-center p-3 bg-purple-50 rounded-lg">
                                    <p class="text-xl font-bold text-purple-600">38</p>
                                    <p class="text-sm text-purple-700">Completed</p>
                                </div>
                                <div class="text-center p-3 bg-orange-50 rounded-lg">
                                    <p class="text-xl font-bold text-orange-600">PKR 11.2M</p>
                                    <p class="text-sm text-orange-700">Earning Potential</p>
                                </div>
                                <div class="text-center p-3 bg-emerald-50 rounded-lg">
                                    <p class="text-xl font-bold text-emerald-600">PKR 4.8M</p>
                                    <p class="text-sm text-emerald-700">Actual Earnings</p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Goal Completion
                                        Progress</span><span>38/65</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full"
                                        style="width: 58.5%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Earning
                                        Achievement</span><span>PKR 4,800,000 / PKR 11,200,000</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full"
                                        style="width: 42.8571%;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                        <rect width="16" height="20" x="4" y="2" rx="2"
                                            ry="2"></rect>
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
                                    <h5 class="text-lg font-semibold text-gray-900">School of Arts &amp; Design</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Completion Rate</p>
                                    <p class="text-2xl font-bold text-blue-600">42.9%</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                                <div class="text-center p-3 bg-blue-50 rounded-lg">
                                    <p class="text-xl font-bold text-blue-600">18</p>
                                    <p class="text-sm text-blue-700">Faculty with Goals</p>
                                </div>
                                <div class="text-center p-3 bg-green-50 rounded-lg">
                                    <p class="text-xl font-bold text-green-600">42</p>
                                    <p class="text-sm text-green-700">Total Goals</p>
                                </div>
                                <div class="text-center p-3 bg-purple-50 rounded-lg">
                                    <p class="text-xl font-bold text-purple-600">18</p>
                                    <p class="text-sm text-purple-700">Completed</p>
                                </div>
                                <div class="text-center p-3 bg-orange-50 rounded-lg">
                                    <p class="text-xl font-bold text-orange-600">PKR 7.5M</p>
                                    <p class="text-sm text-orange-700">Earning Potential</p>
                                </div>
                                <div class="text-center p-3 bg-emerald-50 rounded-lg">
                                    <p class="text-xl font-bold text-emerald-600">PKR 1.2M</p>
                                    <p class="text-sm text-emerald-700">Actual Earnings</p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Goal Completion
                                        Progress</span><span>18/42</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full"
                                        style="width: 42.9%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Earning
                                        Achievement</span><span>PKR 1,200,000 / PKR 7,500,000</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full"
                                        style="width: 16%;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="border border-gray-200 rounded-lg p-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-building h-6 w-6 text-blue-600 mr-3">
                                        <rect width="16" height="20" x="4" y="2" rx="2"
                                            ry="2"></rect>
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
                                    <h5 class="text-lg font-semibold text-gray-900">School of Social Sciences</h5>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600">Completion Rate</p>
                                    <p class="text-2xl font-bold text-blue-600">41.2%</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-4">
                                <div class="text-center p-3 bg-blue-50 rounded-lg">
                                    <p class="text-xl font-bold text-blue-600">12</p>
                                    <p class="text-sm text-blue-700">Faculty with Goals</p>
                                </div>
                                <div class="text-center p-3 bg-green-50 rounded-lg">
                                    <p class="text-xl font-bold text-green-600">17</p>
                                    <p class="text-sm text-green-700">Total Goals</p>
                                </div>
                                <div class="text-center p-3 bg-purple-50 rounded-lg">
                                    <p class="text-xl font-bold text-purple-600">7</p>
                                    <p class="text-sm text-purple-700">Completed</p>
                                </div>
                                <div class="text-center p-3 bg-orange-50 rounded-lg">
                                    <p class="text-xl font-bold text-orange-600">PKR 4.0M</p>
                                    <p class="text-sm text-orange-700">Earning Potential</p>
                                </div>
                                <div class="text-center p-3 bg-emerald-50 rounded-lg">
                                    <p class="text-xl font-bold text-emerald-600">PKR 0.5M</p>
                                    <p class="text-sm text-emerald-700">Actual Earnings</p>
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Goal Completion
                                        Progress</span><span>7/17</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full"
                                        style="width: 41.2%;"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm text-gray-600 mb-1"><span>Earning
                                        Achievement</span><span>PKR 500,000 / PKR 4,000,000</span></div>
                                <div class="w-full bg-gray-200 rounded-full h-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-3 rounded-full"
                                        style="width: 12.5%;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Comprehensive Export Reports</h3>
                <div class="grid grid-cols-1 md:grid-cols-6 gap-4"><button
                        class="flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>Strategic Overview</button><button
                        class="flex items-center justify-center px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>Appraisal Report</button><button
                        class="flex items-center justify-center px-4 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>Incentive Analysis</button><button
                        class="flex items-center justify-center px-4 py-3 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>Goal Setting Report</button><button
                        class="flex items-center justify-center px-4 py-3 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>School Analysis</button><button
                        class="flex items-center justify-center px-4 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" x2="12" y1="15" y2="3"></line>
                        </svg>Complete Report</button></div>
            </div>
        </div>
    </main>

    <script>
document.addEventListener("DOMContentLoaded", () => {
    const buttons = document.querySelectorAll(".tab-btn");
    const contents = document.querySelectorAll(".tab-content");

    buttons.forEach(btn => {
        btn.addEventListener("click", () => {
            // reset buttons
            buttons.forEach(b => b.classList.remove("bg-blue-600", "text-white"));
            buttons.forEach(b => b.classList.add("bg-gray-100", "text-gray-600"));

            // activate clicked
            btn.classList.remove("bg-gray-100", "text-gray-600");
            btn.classList.add("bg-blue-600", "text-white");

            // hide all sections
            contents.forEach(c => c.classList.add("hidden"));

            // show active section
            const tabId = btn.getAttribute("data-tab");
            document.getElementById(tabId).classList.remove("hidden");
        });
    });
});
</script>
@endsection

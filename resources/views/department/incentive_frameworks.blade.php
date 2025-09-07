@extends('layouts.app')

@section('content')
    <main class="flex-1 p-6">
        <div>
            <div class="mb-6"><a href="{{route('faculty.dashboard')}}" class="flex items-center text-blue-600 hover:text-blue-700 font-medium"><svg
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-chevron-right h-5 w-5 rotate-180 mr-2">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>Back to Dashboard</a></div>
            <div class="mb-8">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-xl mr-4"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-dollar-sign h-8 w-8 text-purple-600">
                            <line x1="12" x2="12" y1="2" y2="22"></line>
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                        </svg></div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Incentive Framework</h1>
                        <p class="text-gray-600">Apply for various incentives as per BNU Faculty Incentive Framework 2024-25
                        </p>
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">Faculty Incentive Framework</h1>
                    <p class="text-gray-600 max-w-3xl mx-auto">Apply for various incentives as per BNU Faculty Incentive
                        Framework 2024-25. Complete the forms below and submit for Quality Assurance review.</p>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <div class="flex flex-wrap gap-2">
                        <button data-target="research"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-blue-600 text-white"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-book-open h-4 w-4 mr-2">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>Research</button><button data-target="conference"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-green-100 text-green-700 hover:bg-green-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-users h-4 w-4 mr-2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>Conference</button><button data-target="books"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-purple-100 text-purple-700 hover:bg-purple-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-book-open h-4 w-4 mr-2">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>Books</button><button data-target="startups"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-orange-100 text-orange-700 hover:bg-orange-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-briefcase h-4 w-4 mr-2">
                                <rect width="20" height="14" x="2" y="7" rx="2" ry="2"></rect>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                            </svg>Startups/Patents/Executive Training</button><button data-target="teaching"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-indigo-100 text-indigo-700 hover:bg-indigo-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-graduation-cap h-4 w-4 mr-2">
                                <path
                                    d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                </path>
                                <path d="M22 10v6"></path>
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                            </svg>Teaching</button><button data-target="awards"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-emerald-100 text-emerald-700 hover:bg-emerald-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-dollar-sign h-4 w-4 mr-2">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>Project Grants</button><button data-target="funding"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-red-100 text-red-700 hover:bg-red-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-film h-4 w-4 mr-2">
                                <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                                <path d="M7 3v18"></path>
                                <path d="M3 7.5h4"></path>
                                <path d="M3 12h18"></path>
                                <path d="M3 16.5h4"></path>
                                <path d="M17 3v18"></path>
                                <path d="M17 7.5h4"></path>
                                <path d="M17 16.5h4"></path>
                            </svg>Film</button><button data-target="projects"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-pink-100 text-pink-700 hover:bg-pink-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-users h-4 w-4 mr-2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>Play</button><button data-target="collaborations"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-yellow-100 text-yellow-700 hover:bg-yellow-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-music h-4 w-4 mr-2">
                                <path d="M9 18V5l12-2v13"></path>
                                <circle cx="6" cy="18" r="3"></circle>
                                <circle cx="18" cy="16" r="3"></circle>
                            </svg>Music Video</button><button data-target="services"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-cyan-100 text-cyan-700 hover:bg-cyan-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-palette h-4 w-4 mr-2">
                                <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle>
                                <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle>
                                <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle>
                                <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle>
                                <path
                                    d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z">
                                </path>
                            </svg>Art Exhibitions</button><button data-target="patents"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-amber-100 text-amber-700 hover:bg-amber-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-trophy h-4 w-4 mr-2">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                <path d="M4 22h16"></path>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                            </svg>Competitions</button><button data-target="training"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-sky-100 text-sky-700 hover:bg-sky-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-plane h-4 w-4 mr-2">
                                <path
                                    d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z">
                                </path>
                            </svg>Travel Grants</button><button data-target="students"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-violet-100 text-violet-700 hover:bg-violet-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-award h-4 w-4 mr-2">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg>International Fellowships/Residencies</button><button data-target="societies"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-rose-100 text-rose-700 hover:bg-rose-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-graduation-cap h-4 w-4 mr-2">
                                <path
                                    d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                </path>
                                <path d="M22 10v6"></path>
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                            </svg>Professional Training Opportunities</button><button data-target="societies"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-teal-100 text-teal-700 hover:bg-teal-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-dollar-sign h-4 w-4 mr-2">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>Cash Fundraising</button><button data-target="newspaper"
                            class="flex items-center px-4 py-2 rounded-lg tab2-btn text-sm font-medium transition-colors bg-slate-100 text-slate-700 hover:bg-slate-200"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-newspaper h-4 w-4 mr-2">
                                <path
                                    d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2">
                                </path>
                                <path d="M18 14h-8"></path>
                                <path d="M15 18h-5"></path>
                                <path d="M10 6h8v4h-8V6Z"></path>
                            </svg>Newspaper Article</button>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <div class="flex flex-wrap gap-2"><button data-target="research"
                            class="tab2-btn px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-800 text-white">Research
                            Articles</button><button data-target="researchgrant"
                            class="tab2-btn px-4 py-2 rounded-lg text-sm font-medium transition-colors bg-gray-100 text-gray-700 hover:bg-gray-200">Research
                            Grants</button></div>
                </div>

                {{-- Research  --}}
                <div id="research" class="tab2-section bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Research Articles</h2>
                                <p class="text-gray-600 mt-1">Submit your research publications for incentive consideration
                                </p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Article</button>
                        </div>
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-blue-900 mb-4">Incentive Rates (PKR)</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="border-b border-blue-200">
                                            <th class="text-left py-2 px-4 font-medium text-blue-900">Category</th>
                                            <th class="text-center py-2 px-4 font-medium text-blue-900">Sole Author</th>
                                            <th class="text-center py-2 px-4 font-medium text-blue-900">First Author</th>
                                            <th class="text-center py-2 px-4 font-medium text-blue-900">Second Author</th>
                                            <th class="text-center py-2 px-4 font-medium text-blue-900">Third Author*</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-b border-blue-100">
                                            <td class="py-2 px-4 font-medium text-blue-800">W</td>
                                            <td class="py-2 px-4 text-center text-blue-700">80,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">40,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">25,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">25,000</td>
                                        </tr>
                                        <tr class="border-b border-blue-100">
                                            <td class="py-2 px-4 font-medium text-blue-800">X</td>
                                            <td class="py-2 px-4 text-center text-blue-700">60,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">30,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">20,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">20,000</td>
                                        </tr>
                                        <tr class="border-b border-blue-100">
                                            <td class="py-2 px-4 font-medium text-blue-800">Y</td>
                                            <td class="py-2 px-4 text-center text-blue-700">30,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">20,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">10,000</td>
                                            <td class="py-2 px-4 text-center text-blue-700">N/A</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-xs text-blue-700 mt-2">*Third authors only eligible if first/second author is
                                international</p>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-file-text h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                <path d="M10 9H8"></path>
                                <path d="M16 13H8"></path>
                                <path d="M16 17H8"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Research Articles Added</h3>
                            <p class="text-gray-600 mb-4">Add your research publications to apply for incentives</p><button
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Add
                                Your First Article</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Submission Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Only first and second authors incentivized if all authors are Pakistani</p>
                                <p>• Third authors eligible only if first/second author is international</p>
                                <p>• Papers with students: next paper with student only incentivized if there's a paper
                                    without student in between</p>
                                <p>• Must follow existing BNU publication approval process</p>
                                <p>• Attach publication certificate, journal acceptance letter, and full paper</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Research Grant  --}}
                <div id="researchgrant"
                    class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Research Grants</h2>
                                <p class="text-gray-600 mt-1">Apply for research funding and seed grants</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Grant Application</button>
                        </div>
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-purple-900 mb-4">Available Grant Types</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-purple-800 mb-2">Seed Funding</h4>
                                    <p class="text-sm text-purple-700">Small amounts for research assistance to prepare
                                        grant applications. Total pot: PKR 2 million for entire university.</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-purple-800 mb-2">Project Grants</h4>
                                    <p class="text-sm text-purple-700">External project grants with BNU overhead.
                                        Incentives based on overhead percentage.</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-dollar-sign h-12 w-12 text-gray-400 mx-auto mb-4">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Grant Applications</h3>
                            <p class="text-gray-600 mb-4">Start by adding your first grant application</p><button
                                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">Add
                                Grant Application</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Application Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Seed funding applications must include justifiable budget and grant opportunity
                                    information</p>
                                <p>• Grant application must be submitted against the opportunity eventually</p>
                                <p>• If grant not submitted, faculty must return the seed funding amount</p>
                                <p>• All project grants must be routed through ORIP</p>
                                <p>• HOD/Dean approval required before forwarding to ORIP</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Conference --}}
                <div id="conference" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Conference Participation</h2>
                                <p class="text-gray-600 mt-1">Apply for conference registration fees and travel support</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Conference</button>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-green-900 mb-4">Conference Support Policy</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-green-800 mb-2">Registration Fees</h4>
                                    <p class="text-sm text-green-700">BNU pays registration fees for pre-approved top
                                        conferences in each discipline. Paper/exhibit must be selected for presentation.</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-green-800 mb-2">Travel Support</h4>
                                    <p class="text-sm text-green-700">Very limited travel support for top international
                                        conferences. Must apply to conference host, HEC, and other donors first.</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-users h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Conference Applications</h3>
                            <p class="text-gray-600 mb-4">Add your conference participation requests</p><button
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">Add
                                Conference</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Application Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Only pre-approved conferences qualify for registration fee support</p>
                                <p>• Paper/exhibit must be selected for presentation/exhibition</p>
                                <p>• Online conferences do not qualify</p>
                                <p>• Travel support requires evidence of applying to conference host, HEC, and other donors
                                    first</p>
                                <p>• One faculty can only avail travel support once in two years</p>
                                <p>• Attach acceptance letter, conference brochure, and paper/abstract</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Books  --}}
                <div id="books" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Book Publications</h2>
                                <p class="text-gray-600 mt-1">Submit your book publications for incentive consideration</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Book</button>
                        </div>
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-purple-900 mb-4">Incentive Rates (PKR)</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead>
                                        <tr class="border-b border-purple-200">
                                            <th class="text-left py-2 px-4 font-medium text-purple-900">Publisher Type</th>
                                            <th class="text-center py-2 px-4 font-medium text-purple-900">Sole Author</th>
                                            <th class="text-center py-2 px-4 font-medium text-purple-900">First Author</th>
                                            <th class="text-center py-2 px-4 font-medium text-purple-900">Second Author
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="border-b border-purple-100">
                                            <td class="py-2 px-4 font-medium text-purple-800 capitalize">international</td>
                                            <td class="py-2 px-4 text-center text-purple-700">150,000</td>
                                            <td class="py-2 px-4 text-center text-purple-700">100,000</td>
                                            <td class="py-2 px-4 text-center text-purple-700">50,000</td>
                                        </tr>
                                        <tr class="border-b border-purple-100">
                                            <td class="py-2 px-4 font-medium text-purple-800 capitalize">national</td>
                                            <td class="py-2 px-4 text-center text-purple-700">100,000</td>
                                            <td class="py-2 px-4 text-center text-purple-700">70,000</td>
                                            <td class="py-2 px-4 text-center text-purple-700">40,000</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-book-open h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Books Added</h3>
                            <p class="text-gray-600 mb-4">Add your book publications to apply for incentives</p><button
                                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">Add
                                Your First Book</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Submission Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Compendiums, conference proceedings and article compilations do not qualify</p>
                                <p>• Must follow existing BNU publication approval process</p>
                                <p>• Attach publication certificate, publisher agreement, and book cover/contents</p>
                                <p>• International publishers must be recognized globally</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Startups --}}
                <div id="startups" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Startups/Patents/Executive Training</h2>
                                <p class="text-gray-600 mt-1">Apply for innovation, patent, and executive training
                                    incentives</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Application</button>
                        </div>
                        <div class="bg-orange-50 border border-orange-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-orange-900 mb-4">Incentive Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <h4 class="font-medium text-orange-800 mb-2">Startups/Innovation</h4>
                                    <p class="text-sm text-orange-700">Incentives as per Faculty Start-up Policy for
                                        innovation and startup activities.</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-orange-800 mb-2">Patents</h4>
                                    <p class="text-sm text-orange-700">One-time cash award of PKR 1,000,000 for winning
                                        formal patents.</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-orange-800 mb-2">Executive Training</h4>
                                    <p class="text-sm text-orange-700">Monetary incentives according to External Projects
                                        Policy.</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-briefcase h-12 w-12 text-gray-400 mx-auto mb-4">
                                <rect width="20" height="14" x="2" y="7" rx="2" ry="2"></rect>
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Applications Added</h3>
                            <p class="text-gray-600 mb-4">Add your startup, patent, or executive training applications</p>
                            <button
                                class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">Add
                                Your First Application</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Application Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• <strong>Startups:</strong> Follow Faculty Start-up Policy guidelines</p>
                                <p>• <strong>Patents:</strong> Must be formal patents with official documentation</p>
                                <p>• <strong>Executive Training:</strong> Must be offered by/through BNU</p>
                                <p>• Attach all relevant certificates, agreements, and supporting documents</p>
                                <p>• Provide detailed description of innovation/patent/training content</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Teachings --}}
                <div id="teaching" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="max-w-4xl mx-auto">
                        <div class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <div class="mb-6">
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">Teaching New Course Application</h2>
                                <p class="text-gray-600">Apply for incentive for designing and teaching a new course.
                                    One-time incentive of PKR 50,000 per new course.</p>
                            </div>
                            <form class="space-y-6">
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Course Information</h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Course Title
                                                *</label><input type="text" name="courseTitle"
                                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300"
                                                placeholder="Enter course title" value=""></div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Course Code
                                                *</label><input type="text" name="courseCode"
                                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300"
                                                placeholder="e.g., CS-401" value=""></div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Semester
                                                *</label><select name="semester"
                                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300">
                                                <option value="">Select Semester</option>
                                                <option value="fall">Fall</option>
                                                <option value="spring">Spring</option>
                                            </select></div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Academic Year
                                                *</label><input type="text" name="academicYear"
                                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300"
                                                placeholder="e.g., 2024-25" value=""></div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Course Type</h3>
                                    <div class="space-y-4">
                                        <div class="flex items-center space-x-4"><label class="flex items-center"><input
                                                    type="radio" name="courseType" class="mr-2" value="new"
                                                    checked="">New Course (PKR 50,000)</label><label
                                                class="flex items-center"><input type="radio" name="courseType"
                                                    class="mr-2" value="co-teaching">Co-teaching/Co-designing (PKR
                                                25,000 each)</label></div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Course Details</h3>
                                    <div class="space-y-4">
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Course Description
                                                *</label>
                                            <textarea name="courseDescription" rows="4"
                                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300"
                                                placeholder="Detailed course description"></textarea>
                                        </div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Learning
                                                Outcomes</label>
                                            <textarea name="learningOutcomes" rows="3"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Expected learning outcomes"></textarea>
                                        </div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Assessment
                                                Methods</label>
                                            <textarea name="assessmentMethods" rows="3"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Assessment and evaluation methods"></textarea>
                                        </div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Textbooks and
                                                References</label>
                                            <textarea name="textbooks" rows="3"
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                placeholder="Required textbooks and reference materials"></textarea>
                                        </div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">New Content
                                                Percentage *</label><select name="newContentPercentage"
                                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300">
                                                <option value="">Select Percentage</option>
                                                <option value="75">75% (Minimum Required)</option>
                                                <option value="80">80%</option>
                                                <option value="85">85%</option>
                                                <option value="90">90%</option>
                                                <option value="95">95%</option>
                                                <option value="100">100%</option>
                                            </select>
                                            <p class="text-sm text-gray-600 mt-1">Course content must be at least 75% new
                                                in all substantive respects</p>
                                        </div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-1">Justification for
                                                New Course *</label>
                                            <textarea name="justification" rows="4"
                                                class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300"
                                                placeholder="Explain why this course is needed and how it differs from existing courses"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Required Documents</h3>
                                    <div class="space-y-4">
                                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Course Syllabus *
                                                <span class="text-gray-500">(PDF, DOC, DOCX - Max 2MB)</span></label>
                                            <div class="flex items-center space-x-4"><label
                                                    class="flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg cursor-pointer hover:bg-blue-100"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-upload h-4 w-4 mr-2">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                        <polyline points="17 8 12 3 7 8"></polyline>
                                                        <line x1="12" x2="12" y1="3"
                                                            y2="15"></line>
                                                    </svg>Choose File<input type="file" accept=".pdf,.doc,.docx"
                                                        class="hidden"></label></div>
                                        </div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-2">HOD Approval <span
                                                    class="text-gray-500">(PDF, JPEG, PNG - Max 2MB)</span></label>
                                            <div class="flex items-center space-x-4"><label
                                                    class="flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg cursor-pointer hover:bg-blue-100"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-upload h-4 w-4 mr-2">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                        <polyline points="17 8 12 3 7 8"></polyline>
                                                        <line x1="12" x2="12" y1="3"
                                                            y2="15"></line>
                                                    </svg>Choose File<input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                                        class="hidden"></label></div>
                                        </div>
                                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Dean Approval
                                                <span class="text-gray-500">(PDF, JPEG, PNG - Max 2MB)</span></label>
                                            <div class="flex items-center space-x-4"><label
                                                    class="flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg cursor-pointer hover:bg-blue-100"><svg
                                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-upload h-4 w-4 mr-2">
                                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                        <polyline points="17 8 12 3 7 8"></polyline>
                                                        <line x1="12" x2="12" y1="3"
                                                            y2="15"></line>
                                                    </svg>Choose File<input type="file" accept=".pdf,.jpg,.jpeg,.png"
                                                        class="hidden"></label></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <h3 class="text-lg font-semibold text-green-900 mb-2">Incentive Calculation</h3>
                                    <div class="text-2xl font-bold text-green-700">PKR 50,000</div>
                                    <p class="text-sm text-green-600 mt-1">One-time incentive for designing and teaching a
                                        new course</p>
                                </div>
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <h4 class="font-medium text-yellow-900 mb-2">Important Guidelines:</h4>
                                    <ul class="text-sm text-yellow-800 space-y-1">
                                        <li>• Maximum one new course per semester per faculty</li>
                                        <li>• Only Fall and Spring semesters count</li>
                                        <li>• Course content must be at least 75% new in all substantive respects</li>
                                        <li>• Course cannot be carved out from an existing course being taught at BNU or
                                            elsewhere</li>
                                        <li>• Syllabus must be submitted to HOD/Dean and GM QA in advance</li>
                                        <li>• For co-teaching, neither faculty should teach less than 40% of the classes
                                        </li>
                                    </ul>
                                </div>
                                <div class="flex justify-between pt-6 border-t border-gray-200"><button type="button"
                                        class="flex items-center px-6 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50"><svg
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-save h-4 w-4 mr-2">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z">
                                            </path>
                                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                            <polyline points="7 3 7 8 15 8"></polyline>
                                        </svg>Save Draft</button><button type="submit"
                                        class="flex items-center px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700"><svg
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-send h-4 w-4 mr-2">
                                            <path d="m22 2-7 20-4-9-9-4Z"></path>
                                            <path d="M22 2 11 13"></path>
                                        </svg>Submit Application</button></div>
                            </form>
                        </div>
                    </div>
                </div>
                {{-- Projects  --}}
                <div id="awards" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Research Grants</h2>
                                <p class="text-gray-600 mt-1">Apply for research funding and seed grants</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Grant Application</button>
                        </div>
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-purple-900 mb-4">Available Grant Types</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-purple-800 mb-2">Seed Funding</h4>
                                    <p class="text-sm text-purple-700">Small amounts for research assistance to prepare
                                        grant applications. Total pot: PKR 2 million for entire university.</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-purple-800 mb-2">Project Grants</h4>
                                    <p class="text-sm text-purple-700">External project grants with BNU overhead.
                                        Incentives based on overhead percentage.</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-dollar-sign h-12 w-12 text-gray-400 mx-auto mb-4">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Grant Applications</h3>
                            <p class="text-gray-600 mb-4">Start by adding your first grant application</p><button
                                class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">Add
                                Grant Application</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Application Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Seed funding applications must include justifiable budget and grant opportunity
                                    information</p>
                                <p>• Grant application must be submitted against the opportunity eventually</p>
                                <p>• If grant not submitted, faculty must return the seed funding amount</p>
                                <p>• All project grants must be routed through ORIP</p>
                                <p>• HOD/Dean approval required before forwarding to ORIP</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Films  --}}
                <div id="funding" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Film Production</h2>
                                <p class="text-gray-600 mt-1">Submit your film and documentary projects</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Film Project</button>
                        </div>
                        <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-red-900 mb-4">Film Categories</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-red-800 mb-2">Documentary Films</h4>
                                    <p class="text-sm text-red-700">Educational and social impact documentaries</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-red-800 mb-2">Short Films</h4>
                                    <p class="text-sm text-red-700">Artistic and narrative short films under 40 minutes</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-red-800 mb-2">Feature Films</h4>
                                    <p class="text-sm text-red-700">Full-length narrative or documentary features</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-red-800 mb-2">Educational Content</h4>
                                    <p class="text-sm text-red-700">Academic and instructional video content</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-film h-12 w-12 text-gray-400 mx-auto mb-4">
                                <rect width="18" height="18" x="3" y="3" rx="2"></rect>
                                <path d="M7 3v18"></path>
                                <path d="M3 7.5h4"></path>
                                <path d="M3 12h18"></path>
                                <path d="M3 16.5h4"></path>
                                <path d="M17 3v18"></path>
                                <path d="M17 7.5h4"></path>
                                <path d="M17 16.5h4"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Film Projects Added</h3>
                            <p class="text-gray-600 mb-4">Add your film and documentary projects</p><button
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">Add
                                Your First Film</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Film must represent BNU or be produced under BNU affiliation</p>
                                <p>• Attach script, production notes, and final film file or trailer</p>
                                <p>• Include festival acceptance letters and award certificates</p>
                                <p>• Provide distribution agreements if applicable</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Play  --}}
                <div id="projects" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Theatrical Plays</h2>
                                <p class="text-gray-600 mt-1">Submit your theatrical productions and performances</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Play</button>
                        </div>
                        <div class="bg-pink-50 border border-pink-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-pink-900 mb-4">Play Categories</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-pink-800 mb-2">Original Works</h4>
                                    <p class="text-sm text-pink-700">Original scripts and devised theatre pieces</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-pink-800 mb-2">Adaptations</h4>
                                    <p class="text-sm text-pink-700">Stage adaptations of novels, films, or other media</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-pink-800 mb-2">Translations</h4>
                                    <p class="text-sm text-pink-700">Translations of international works into local
                                        languages</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-pink-800 mb-2">Revivals</h4>
                                    <p class="text-sm text-pink-700">New productions of classic or contemporary plays</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-users h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Plays Added</h3>
                            <p class="text-gray-600 mb-4">Add your theatrical productions</p><button
                                class="px-4 py-2 bg-pink-600 text-white rounded-lg hover:bg-pink-700 transition-colors">Add
                                Your First Play</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Play must be produced under BNU affiliation or represent the university</p>
                                <p>• Attach script, production photos, program, and performance videos</p>
                                <p>• Include reviews, press coverage, and award certificates</p>
                                <p>• Provide audience attendance records and venue agreements</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Music Video --}}
                <div id="collaborations"
                    class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Music Videos</h2>
                                <p class="text-gray-600 mt-1">Submit your music video productions</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Music Video</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-yellow-900 mb-4">Music Video Categories</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-yellow-800 mb-2">Original Compositions</h4>
                                    <p class="text-sm text-yellow-700">Music videos for original songs and compositions</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-yellow-800 mb-2">Cover Versions</h4>
                                    <p class="text-sm text-yellow-700">Creative interpretations of existing songs</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-yellow-800 mb-2">Educational Content</h4>
                                    <p class="text-sm text-yellow-700">Music education and instructional videos</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-yellow-800 mb-2">Promotional Videos</h4>
                                    <p class="text-sm text-yellow-700">Artist promotion and music marketing content</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-music h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path d="M9 18V5l12-2v13"></path>
                                <circle cx="6" cy="18" r="3"></circle>
                                <circle cx="18" cy="16" r="3"></circle>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Music Videos Added</h3>
                            <p class="text-gray-600 mb-4">Add your music video productions</p><button
                                class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors">Add
                                Your First Video</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Music video must represent BNU or be produced under university affiliation</p>
                                <p>• Attach final video file, music track, and production documentation</p>
                                <p>• Include platform analytics and audience engagement metrics</p>
                                <p>• Provide crew credits and production agreements</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Arts --}}
                <div id="services" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Art Exhibitions</h2>
                                <p class="text-gray-600 mt-1">Submit your art exhibitions and curatorial projects</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Exhibition</button>
                        </div>
                        <div class="bg-cyan-50 border border-cyan-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-cyan-900 mb-4">Exhibition Categories</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-cyan-800 mb-2">Solo Exhibitions</h4>
                                    <p class="text-sm text-cyan-700">Individual artist showcases and retrospectives</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-cyan-800 mb-2">Group Exhibitions</h4>
                                    <p class="text-sm text-cyan-700">Collaborative shows with multiple artists</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-cyan-800 mb-2">Curated Exhibitions</h4>
                                    <p class="text-sm text-cyan-700">Thematic exhibitions curated by faculty</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-cyan-800 mb-2">Institutional Shows</h4>
                                    <p class="text-sm text-cyan-700">University and institutional gallery exhibitions</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-palette h-12 w-12 text-gray-400 mx-auto mb-4">
                                <circle cx="13.5" cy="6.5" r=".5" fill="currentColor"></circle>
                                <circle cx="17.5" cy="10.5" r=".5" fill="currentColor"></circle>
                                <circle cx="8.5" cy="7.5" r=".5" fill="currentColor"></circle>
                                <circle cx="6.5" cy="12.5" r=".5" fill="currentColor"></circle>
                                <path
                                    d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z">
                                </path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Exhibitions Added</h3>
                            <p class="text-gray-600 mb-4">Add your art exhibitions and curatorial projects</p><button
                                class="px-4 py-2 bg-cyan-600 text-white rounded-lg hover:bg-cyan-700 transition-colors">Add
                                Your First Exhibition</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Exhibition must represent BNU or be organized under university affiliation</p>
                                <p>• Attach exhibition catalog, artwork images, and venue agreement</p>
                                <p>• Include press coverage, reviews, and visitor feedback</p>
                                <p>• Provide sales records and curatorial statements if applicable</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Compititions --}}
                <div id="patents" class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Competitions &amp; Awards</h2>
                                <p class="text-gray-600 mt-1">Submit your competition participations and achievements</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Competition</button>
                        </div>
                        <div class="bg-amber-50 border border-amber-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-amber-900 mb-4">Competition Categories</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <h4 class="font-medium text-amber-800 mb-2">Academic Competitions</h4>
                                    <p class="text-sm text-amber-700">Research presentations, case studies, academic
                                        challenges</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-amber-800 mb-2">Innovation Contests</h4>
                                    <p class="text-sm text-amber-700">Hackathons, startup competitions, innovation
                                        challenges</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-amber-800 mb-2">Arts Competitions</h4>
                                    <p class="text-sm text-amber-700">Design contests, creative competitions, artistic
                                        showcases</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-trophy h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"></path>
                                <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"></path>
                                <path d="M4 22h16"></path>
                                <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"></path>
                                <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"></path>
                                <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Competitions Added</h3>
                            <p class="text-gray-600 mb-4">Add your competition participations and achievements</p><button
                                class="px-4 py-2 bg-amber-600 text-white rounded-lg hover:bg-amber-700 transition-colors">Add
                                Your First Competition</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Competition must be recognized and credible in your field</p>
                                <p>• Attach competition announcement, entry submission, and result certificate</p>
                                <p>• Include project presentation, demo videos, or portfolio</p>
                                <p>• Provide media coverage and press releases if available</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Travel  --}}
                <div id="training"
                    class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Travel Grants</h2>
                                <p class="text-gray-600 mt-1">Apply for travel support for academic and research
                                    activities
                                </p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-sky-600 text-white rounded-lg hover:bg-sky-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Travel Grant</button>
                        </div>
                        <div class="bg-sky-50 border border-sky-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-sky-900 mb-4">Travel Support Policy</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-sky-800 mb-2">Eligibility Requirements</h4>
                                    <p class="text-sm text-sky-700">Must apply to conference host, HEC, and other donors
                                        first</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-sky-800 mb-2">Frequency Limit</h4>
                                    <p class="text-sm text-sky-700">One faculty can avail travel support once in two years
                                    </p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-sky-800 mb-2">Conference Requirement</h4>
                                    <p class="text-sm text-sky-700">Only for pre-approved top conferences in each
                                        discipline</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-sky-800 mb-2">Documentation</h4>
                                    <p class="text-sm text-sky-700">Evidence of other funding applications required</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-plane h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path
                                    d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z">
                                </path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Travel Grants Added</h3>
                            <p class="text-gray-600 mb-4">Add your travel grant applications</p><button
                                class="px-4 py-2 bg-sky-600 text-white rounded-lg hover:bg-sky-700 transition-colors">Add
                                Your First Application</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Application Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Must provide evidence of applying to other funding sources first</p>
                                <p>• Travel must be for pre-approved conferences or academic activities</p>
                                <p>• Attach invitation letter, conference acceptance, and cost estimates</p>
                                <p>• Include rejection letters from other funding sources if applicable</p>
                                <p>• Submit detailed itinerary and expected outcomes</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- International --}}
                <div id="students"
                    class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">International Fellowships &amp; Residencies
                                </h2>
                                <p class="text-gray-600 mt-1">Apply for international fellowship and residency programs
                                </p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-violet-600 text-white rounded-lg hover:bg-violet-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Fellowship</button>
                        </div>
                        <div class="bg-violet-50 border border-violet-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-violet-900 mb-4">Fellowship Support Policy</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-violet-800 mb-2">Salary Continuation</h4>
                                    <p class="text-sm text-violet-700">BNU continues salary minus teaching replacement
                                        costs</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-violet-800 mb-2">Teaching Coverage</h4>
                                    <p class="text-sm text-violet-700">Cost of hiring replacement faculty deducted from
                                        salary</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-violet-800 mb-2">Duration Limit</h4>
                                    <p class="text-sm text-violet-700">Maximum 1 year for international fellowships</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-violet-800 mb-2">Return Commitment</h4>
                                    <p class="text-sm text-violet-700">Must return to BNU for minimum 2 years after
                                        fellowship</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-award h-12 w-12 text-gray-400 mx-auto mb-4">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Fellowships Added</h3>
                            <p class="text-gray-600 mb-4">Add your fellowship and residency applications</p><button
                                class="px-4 py-2 bg-violet-600 text-white rounded-lg hover:bg-violet-700 transition-colors">Add
                                Your First Fellowship</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Application Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Fellowship must be from recognized international institutions</p>
                                <p>• Attach fellowship offer letter, research proposal, and host institution agreement</p>
                                <p>• Include detailed budget and timeline</p>
                                <p>• Must commit to returning to BNU for minimum 2 years after fellowship</p>
                                <p>• Teaching replacement costs will be deducted from continued salary</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Professional --}}
                <div id="societies"
                    class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Professional Training Opportunities</h2>
                                <p class="text-gray-600 mt-1">Submit your professional development and training activities
                                </p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Training</button>
                        </div>
                        <div class="bg-rose-50 border border-rose-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-rose-900 mb-4">Training Categories</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-rose-800 mb-2">Professional Certifications</h4>
                                    <p class="text-sm text-rose-700">Industry-recognized certifications and credentials
                                    </p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-rose-800 mb-2">Skills Workshops</h4>
                                    <p class="text-sm text-rose-700">Technical and soft skills development workshops</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-rose-800 mb-2">Online Courses</h4>
                                    <p class="text-sm text-rose-700">MOOCs and online professional development courses</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-rose-800 mb-2">Executive Training</h4>
                                    <p class="text-sm text-rose-700">Leadership and management development programs</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-graduation-cap h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path
                                    d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z">
                                </path>
                                <path d="M22 10v6"></path>
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Training Added</h3>
                            <p class="text-gray-600 mb-4">Add your professional training and development activities</p>
                            <button
                                class="px-4 py-2 bg-rose-600 text-white rounded-lg hover:bg-rose-700 transition-colors">Add
                                Your First Training</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Training must be relevant to your academic role and BNU's objectives</p>
                                <p>• Attach training certificate, course completion proof, and curriculum</p>
                                <p>• Include evidence of skills application in your work</p>
                                <p>• Professional certifications must be from recognized bodies</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Cash --}}
                <div id="mentorship"
                    class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Cash Fundraising</h2>
                                <p class="text-gray-600 mt-1">Submit cash donations you've secured for BNU</p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Fundraising</button>
                        </div>
                        <div class="bg-teal-50 border border-teal-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-teal-900 mb-4">Fundraising Incentive Policy</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-teal-800 mb-2">Incentive Rate</h4>
                                    <p class="text-sm text-teal-700">2.5% of total cash sponsorship brought in</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-teal-800 mb-2">Minimum Amount</h4>
                                    <p class="text-sm text-teal-700">Minimum PKR 100,000 donation to qualify</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-teal-800 mb-2">Documentation</h4>
                                    <p class="text-sm text-teal-700">Official receipt and donor acknowledgment required
                                    </p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-teal-800 mb-2">Recognition</h4>
                                    <p class="text-sm text-teal-700">Donor recognition as per BNU fundraising policy</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-dollar-sign h-12 w-12 text-gray-400 mx-auto mb-4">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Fundraising Added</h3>
                            <p class="text-gray-600 mb-4">Add cash donations you've secured for BNU</p><button
                                class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition-colors">Add
                                Your First Fundraising</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Minimum donation amount of PKR 100,000 required</p>
                                <p>• Must be new donations, not recurring or existing commitments</p>
                                <p>• Attach official receipt, donor agreement, and acknowledgment letter</p>
                                <p>• Include correspondence and proposal documents</p>
                                <p>• Donor recognition must follow BNU guidelines</p>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Newspaper --}}
                <div id="newspaper"
                    class="tab2-section hidden bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900">Newspaper Articles</h2>
                                <p class="text-gray-600 mt-1">Submit your published newspaper articles and opinion pieces
                                </p>
                            </div><button
                                class="flex items-center px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition-colors"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="lucide lucide-plus h-4 w-4 mr-2">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>Add Article</button>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">Article Incentive Policy</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-slate-800 mb-2">Incentive Amount</h4>
                                    <p class="text-sm text-slate-700">PKR 10,000 per article (if not paid by newspaper)
                                    </p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-slate-800 mb-2">Maximum Limit</h4>
                                    <p class="text-sm text-slate-700">Maximum 8 articles per year qualify for incentive
                                    </p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-slate-800 mb-2">BNU Affiliation</h4>
                                    <p class="text-sm text-slate-700">Must mention BNU affiliation in author byline</p>
                                </div>
                                <div>
                                    <h4 class="font-medium text-slate-800 mb-2">Publication Requirement</h4>
                                    <p class="text-sm text-slate-700">Must be published in recognized newspapers</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-newspaper h-12 w-12 text-gray-400 mx-auto mb-4">
                                <path
                                    d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2">
                                </path>
                                <path d="M18 14h-8"></path>
                                <path d="M15 18h-5"></path>
                                <path d="M10 6h8v4h-8V6Z"></path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No Articles Added</h3>
                            <p class="text-gray-600 mb-4">Add your published newspaper articles</p><button
                                class="px-4 py-2 bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition-colors">Add
                                Your First Article</button>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h4 class="font-medium text-yellow-900 mb-2">Guidelines:</h4>
                            <div class="text-sm text-yellow-800 space-y-1">
                                <p>• Article must be published in recognized national or international newspapers</p>
                                <p>• BNU affiliation must be clearly mentioned in author byline</p>
                                <p>• Maximum 8 articles per year qualify for incentive</p>
                                <p>• No incentive if newspaper already pays for the article</p>
                                <p>• Attach published article, newspaper clipping, and online link</p>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                    <h4 class="font-medium text-yellow-900 mb-3">Important Framework Guidelines:</h4>
                    <div class="text-sm text-yellow-800 space-y-2">
                        <p>• This incentive framework applies from Fall 2024 and is in pilot phase for 2024-25</p>
                        <p>• All incentives are over and above annual increments linked to appraisal process</p>
                        <p>• Only full-time BNU faculty teaching actively throughout the academic year qualify</p>
                        <p>• Faculty must mention BNU affiliation in all public representations/publications</p>
                        <p>• Onus to apply for specific incentives is on the faculty member</p>
                        <p>• All applications require proper documentation and approval through Quality Assurance</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
<script>
  const tab2Buttons = document.querySelectorAll('.tab2-btn');
  const tab2Sections = document.querySelectorAll('.tab2-section');

  tab2Buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      // hide all sections
      tab2Sections.forEach(sec => sec.classList.add('hidden'));

      // show target section
      const target = btn.dataset.target;
      document.getElementById(target).classList.remove('hidden');
    });
  });

  // ✅ show first tab (Research) by default
  document.getElementById("research").classList.remove("hidden");
</script>

@endsection

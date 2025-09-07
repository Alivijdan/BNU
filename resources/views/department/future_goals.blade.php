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
                    <div class="p-3 bg-blue-100 rounded-xl mr-4"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-target h-8 w-8 text-blue-600">
                            <circle cx="12" cy="12" r="10"></circle>
                            <circle cx="12" cy="12" r="6"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                        </svg></div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Future Goals &amp; KPIs</h1>
                        <p class="text-gray-600">Define your key performance indicators and goals for the upcoming academic
                            year</p>
                    </div>
                </div>
            </div>
            <div class="space-y-8">
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">Future Goals &amp; KPIs</h1>
                    <p class="text-gray-600 max-w-2xl mx-auto">Set your key performance indicators and objectives for the
                        next academic year. These goals will help guide your professional development and measure your
                        success.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-target h-8 w-8 text-blue-600 mr-3">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="6"></circle>
                                <circle cx="12" cy="12" r="2"></circle>
                            </svg>
                            <div>
                                <p class="text-2xl font-bold text-blue-600">0</p>
                                <p class="text-sm text-blue-700">Total Goals</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-award h-8 w-8 text-green-600 mr-3">
                                <circle cx="12" cy="8" r="6"></circle>
                                <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"></path>
                            </svg>
                            <div>
                                <p class="text-2xl font-bold text-green-600">0</p>
                                <p class="text-sm text-green-700">Completed</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-trending-up h-8 w-8 text-yellow-600 mr-3">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                <polyline points="16 7 22 7 22 13"></polyline>
                            </svg>
                            <div>
                                <p class="text-2xl font-bold text-yellow-600">0</p>
                                <p class="text-sm text-yellow-700">In Progress</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                        <div class="flex items-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-dollar-sign h-8 w-8 text-purple-600 mr-3">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                            <div>
                                <p class="text-2xl font-bold text-purple-600">0</p>
                                <p class="text-sm text-purple-700">Incentive Goals</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <h3 class="font-semibold text-blue-900 mb-2">Quarter 1 (Sep-Nov)</h3>
                        <p class="text-2xl font-bold text-blue-600">0</p>
                        <p class="text-sm text-blue-700">Goals planned</p>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h3 class="font-semibold text-green-900 mb-2">Quarter 2 (Dec-Feb)</h3>
                        <p class="text-2xl font-bold text-green-600">0</p>
                        <p class="text-sm text-green-700">Goals planned</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                        <h3 class="font-semibold text-purple-900 mb-2">Quarter 3 (Mar-May)</h3>
                        <p class="text-2xl font-bold text-purple-600">0</p>
                        <p class="text-sm text-purple-700">Goals planned</p>
                    </div>
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                        <h3 class="font-semibold text-orange-900 mb-2">Quarter 4 (Jun-Aug)</h3>
                        <p class="text-2xl font-bold text-orange-600">0</p>
                        <p class="text-sm text-orange-700">Goals planned</p>
                    </div>
                </div>

                <div id="GoalForm" class="bg-white border border-gray-200 rounded-lg p-6 mb-6 hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Add New Goal &amp; KPI</h3>
                    <form class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-2">Category</label><select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <optgroup label="Traditional Categories">
                                        <option value="teaching">Teaching Excellence</option>
                                        <option value="research">Research &amp; Publications</option>
                                        <option value="administrative">Administrative Responsibilities</option>
                                        <option value="professional">Professional Development</option>
                                        <option value="student_engagement">Student Engagement</option>
                                    </optgroup>
                                    <optgroup label="Incentive Framework Categories">
                                        <option value="research_articles">Research Articles</option>
                                        <option value="books">Book Publications</option>
                                        <option value="conference">Conference Participation</option>
                                        <option value="film">Film Production</option>
                                        <option value="play">Theatrical Plays</option>
                                        <option value="music_video">Music Videos</option>
                                        <option value="art_exhibitions">Art Exhibitions</option>
                                        <option value="competitions">Competitions &amp; Awards</option>
                                        <option value="travel_grants">Travel Grants</option>
                                        <option value="fellowships">International Fellowships</option>
                                        <option value="professional_training">Professional Training</option>
                                        <option value="cash_fundraising">Cash Fundraising</option>
                                        <option value="newspaper">Newspaper Articles</option>
                                        <option value="startups_patents">Startups/Patents</option>
                                        <option value="research_grants">Research Grants</option>
                                        <option value="teach_new_course">Teach New Course</option>
                                        <option value="thesis_supervision">Thesis Supervision</option>
                                    </optgroup>
                                </select></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-2">Priority</label><select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="high">High Priority</option>
                                    <option value="medium">Medium Priority</option>
                                    <option value="low">Low Priority</option>
                                </select></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-2">Target Quarter</label><select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="Q1">Quarter 1 (Sep-Nov)</option>
                                    <option value="Q2">Quarter 2 (Dec-Feb)</option>
                                    <option value="Q3">Quarter 3 (Mar-May)</option>
                                    <option value="Q4">Quarter 4 (Jun-Aug)</option>
                                </select></div>
                        </div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Goal Title</label><input
                                type="text"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Enter a clear, specific goal title" required="" value=""></div>
                        <div><label class="block text-sm font-medium text-gray-700 mb-2">Description &amp; KPI
                                Details</label>
                            <textarea rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Describe your goal in detail, including specific KPIs and measurable outcomes" required=""></textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div><label class="block text-sm font-medium text-gray-700 mb-2">Target Value</label><input
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="e.g., 5, 90%, 3 papers" value=""></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-2">Measurement Unit</label><input
                                    type="text"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    placeholder="e.g., publications, percentage, courses" value=""></div>
                            <div><label class="block text-sm font-medium text-gray-700 mb-2">Target Deadline</label><input
                                    type="date"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    value=""></div>
                        </div>
                        <div class="flex justify-end space-x-3"><button type="button"
                                class="px-4 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Cancel</button><button
                                type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Add
                                Goal</button></div>
                    </form>
                </div>


                <div class="text-center"><button
                        class="GoalBtn inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"><svg
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-plus h-5 w-5 mr-2">
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                        </svg>Add New Goal &amp; KPI</button></div>
                <div class="text-center py-12 bg-gray-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-target h-16 w-16 text-gray-400 mx-auto mb-4">
                        <circle cx="12" cy="12" r="10"></circle>
                        <circle cx="12" cy="12" r="6"></circle>
                        <circle cx="12" cy="12" r="2"></circle>
                    </svg>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">No Goals Set Yet</h3>
                    <p class="text-gray-600 mb-6">Start by adding your first goal and KPI for the upcoming academic year
                    </p><button class="GoalBtn px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">Add
                        Your First Goal</button>
                </div>





                <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-4">Goal Setting Guidelines</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm text-blue-800">
                        <div>
                            <h4 class="font-medium mb-2">SMART Goals Framework:</h4>
                            <ul class="space-y-1">
                                <li>• <strong>Specific:</strong> Clear and well-defined</li>
                                <li>• <strong>Measurable:</strong> Quantifiable outcomes</li>
                                <li>• <strong>Achievable:</strong> Realistic and attainable</li>
                                <li>• <strong>Relevant:</strong> Aligned with your role</li>
                                <li>• <strong>Time-bound:</strong> Clear deadlines</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-medium mb-2">Incentive Categories:</h4>
                            <ul class="space-y-1">
                                <li>• <strong>Research Articles:</strong> Up to PKR 80,000 per publication</li>
                                <li>• <strong>Books:</strong> Up to PKR 150,000 per book</li>
                                <li>• <strong>Patents:</strong> PKR 1,000,000 one-time award</li>
                                <li>• <strong>Fellowships:</strong> Up to PKR 500,000 support</li>
                                <li>• <strong>New Courses:</strong> PKR 50,000 per course</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const goalForm = document.getElementById('GoalForm');
            const goalButtons = document.querySelectorAll('.GoalBtn');

            goalButtons.forEach(button => {
                button.addEventListener('click', function () {
                    if (goalForm.classList.contains('hidden')) {
                        goalForm.classList.remove('hidden');
                        button.textContent = 'Close Form';
                    } else {
                        goalForm.classList.add('hidden');
                        button.textContent = 'Add New Goal & KPI';
                    }
                });
            });
        });
    </script>
@endsection
